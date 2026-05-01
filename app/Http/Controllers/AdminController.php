<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepository;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
    ) {}

    public function users(): View
    {
        return view('admin.users', [
            'users' => $this->users->paginateWithTaskCounts(),
        ]);
    }
}
