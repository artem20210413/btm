@extends('layouts.admin')
@section('title','Offices')
@section('content')
<h3>Offices</h3>
<a href="{ route('admin.offices.create') }">Create</a>
<table role="grid">
  <thead><tr><th>ID</th><th>Name/Title</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($items as $it)
    <tr>
      <td>{ $it->id }</td>
      <td>{ $it->title ?? '' }</td>
      <td>
        <a href="{ route('admin.offices.show', $it) }">Show</a>
        <a href="{ route('admin.offices.edit', $it) }">Edit</a>
        <form method="post" action="{ route('admin.offices.destroy', $it) }" style="display:inline">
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
