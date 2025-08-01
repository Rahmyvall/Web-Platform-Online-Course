<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->get(); // Bisa diubah ke ->paginate(10) jika banyak data

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validated();

            // Upload icon jika ada, jika tidak gunakan default
            $validated['icon'] = $request->hasFile('icon')
                ? $request->file('icon')->store('icons', 'public')
                : 'images/icon-default.png';

            $validated['slug'] = Str::slug($validated['name']);

            Category::create($validated);
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category successfully created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        DB::transaction(function () use ($request, $category) {
            $validated = $request->validated();

            // Jika ada upload icon baru
            if ($request->hasFile('icon')) {
                // Hapus icon lama jika bukan default
                if ($category->icon && $category->icon !== 'images/icon-default.png') {
                    Storage::disk('public')->delete($category->icon);
                }

                $validated['icon'] = $request->file('icon')->store('icons', 'public');
            }

            $validated['slug'] = Str::slug($validated['name']);

            $category->update($validated);
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        DB::transaction(function () use ($category) {
            // Hapus icon jika bukan default
            if ($category->icon && $category->icon !== 'images/icon-default.png') {
                Storage::disk('public')->delete($category->icon);
            }

            $category->delete();
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category successfully deleted.');
    }
}