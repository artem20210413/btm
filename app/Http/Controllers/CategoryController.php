<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $items = Category::orderBy('position')->paginate(20);
        return view('admin.categories.index', compact('items'));
    }

    public function create() {
        $parents = Category::orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'parent_id' => ['nullable','integer','exists:categories,id'],
            'slug' => ['required','string','max:255','unique:categories,slug'],
            'name' => ['required','string','max:255'],
            'is_active' => ['boolean'],
            'position' => ['nullable','integer'],
        ]);
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('ok','Created');
    }

    public function show(Category $category) {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category) {
        $parents = Category::where('id', '!=', $category->id)->orderBy('name')->get();
        return view('admin.categories.edit', compact('category','parents'));
    }

    public function update(Request $request, Category $category) {
        $data = $request->validate([
            'parent_id' => ['nullable','integer','exists:categories,id'],
            'slug' => ['required','string','max:255','unique:categories,slug,'.$category->id],
            'name' => ['required','string','max:255'],
            'is_active' => ['boolean'],
            'position' => ['nullable','integer'],
        ]);
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('ok','Updated');
    }

    public function destroy(Category $category) {
        $category->delete();
        return back()->with('ok','Deleted');
    }
}
