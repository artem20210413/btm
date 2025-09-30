@extends('layouts.admin')
@section('title','Edit Post-Categories')
@section('content')
<h3>Edit Post-Categories</h3>
<form method="post" action="{{ route('admin.post-categories.update', $post-categorie) }}">
@csrf
@method('put')
<label>name<input name="name" value="{{ old("name", $post-categorie?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", $post-categorie?->slug ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
