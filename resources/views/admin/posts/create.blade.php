@extends('layouts.admin')
@section('title','Create Posts')
@section('content')
<h3>Create Posts</h3>
<form method="post" action="{{ route('admin.posts.store') }}">
@csrf

<label>title<input name="title" value="{{ old("title", null?->title ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", null?->slug ?? "") }}"></label>
<label>reading_minutes<input name="reading_minutes" value="{{ old("reading_minutes", null?->reading_minutes ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
