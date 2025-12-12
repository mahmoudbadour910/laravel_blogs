@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>المدونات</h3>
  <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">اضافة Blog</a>
</div>

<table class="table">
  <thead><tr><th>Title</th><th>Categories</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($blogs as $b)
      <tr>
        <td>{{ $b->title }}</td>
        <td>@foreach($b->categories as $c)<span class="badge bg-secondary">{{ $c->name }}</span> @endforeach</td>
        <td>
          <a href="{{ route('admin.blogs.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
          <form method="POST" action="{{ route('admin.blogs.destroy', $b) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $blogs->links() }}
@endsection
