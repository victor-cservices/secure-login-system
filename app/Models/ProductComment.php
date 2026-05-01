<?php

namespace App\Models;

use Database\Factories\ProductCommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductComment extends Model
{
    /** @use HasFactory<ProductCommentFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'body',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
