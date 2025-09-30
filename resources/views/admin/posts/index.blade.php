@extends('layouts.admin')
@section('title','Posts')
@section('content')
<h3>Posts</h3>
<a href="{ route('admin.posts.create') }">Create</a>
<table role="grid">
  <thead><tr><th>ID</th><th>Name/Title</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($items as $it)
    <tr>
      <td>{ $it->id }</td>
      <td>{ $it->title ?? '' }</td>
      <td>
        <a href="{ route('admin.posts.show', $it) }">Show</a>
        <a href="{ route('admin.posts.edit', $it) }">Edit</a>
        <form method="post" action="{ route('admin.posts.destroy', $it) }" style="display:inline">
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
