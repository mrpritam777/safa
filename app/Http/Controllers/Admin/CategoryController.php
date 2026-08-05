<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = TaskCategory::withCount('tasks')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        TaskCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(3),
            'icon' => $request->icon,
            'color' => $request->color,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Category created.');
    }

    public function update(Request $request, TaskCategory $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $category->update($request->only(['name', 'icon', 'color', 'description', 'sort_order']));

        return back()->with('success', 'Category updated.');
    }

    public function toggleStatus(TaskCategory $category)
    {
        $category->update(['status' => !$category->status]);
        return back()->with('success', 'Category status updated.');
    }

    public function destroy(TaskCategory $category)
    {
        if ($category->tasks()->count() > 0) {
            return back()->with('error', 'Cannot delete a category that has tasks.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
