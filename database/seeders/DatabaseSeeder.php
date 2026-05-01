<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin'],
        );

        $userRole = Role::query()->updateOrCreate(
            ['slug' => 'user'],
            ['name' => 'User'],
        );

        $userRole->permissions()->delete();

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

        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'System Admin'),
                'role' => $adminRole->slug,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password123')),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Sample User',
                'role' => $userRole->slug,
                'password' => Hash::make('password'),
            ],
        );
    }
}
