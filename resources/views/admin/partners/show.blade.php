@extends('layouts.admin')
@section('title','Show Partners')
@section('content')
<h3>#{{ $partner->id }}</h3>
<pre>{ var_export($partner->toArray(), true) }</pre>
@endsection
