<?php

use App\Http\Controllers\Admin\GrantController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\Grant;
use App\Models\GrantCategory;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Publik: daftar hibah dengan pencarian/filter dan paginasi
Route::get('/hibah', function () {
    $filters = request()->validate([
        'q' => ['nullable', 'string', 'max:100'],
        'kategori' => ['nullable', 'string', 'max:100'],
        'jenis' => ['nullable', 'in:penelitian,pengabdian'],
    ]);

    $grants = Grant::query()
        ->with('category')
        ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('title', 'like', '%'.$q.'%'))
        ->when($filters['kategori'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($c) => $c->where('slug', $slug)))
        ->when($filters['jenis'] ?? null, fn ($query, $jenis) => $query->where('type', $jenis))
        ->latest('published_at')
        ->paginate(9)
        ->withQueryString();

    $categories = GrantCategory::query()->orderBy('name')->get();

    return view('public.grants.index', compact('grants', 'categories', 'filters'));
})->name('grants.index');

Route::get('/hibah/{grant:slug}', function (Grant $grant) {
    return view('public.grants.show', ['grant' => $grant->load('category')]);
})->name('grants.show');

// Autentikasi
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Area admin & editor (konten)
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/grants', [GrantController::class, 'index'])->name('grants.index');
        Route::get('/grants/create', [GrantController::class, 'create'])->name('grants.create');
        Route::post('/grants', [GrantController::class, 'store'])->name('grants.store');
        Route::get('/grants/{grant}/edit', [GrantController::class, 'edit'])->name('grants.edit');
        Route::put('/grants/{grant}', [GrantController::class, 'update'])->name('grants.update');
        Route::delete('/grants/{grant}', [GrantController::class, 'destroy'])->name('grants.destroy');
    });

// Manajemen pengguna: khusus admin (editor wajib 403)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    });
