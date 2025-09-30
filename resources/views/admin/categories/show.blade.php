@extends('layouts.admin')
@section('title','Show Categories')
@section('content')
<h3>#{{ $categorie->id }}</h3>
<pre>{{ var_export($categorie->toArray(), true) }}</pre>
@endsection
