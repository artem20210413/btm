@extends('layouts.admin')
@section('title','Show Products')
@section('content')
<h3>#{{ $product->id }}</h3>
<pre>{{ var_export($product->toArray(), true) }}</pre>
@endsection
