@extends('layouts.admin')
@section('title','Edit Certificates')
@section('content')
<h3>Edit Certificates</h3>
<form method="post" action="{{ route('admin.certificates.update', $certificate) }}">
@csrf
@method('put')
<label>title<input name="title" value="{{ old("title", $certificate?->title ?? "") }}"></label>
<label>standard<input name="standard" value="{{ old("standard", $certificate?->standard ?? "") }}"></label>
<label>what_confirms<input name="what_confirms" value="{{ old("what_confirms", $certificate?->what_confirms ?? "") }}"></label>
<button>Save</button>
</form>
@endsection
