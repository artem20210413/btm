@extends('layouts.admin')
@section('title','Create Services')
@section('content')
<h3>Create Services</h3>
<form method="post" action="{{ route('admin.services.store') }}">
@csrf

<label>name<input name="name" value="{{ old("name", null?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", null?->slug ?? "") }}"></label>
<label>is_active<input name="is_active" value="{{ old("is_active", null?->is_active ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
