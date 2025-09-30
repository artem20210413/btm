@extends('layouts.admin')
@section('title','Create Products')
@section('content')
<h3>Create Products</h3>
<form method="post" action="{{ route('admin.products.store') }}">
@csrf

<label>name<input name="name" value="{{ old("name", null?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", null?->slug ?? "") }}"></label>
<label>unit<input name="unit" value="{{ old("unit", null?->unit ?? "") }}"></label>
<label>price_mdl<input name="price_mdl" value="{{ old("price_mdl", null?->price_mdl ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
