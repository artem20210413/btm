@extends('layouts.admin')
@section('title','Edit Posts')
@section('content')
<h3>Edit Posts</h3>
<form method="post" action="{{ route('admin.posts.update', $post) }}">
@csrf
@method('put')
<label>title<input name="title" value="{{ old("title", $post?->title ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", $post?->slug ?? "") }}"></label>
<label>reading_minutes<input name="reading_minutes" value="{{ old("reading_minutes", $post?->reading_minutes ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
