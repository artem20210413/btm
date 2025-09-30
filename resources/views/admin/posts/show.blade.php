@extends('layouts.admin')
@section('title','Show Posts')
@section('content')
<h3>#{{ $post->id }}</h3>
<pre>{ var_export($post->toArray(), true) }</pre>
@endsection
