@extends('layouts.main')

@section('content')
<h3>Trash - Deleted Blogs</h3>
<table class="table">
  <thead><tr><th>Title</th><th>Deleted At</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($blogs as $b)
      <tr>
        <td>{{ $b->title }}</td>
        <td>{{ $b->deleted_at }}</td>
        <td>
          <form method="POST" action="{{ route('admin.blogs.restore', $b->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success">Restore</button></form>
          <form method="POST" action="{{ route('admin.blogs.forceDelete', $b->id) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Force Delete</button></form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $blogs->links() }}
@endsection
