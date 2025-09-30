@extends('layouts.admin')
@section('title','Edit Offices')
@section('content')
<h3>Edit Offices</h3>
<form method="post" action="{{ route('admin.offices.update', $office) }}">
@csrf
@method('put')
<label>title<input name="title" value="{{ old("title", $office?->title ?? "") }}"></label>
<label>address<input name="address" value="{{ old("address", $office?->address ?? "") }}"></label>
<label>city<input name="city" value="{{ old("city", $office?->city ?? "") }}"></label>
<label>country<input name="country" value="{{ old("country", $office?->country ?? "") }}"></label>
<label>email<input name="email" value="{{ old("email", $office?->email ?? "") }}"></label>
<label>phone1<input name="phone1" value="{{ old("phone1", $office?->phone1 ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
