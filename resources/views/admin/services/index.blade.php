@extends('layouts.admin')
@section('title','Services')
@section('content')
<h3>Services</h3>
<a href="{ route('admin.services.create') }">Create</a>
<table role="grid">
  <thead><tr><th>ID</th><th>Name/Title</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($items as $it)
    <tr>
      <td>{ $it->id }</td>
      <td>{ $it->name ?? '' }</td>
      <td>
        <a href="{ route('admin.services.show', $it) }">Show</a>
        <a href="{ route('admin.services.edit', $it) }">Edit</a>
        <form method="post" action="{ route('admin.services.destroy', $it) }" style="display:inline">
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
