@extends('layouts.main')

@section('content')
<h3>Edit Blog</h3>

<form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Title</label>
    <input name="title" class="form-control" value="{{ $blog->title }}" required>
  </div>
  <div class="mb-3">
    <label>Content</label>
    <textarea name="content" class="form-control" rows="6" required>{{ $blog->content }}</textarea>
  </div>
  <div class="mb-3">
    <label>Image (optional)</label>
    <input type="file" name="image" class="form-control">
    @if($blog->image)
      <img src="{{ asset('storage/blogs/' . $blog->image) }}" style="max-width:150px;margin-top:10px;">
    @endif
  </div>
  <div class="mb-3">
    <label>Categories</label><br>
    @foreach($categories as $c)
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $c->id }}" id="cat{{ $c->id }}" {{ in_array($c->id, $blog->categories->pluck('id')->toArray()) ? 'checked' : '' }}>
        <label class="form-check-label" for="cat{{ $c->id }}">{{ $c->name }}</label>
      </div>
    @endforeach
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
