@extends('layouts.main')

@section('content')
<div class="row mb-3">
  <div class="col-md-8">
    <form method="GET" class="d-flex mb-3">
      <select name="category" class="form-select me-2" onchange="this.form.submit()">
        <option value="">-- جميع الفئات --</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>
      <noscript><button class="btn btn-primary">فلتر</button></noscript>
    </form>

    @foreach($blogs as $b)
      <div class="card mb-3">
        <div class="row g-0">
          @if($b->image)
          <div class="col-md-4">
            <img src="{{ asset('storage/blogs/' . $b->image) }}" class="img-fluid rounded-start" alt="">
          </div>
          @endif
          <div class="col">
            <div class="card-body">
              <h5 class="card-title">{{ $b->title }}</h5>
              <p class="card-text">{{ \Illuminate\Support\Str::limit($b->content, 180) }}</p>
              <p class="card-text">
                @foreach($b->categories as $c)
                  <span class="badge bg-secondary">{{ $c->name }}</span>
                @endforeach
              </p>
              <a href="{{ route('blog.show', $b) }}" class="btn btn-primary">قراءة</a>
              @auth
@auth
<form method="POST" action="{{ route('blog.favorite', $b) }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-danger">مفضلتي</button>
</form>
@endauth

              @endauth
            </div>
          </div>
        </div>
      </div>
    @endforeach

    {{ $blogs->withQueryString()->links() }}
  </div>

  <div class="col-md-4">
    <h5>الفئات</h5>
    <ul class="list-group">
      @foreach($categories as $c)
        <li class="list-group-item"><a href="{{ route('home', ['category' => $c->id]) }}">{{ $c->name }}</a></li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
