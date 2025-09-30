@extends('layouts.admin')
@section('title','Show Offices')
@section('content')
<h3>#{{ $office->id }}</h3>
<pre>{ var_export($office->toArray(), true) }</pre>
@endsection
