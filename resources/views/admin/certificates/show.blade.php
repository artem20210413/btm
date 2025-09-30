@extends('layouts.admin')
@section('title','Show Certificates')
@section('content')
<h3>#{{ $certificate->id }}</h3>
<pre>{ var_export($certificate->toArray(), true) }</pre>
@endsection
