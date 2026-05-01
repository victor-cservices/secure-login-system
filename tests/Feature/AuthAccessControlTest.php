<?php

namespace Tests\Feature;

use App\Listeners\SendNewUserRegisteredEmail;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class AuthAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $userRole = Role::query()->create([
            'name' => 'User',
            'slug' => 'user',
        ]);

        foreach ([
            'products.index',
            'products.create',
            'products.store',
            'products.edit',
            'products.update',
            'products.destroy',
            'tasks.index',
            'tasks.create',
            'tasks.store',
            'tasks.edit',
            'tasks.update',
            'tasks.destroy',
        ] as $routeName) {
            $userRole->permissions()->create(['route_name' => $routeName]);
        }

        Role::query()->create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);
    }

    public function test_registration_hashes_password_and_creates_user_role(): void
    {
        Log::spy();

        $response = $this->post('/register', [
            'name' => 'Ava User',
            'email' => 'ava@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'ava@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);

        $queuedEmail = DB::table('jobs')->where('queue', 'emails')->first();

        $this->assertNotNull($queuedEmail);
        $this->assertStringContainsString(
            str_replace('\\', '\\\\', SendNewUserRegisteredEmail::class),
            $queuedEmail->payload,
        );

        Log::shouldHaveReceived('info')
            ->once()
            ->with('New user registered.', Mockery::on(
                fn (array $context): bool => $context === [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ));
    }

    public function test_login_regenerates_authenticated_session(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_root_redirects_authenticated_users_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_displays_products_and_visible_tasks(): void
    {
        $user = User::factory()->create();
        Product::factory()->create(['name' => 'Dashboard Product']);
        Task::factory()->for($user)->create(['title' => 'Dashboard Task']);
        Task::factory()->create(['title' => 'Hidden Dashboard Task']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Dashboard Product')
            ->assertSee('Dashboard Task')
            ->assertDontSee('Hidden Dashboard Task');
    }

    public function test_users_can_only_view_their_own_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownTask = Task::factory()->for($user)->create(['title' => 'My private task']);
        $otherTask = Task::factory()->for($otherUser)->create(['title' => 'Other private task']);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee($ownTask->title);
        $response->assertDontSee($otherTask->title);
    }

    public function test_api_returns_all_created_tasks_as_json(): void
    {
        $firstUser = User::factory()->create(['name' => 'First Owner']);
        $secondUser = User::factory()->create(['name' => 'Second Owner']);

        $firstTask = Task::factory()->for($firstUser)->create([
            'title' => 'First API task',
            'description' => 'Visible through the API.',
            'is_completed' => false,
        ]);
        $secondTask = Task::factory()->for($secondUser)->create([
            'title' => 'Second API task',
            'description' => null,
            'is_completed' => true,
        ]);

        $token = $firstUser->createToken('test-api-token', ['tasks:read'])->plainTextToken;
        $response = $this->withToken($token)->getJson('/api/tasks');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.id', $secondTask->id)
            ->assertJsonPath('data.0.title', 'Second API task')
            ->assertJsonPath('data.0.is_completed', true)
            ->assertJsonPath('data.0.user.id', $secondUser->id)
            ->assertJsonPath('data.0.user.name', 'Second Owner')
            ->assertJsonPath('data.1.id', $firstTask->id)
            ->assertJsonPath('data.1.title', 'First API task')
            ->assertJsonPath('data.1.description', 'Visible through the API.')
            ->assertJsonPath('data.1.is_completed', false)
            ->assertJsonPath('data.1.user.id', $firstUser->id)
            ->assertJsonPath('data.1.user.name', 'First Owner')
            ->assertJsonMissingPath('data.0.user.email');
    }

    public function test_api_tasks_requires_sanctum_token(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_api_token_can_be_created_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'api-user@example.com',
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/tokens', [
            'email' => 'api-user@example.com',
            'password' => 'password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['token', 'token_type']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_type' => $user->getMorphClass(),
            'tokenable_id' => $user->id,
            'name' => 'api-token',
        ]);
    }

    public function test_api_token_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'api-user@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/tokens', [
            'email' => 'api-user@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    public function test_api_tasks_are_rate_limited(): void
    {
        RateLimiter::clear('1');

        $user = User::factory()->create();
        $token = $user->createToken('test-api-token', ['tasks:read'])->plainTextToken;

        for ($i = 0; $i < 60; $i++) {
            $this->withToken($token)->getJson('/api/tasks')->assertOk();
        }

        $this->withToken($token)
            ->getJson('/api/tasks')
            ->assertTooManyRequests()
            ->assertHeader('Retry-After');
    }

    public function test_product_payment_api_can_use_supported_gateways(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => '125.50',
            'stock' => 10,
            'is_active' => true,
        ]);
        $token = $user->createToken('test-api-token', ['products:pay'])->plainTextToken;

        foreach (['paypal', 'stripe', 'gcash'] as $gateway) {
            $response = $this->withToken($token)->postJson("/api/products/{$product->id}/payments", [
                'gateway' => $gateway,
                'quantity' => 2,
            ]);

            $response
                ->assertCreated()
                ->assertJsonPath('data.gateway', $gateway)
                ->assertJsonPath('data.status', 'paid')
                ->assertJsonPath('data.amount', '251.00')
                ->assertJsonPath('data.currency', 'PHP')
                ->assertJsonStructure([
                    'data' => [
                        'gateway',
                        'status',
                        'transaction_id',
                        'amount',
                        'currency',
                    ],
                ]);
        }
    }

    public function test_product_payment_api_rejects_unsupported_gateway(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);
        $token = $user->createToken('test-api-token', ['products:pay'])->plainTextToken;

        $this->withToken($token)->postJson("/api/products/{$product->id}/payments", [
            'gateway' => 'cash',
            'quantity' => 1,
        ])->assertUnprocessable();
    }

    public function test_product_payment_api_requires_payment_token_ability(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);
        $token = $user->createToken('test-api-token', ['tasks:read'])->plainTextToken;

        $this->withToken($token)->postJson("/api/products/{$product->id}/payments", [
            'gateway' => 'paypal',
            'quantity' => 1,
        ])->assertForbidden();
    }

    public function test_users_cannot_modify_other_users_tasks(): void
    {
        $user = User::factory()->create();
        $otherTask = Task::factory()->create();

        $this->actingAs($user)->get(route('tasks.edit', $otherTask))->assertForbidden();

        $this->actingAs($user)->put(route('tasks.update', $otherTask), [
            'title' => 'Tampered',
            'description' => null,
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('tasks.destroy', $otherTask))->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $otherTask->id]);
    }

    public function test_admins_can_view_and_update_all_tasks(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner)->create(['title' => 'Team task']);

        $this->actingAs($admin)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('Team task');

        $this->actingAs($admin)->put(route('tasks.update', $task), [
            'title' => 'Admin updated task',
            'description' => 'Updated by admin',
            'user_id' => $owner->id,
            'is_completed' => '1',
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Admin updated task',
            'is_completed' => true,
        ]);
    }

    public function test_admin_users_page_requires_admin_role(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->get(route('admin.users'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users'))->assertOk();
    }

    public function test_custom_role_permissions_control_task_routes(): void
    {
        $viewerRole = Role::query()->create([
            'name' => 'Viewer',
            'slug' => 'viewer',
        ]);

        $viewerRole->permissions()->create(['route_name' => 'tasks.index']);

        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)->get(route('tasks.index'))->assertOk();
        $this->actingAs($viewer)->get(route('tasks.create'))->assertForbidden();
        $this->actingAs($viewer)->post(route('tasks.store'), [
            'title' => 'Blocked task',
            'description' => null,
        ])->assertForbidden();
        $this->actingAs($viewer)->get(route('products.index'))->assertForbidden();
    }

    public function test_admin_can_manage_roles_permissions_and_user_assignments(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.roles.index'))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Role Access');

        $this->actingAs($admin)->post(route('admin.roles.store'), [
            'name' => 'Auditor',
        ])->assertRedirect(route('admin.roles.index'));

        $auditor = Role::where('slug', 'auditor')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.roles.permissions.update', $auditor), [
            'routes' => ['tasks.index'],
        ])->assertRedirect(route('admin.roles.index'));

        $this->actingAs($admin)->put(route('admin.users.role.update', $user), [
            'role' => 'auditor',
        ])->assertRedirect(route('admin.roles.index'));

        $this->assertDatabaseHas('role_route_permissions', [
            'role_id' => $auditor->id,
            'route_name' => 'tasks.index',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'auditor',
        ]);
    }

    public function test_admin_can_manage_products(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('products.index'))->assertOk();

        $this->actingAs($admin)->post(route('products.store'), [
            'sku' => 'SKU-1000',
            'name' => 'Starter Product',
            'description' => 'A catalog product.',
            'price' => '1499.50',
            'stock' => 12,
            'is_active' => '1',
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'SKU-1000')->firstOrFail();

        $this->actingAs($admin)->put(route('products.update', $product), [
            'sku' => 'SKU-1000',
            'name' => 'Updated Product',
            'description' => 'Updated catalog product.',
            'price' => '1599.75',
            'stock' => 9,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'stock' => 9,
            'is_active' => false,
        ]);

        $this->actingAs($admin)->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_user_can_add_product_to_cart_and_checkout_with_payment_gateway(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Checkout Product',
            'price' => '199.50',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.store', $product), [
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Checkout Product');

        $this->actingAs($user)
            ->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Checkout Product')
            ->assertSee('checkoutSubmitUrl');

        $this->actingAs($user)->post(route('checkout.store'), [
            'gateway' => 'gcash',
        ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('receipt.gateway', 'gcash')
            ->assertSessionHas('receipt.total', '399.00');

        $this->assertSame([], session('cart.items', []));
    }

    public function test_checkout_rejects_empty_cart(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('checkout.store'), [
            'gateway' => 'paypal',
        ])
            ->assertSessionHasErrors('cart');
    }

    public function test_custom_role_can_be_limited_to_product_view_only(): void
    {
        $catalogRole = Role::query()->create([
            'name' => 'Catalog Viewer',
            'slug' => 'catalog-viewer',
        ]);

        $catalogRole->permissions()->create(['route_name' => 'products.index']);

        $user = User::factory()->create(['role' => 'catalog-viewer']);

        $this->actingAs($user)->get(route('products.index'))->assertOk();
        $this->actingAs($user)->get(route('products.create'))->assertForbidden();
        $this->actingAs($user)->post(route('products.store'), [
            'sku' => 'SKU-BLOCKED',
            'name' => 'Blocked Product',
            'price' => '99.00',
            'stock' => 1,
        ])->assertForbidden();
    }

    public function test_admin_can_upload_product_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('products.store'), [
            'sku' => 'SKU-IMAGE',
            'name' => 'Image Product',
            'description' => 'Product with an uploaded image.',
            'image' => UploadedFile::fake()->image('product.jpg', 640, 480),
            'price' => '299.00',
            'stock' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'SKU-IMAGE')->firstOrFail();

        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_product_comments_use_policy_not_database_route_permissions(): void
    {
        $limitedRole = Role::query()->create([
            'name' => 'Comment Only',
            'slug' => 'comment-only',
        ]);

        $user = User::factory()->create(['role' => $limitedRole->slug]);
        $product = Product::factory()->create(['name' => 'Policy Product']);

        $this->actingAs($user)
            ->get(route('product-comments.index'))
            ->assertOk()
            ->assertSee('ProductCommentIndex');

        $this->actingAs($user)->post(route('product-comments.store'), [
            'product_id' => $product->id,
            'body' => 'This comment is allowed by policy.',
        ])->assertRedirect(route('product-comments.index'));

        $this->assertDatabaseHas('product_comments', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'body' => 'This comment is allowed by policy.',
        ]);
    }

    public function test_product_comment_policy_allows_owner_or_admin_to_manage_comment(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        $comment = ProductComment::factory()
            ->for($owner, 'user')
            ->for($product)
            ->create(['body' => 'Owner comment']);

        $this->actingAs($otherUser)->get(route('product-comments.edit', $comment))->assertForbidden();
        $this->actingAs($otherUser)->delete(route('product-comments.destroy', $comment))->assertForbidden();

        $this->actingAs($owner)->put(route('product-comments.update', $comment), [
            'product_id' => $product->id,
            'body' => 'Owner updated comment',
        ])->assertRedirect(route('product-comments.index'));

        $this->assertDatabaseHas('product_comments', [
            'id' => $comment->id,
            'body' => 'Owner updated comment',
        ]);

        $this->actingAs($admin)->delete(route('product-comments.destroy', $comment))->assertRedirect(route('product-comments.index'));
        $this->assertDatabaseMissing('product_comments', ['id' => $comment->id]);
    }
}
