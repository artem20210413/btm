@extends('layouts.admin')
@section('title','Edit Partners')
@section('content')
<h3>Edit Partners</h3>
<form method="post" action="{{ route('admin.partners.update', $partner) }}">
@csrf
@method('put')
<label>name<input name="name" value="{{ old("name", $partner?->name ?? "") }}"></label>
<label>url<input name="url" value="{{ old("url", $partner?->url ?? "") }}"></label>
<label>position<input name="position" value="{{ old("position", $partner?->position ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
