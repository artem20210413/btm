@extends('layouts.admin')
@section('title','Create Certificates')
@section('content')
<h3>Create Certificates</h3>
<form method="post" action="{{ route('admin.certificates.store') }}">
@csrf

<label>title<input name="title" value="{{ old("title", null?->title ?? "") }}"></label>
<label>standard<input name="standard" value="{{ old("standard", null?->standard ?? "") }}"></label>
<label>what_confirms<input name="what_confirms" value="{{ old("what_confirms", null?->what_confirms ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
