@extends('layouts.admin')
@section('title','Create Offices')
@section('content')
<h3>Create Offices</h3>
<form method="post" action="{{ route('admin.offices.store') }}">
@csrf

<label>title<input name="title" value="{{ old("title", null?->title ?? "") }}"></label>
<label>address<input name="address" value="{{ old("address", null?->address ?? "") }}"></label>
<label>city<input name="city" value="{{ old("city", null?->city ?? "") }}"></label>
<label>country<input name="country" value="{{ old("country", null?->country ?? "") }}"></label>
<label>email<input name="email" value="{{ old("email", null?->email ?? "") }}"></label>
<label>phone1<input name="phone1" value="{{ old("phone1", null?->phone1 ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
