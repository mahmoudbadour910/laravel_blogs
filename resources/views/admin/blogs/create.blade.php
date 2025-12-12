@extends('layouts.main')

@section('content')
<h3>Create Blog</h3>

<form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label>Title</label>
    <input name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Content</label>
    <textarea name="content" class="form-control" rows="6" required></textarea>
  </div>
  <div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Categories</label><br>
    @foreach($categories as $c)
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $c->id }}" id="cat{{ $c->id }}">
        <label class="form-check-label" for="cat{{ $c->id }}">{{ $c->name }}</label>
      </div>
    @endforeach
  </div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
