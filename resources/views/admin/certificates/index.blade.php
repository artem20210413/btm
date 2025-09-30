@extends('layouts.admin')
@section('title','Certificates')
@section('content')
<h3>Certificates</h3>
<a href="{ route('admin.certificates.create') }">Create</a>
<table role="grid">
  <thead><tr><th>ID</th><th>Name/Title</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($items as $it)
    <tr>
      <td>{ $it->id }</td>
      <td>{ $it->title ?? '' }</td>
      <td>
        <a href="{ route('admin.certificates.show', $it) }">Show</a>
        <a href="{ route('admin.certificates.edit', $it) }">Edit</a>
        <form method="post" action="{ route('admin.certificates.destroy', $it) }" style="display:inline">
          @csrf @method('delete')
          <button onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{ $items->links() }
@endsection
