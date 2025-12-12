@extends('layouts.main')

@section('content')
<div class="card">
  @if($blog->image)
    <img src="{{ asset('storage/blogs/' . $blog->image) }}" class="card-img-top" alt="">
  @endif
  <div class="card-body">
    <h3 class="card-title">{{ $blog->title }}</h3>
    <p class="card-text">{!! nl2br(e($blog->content)) !!}</p>
    <p>
      @foreach($blog->categories as $c)
        <span class="badge bg-secondary">{{ $c->name }}</span>
      @endforeach
    </p>

    {{-- زر المفضلة --}}
    @auth
      <form method="POST" action="{{ route('blog.favorite', $blog) }}">
        @csrf
        <button class="btn btn-outline-danger">Toggle Favorite</button>
      </form>
    @endauth
  </div>
</div>
@endsection
