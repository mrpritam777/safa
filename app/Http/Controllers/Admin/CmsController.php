<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function index()
    {
        $pages = CmsPage::latest()->get();
        return view('admin.cms.index', compact('pages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        CmsPage::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Page created.');
    }

    public function update(Request $request, CmsPage $page)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $page->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Page updated.');
    }

    public function destroy(CmsPage $page)
    {
        $page->delete();
        return back()->with('success', 'Page deleted.');
    }
}
