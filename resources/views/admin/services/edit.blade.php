@extends('layouts.admin')
@section('title','Edit Services')
@section('content')
<h3>Edit Services</h3>
<form method="post" action="{{ route('admin.services.update', $service) }}">
@csrf
@method('put')
<label>name<input name="name" value="{{ old("name", $service?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", $service?->slug ?? "") }}"></label>
<label>is_active<input name="is_active" value="{{ old("is_active", $service?->is_active ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
