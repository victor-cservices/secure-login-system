<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertProductCommentRequest;
use App\Models\ProductComment;
use App\Repositories\ProductCommentRepository;
use App\Repositories\ProductRepository;
use App\Services\ProductCommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductCommentController extends Controller
{
    public function __construct(
        private readonly ProductCommentRepository $comments,
        private readonly ProductCommentService $commentService,
        private readonly ProductRepository $products,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ProductComment::class);

        return view('product-comments.index', [
            'comments' => $this->comments->paginateVisibleFor($request->user()),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ProductComment::class);

        return view('product-comments.create', [
            'comment' => new ProductComment,
            'products' => $this->products->allOrderedByName(),
        ]);
    }

    public function store(UpsertProductCommentRequest $request): RedirectResponse
    {
        Gate::authorize('create', ProductComment::class);

        $this->commentService->createComment($request->toDto(), $request->user());

        return redirect()->route('product-comments.index')->with('status', 'Product comment created.');
    }

    public function edit(ProductComment $productComment): View
    {
        Gate::authorize('update', $productComment);

        return view('product-comments.edit', [
            'comment' => $productComment,
            'products' => $this->products->allOrderedByName(),
        ]);
    }

    public function update(UpsertProductCommentRequest $request, ProductComment $productComment): RedirectResponse
    {
        Gate::authorize('update', $productComment);

        $this->commentService->updateComment($productComment, $request->toDto(), $request->user());

        return redirect()->route('product-comments.index')->with('status', 'Product comment updated.');
    }

    public function destroy(ProductComment $productComment): RedirectResponse
    {
        Gate::authorize('delete', $productComment);

        $this->commentService->deleteComment($productComment);

        return redirect()->route('product-comments.index')->with('status', 'Product comment deleted.');
    }
}
