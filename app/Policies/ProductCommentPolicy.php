<?php

namespace App\Policies;

use App\Models\ProductComment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductCommentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ProductComment $comment): Response
    {
        return $this->ownsCommentOrIsAdmin($user, $comment)
            ? Response::allow()
            : Response::deny('You can only update your own product comments.');
    }

    public function delete(User $user, ProductComment $comment): Response
    {
        return $this->ownsCommentOrIsAdmin($user, $comment)
            ? Response::allow()
            : Response::deny('You can only delete your own product comments.');
    }

    private function ownsCommentOrIsAdmin(User $user, ProductComment $comment): bool
    {
        return $user->isAdmin() || $comment->user_id === $user->id;
    }
}
