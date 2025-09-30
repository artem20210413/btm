@extends('layouts.admin')
@section('title','Create Post-Categories')
@section('content')
<h3>Create Post-Categories</h3>
<form method="post" action="{{ route('admin.post-categories.store') }}">
@csrf

<label>name<input name="name" value="{{ old("name", null?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", null?->slug ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
