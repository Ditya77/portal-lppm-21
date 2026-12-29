<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        $users = User::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }
}
