<?php

namespace App\Http\Controllers;

use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostCategoryController extends Controller
{
    public function index(){ $items = PostCategory::orderBy('name')->paginate(20); return view('admin.post_categories.index', compact('items')); }
    public function create(){ return view('admin.post_categories.create'); }
    public function store(Request $r){
        $data = $r->validate(['slug'=>'required|unique:post_categories,slug','name'=>'required','is_active'=>'boolean']);
        PostCategory::create($data); return redirect()->route('admin.post-categories.index')->with('ok','Created');
    }
    public function show(PostCategory $post_category){ return view('admin.post_categories.show', compact('post_category')); }
    public function edit(PostCategory $post_category){ return view('admin.post_categories.edit', compact('post_category')); }
    public function update(Request $r, PostCategory $post_category){
        $data = $r->validate(['slug'=>'required|unique:post_categories,slug,'.$post_category->id,'name'=>'required','is_active'=>'boolean']);
        $post_category->update($data); return redirect()->route('admin.post-categories.index')->with('ok','Updated');
    }
    public function destroy(PostCategory $post_category){ $post_category->delete(); return back()->with('ok','Deleted'); }
}
