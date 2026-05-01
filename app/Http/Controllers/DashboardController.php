<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use App\Repositories\TaskRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProductRepository $products,
        private readonly TaskRepository $tasks,
    ) {}

    public function index(Request $request): View
    {
        return view('dashboard.index', [
            'products' => $this->products->latest(),
            'productCount' => $this->products->count(),
            'tasks' => $this->tasks->latestVisibleFor($request->user()),
            'taskCount' => $this->tasks->visibleCountFor($request->user()),
        ]);
    }
}
