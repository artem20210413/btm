@extends('layouts.admin')
@section('title','Create Categories')
@section('content')
<h3>Create Categories</h3>
<form method="post" action="{{ route('admin.categories.store') }}">
@csrf

<label>name<input name="name" value="{{ old("name", null?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", null?->slug ?? "") }}"></label>
<label>position<input name="position" value="{{ old("position", null?->position ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
