<?php

namespace App\Repositories;

use App\Models\ProductComment;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductCommentRepository
{
    public function paginateVisibleFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return ProductComment::query()
            ->with(['product', 'user'])
            ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @param  array{product_id: int, user_id: int, body: string}  $attributes
     */
    public function create(array $attributes): ProductComment
    {
        return ProductComment::create($attributes);
    }

    /**
     * @param  array{product_id: int, user_id: int, body: string}  $attributes
     */
    public function update(ProductComment $comment, array $attributes): bool
    {
        return $comment->update($attributes);
    }

    public function delete(ProductComment $comment): ?bool
    {
        return $comment->delete();
    }
}
