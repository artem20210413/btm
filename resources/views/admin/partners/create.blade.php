@extends('layouts.admin')
@section('title','Create Partners')
@section('content')
<h3>Create Partners</h3>
<form method="post" action="{{ route('admin.partners.store') }}">
@csrf

<label>name<input name="name" value="{{ old("name", null?->name ?? "") }}"></label>
<label>url<input name="url" value="{{ old("url", null?->url ?? "") }}"></label>
<label>position<input name="position" value="{{ old("position", null?->position ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
