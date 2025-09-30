@extends('layouts.admin')
@section('title','Edit Categories')
@section('content')
<h3>Edit Categories</h3>
<form method="post" action="{{ route('admin.categories.update', $categorie) }}">
@csrf
@method('put')
<label>name<input name="name" value="{{ old("name", $categorie?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", $categorie?->slug ?? "") }}"></label>
<label>position<input name="position" value="{{ old("position", $categorie?->position ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
