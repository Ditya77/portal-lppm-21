<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GrantStoreRequest;
use App\Http\Requests\GrantUpdateRequest;
use App\Models\Grant;
use App\Models\GrantCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GrantController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Grant::class);

        $grants = Grant::query()
            ->with('category')
            ->latest('id')
            ->paginate(10);

        return view('admin.grants.index', compact('grants'));
    }

    public function create(): View
    {
        Gate::authorize('create', Grant::class);

        $categories = GrantCategory::query()->orderBy('name')->get();

        return view('admin.grants.create', compact('categories'));
    }

    public function store(GrantStoreRequest $request): RedirectResponse
    {
        Gate::authorize('create', Grant::class);

        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: Grant::makeUniqueSlug($data['title']);

        Grant::create($data);

        return redirect()->route('admin.grants.index')
            ->with('status', 'Data hibah berhasil disimpan.');
    }

    public function edit(Grant $grant): View
    {
        Gate::authorize('update', $grant);

        $categories = GrantCategory::query()->orderBy('name')->get();

        return view('admin.grants.edit', compact('grant', 'categories'));
    }

    public function update(GrantUpdateRequest $request, Grant $grant): RedirectResponse
    {
        Gate::authorize('update', $grant);

        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: Grant::makeUniqueSlug($data['title'], $grant->id);

        $grant->update($data);

        return redirect()->route('admin.grants.index')
            ->with('status', 'Data hibah berhasil diperbarui.');
    }

    public function destroy(Grant $grant): RedirectResponse
    {
        Gate::authorize('delete', $grant);

        $grant->delete();

        return redirect()->route('admin.grants.index')
            ->with('status', 'Data hibah berhasil dihapus.');
    }
}
