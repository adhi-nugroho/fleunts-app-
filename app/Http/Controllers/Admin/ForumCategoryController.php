<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForumCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ForumCategory::withCount('threads')->orderBy('name')->get();

        return view('admin.forum.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);

        ForumCategory::firstOrCreate(['name' => $data['name']], [
            'slug' => $this->uniqueSlug($data['name']),
        ]);

        return redirect()->route('admin.forum.index')->with('status', 'Kategori forum dibuat.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;

        for ($i = 2; ForumCategory::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
