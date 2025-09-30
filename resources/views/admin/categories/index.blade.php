@extends('layouts.admin')
@section('title','Categories')
@section('content')
<h3>Categories</h3>
<a href="{{ route('admin.categories.create') }}">Create</a>
<table role="grid">
  <thead><tr><th>ID</th><th>Name/Title</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($items as $it)
    <tr>
      <td>{{ $it->id }}</td>
      <td>{{ $it->name ?? '' }}</td>
      <td>
        <a href="{{ route('admin.categories.show', $it) }}">Show</a>
        <a href="{{ route('admin.categories.edit', $it) }}">Edit</a>
        <form method="post" action="{{ route('admin.categories.destroy', $it) }}" style="display:inline">
          @csrf @method('delete')
          <button onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $items->links() }}
@endsection
