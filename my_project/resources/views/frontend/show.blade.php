<h1 style="color:red; font-size:50px;">SHOW TEST</h1>

@extends('layouts.main')

@section('content')
<div class="card">

  {{-- صورة التدوينة --}}
  @if($blog->image)
    <img src="{{ asset('storage/blogs/' . $blog->image) }}" class="card-img-top" alt="">
  @endif

  <div class="card-body">
    {{-- العنوان --}}
    <h3 class="card-title">{{ $blog->title }}</h3>

    {{-- المحتوى --}}
    <p class="card-text">{!! nl2br(e($blog->content)) !!}</p>

    {{-- التصنيفات --}}
    <p>
      @foreach($blog->categories as $c)
        <span class="badge bg-secondary">{{ $c->name }}</span>
      @endforeach
    </p>

    {{-- زر المفضلة للمستخدم العادي --}}
    @auth
     <form method="POST" action="{{ route('blog.favorite', $blog) }}">

        @csrf
        <button class="btn btn-outline-danger">مفضلة</button>
      </form>
    @endauth

    {{-- أزرار الأدمن فقط --}}
    @auth
      @if(auth()->user()->is_admin)
        <hr>

        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-warning">تعديل</a>

        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger">حذف</button>
        </form>
      @endif
    @endauth
  </div>
</div>
@endsection
