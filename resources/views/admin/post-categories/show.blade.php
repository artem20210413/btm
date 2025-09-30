@extends('layouts.admin')
@section('title','Show Post-Categories')
@section('content')
<h3>#{{ $post-categorie->id }}</h3>
<pre>{ var_export($post-categorie->toArray(), true) }</pre>
@endsection
