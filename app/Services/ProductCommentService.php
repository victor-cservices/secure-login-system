<?php

namespace App\Services;

use App\Data\ProductCommentData;
use App\Models\ProductComment;
use App\Models\User;
use App\Repositories\ProductCommentRepository;

class ProductCommentService
{
    public function __construct(
        private readonly ProductCommentRepository $comments,
    ) {}

    public function createComment(ProductCommentData $data, User $user): ProductComment
    {
        return $this->comments->create($data->toPersistenceArray($user->id));
    }

    public function updateComment(ProductComment $comment, ProductCommentData $data, User $user): bool
    {
        return $this->comments->update($comment, $data->toPersistenceArray($user->id));
    }

    public function deleteComment(ProductComment $comment): ?bool
    {
        return $this->comments->delete($comment);
    }
}
