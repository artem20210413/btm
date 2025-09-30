@extends('layouts.admin')
@section('title','Edit Products')
@section('content')
<h3>Edit Products</h3>
<form method="post" action="{{ route('admin.products.update', $product) }}">
@csrf
@method('put')
<label>name<input name="name" value="{{ old("name", $product?->name ?? "") }}"></label>
<label>slug<input name="slug" value="{{ old("slug", $product?->slug ?? "") }}"></label>
<label>unit<input name="unit" value="{{ old("unit", $product?->unit ?? "") }}"></label>
<label>price_mdl<input name="price_mdl" value="{{ old("price_mdl", $product?->price_mdl ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
