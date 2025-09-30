@extends('layouts.admin')
@section('title','Show Services')
@section('content')
<h3>#{{ $service->id }}</h3>
<pre>{ var_export($service->toArray(), true) }</pre>
@endsection
