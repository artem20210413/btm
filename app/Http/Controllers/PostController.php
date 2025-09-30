<?php

namespace App\Http\Controllers;

use App\Models\{Post, PostCategory};
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){ $items = Post::latest()->paginate(20); return view('admin.posts.index', compact('items')); }
    public function create(){ $cats = PostCategory::orderBy('name')->get(); return view('admin.posts.create', compact('cats')); }
    public function store(Request $r){
        $data = $r->validate(['post_category_id'=>'required|exists:post_categories,id','slug'=>'required|unique:posts,slug','title'=>'required','excerpt'=>'nullable','body'=>'nullable','reading_minutes'=>'nullable|integer','published_at'=>'nullable|date','is_active'=>'boolean']);
        Post::create($data); return redirect()->route('admin.posts.index')->with('ok','Created');
    }
    public function show(Post $post){ return view('admin.posts.show', compact('post')); }
    public function edit(Post $post){ $cats = PostCategory::orderBy('name')->get(); return view('admin.posts.edit', compact('post','cats')); }
    public function update(Request $r, Post $post){
        $data = $r->validate(['post_category_id'=>'required|exists:post_categories,id','slug'=>'required|unique:posts,slug,'.$post->id,'title'=>'required','excerpt'=>'nullable','body'=>'nullable','reading_minutes'=>'nullable|integer','published_at'=>'nullable|date','is_active'=>'boolean']);
        $post->update($data); return redirect()->route('admin.posts.index')->with('ok','Updated');
    }
    public function destroy(Post $post){ $post->delete(); return back()->with('ok','Deleted'); }
}
