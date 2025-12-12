@extends('layouts.main')

@section('content')
<h4>مفضلتي</h4>
@foreach($blogs as $b)
  <div class="card mb-2">
    <div class="card-body">
      <h5>{{ $b->title }}</h5>
      {{-- الرابط الصحيح لعرض التدوينة --}}
      <a href="{{ route('blog.show', $b) }}" class="btn btn-sm btn-primary">عرض</a>

      {{-- الرابط الصحيح لتحديث المفضلة --}}
      <form method="POST" action="{{ route('blog.favorite', $b) }}" class="d-inline">
        @csrf
        <button class="btn btn-sm btn-danger">ازالة</button>
      </form>
    </div>
  </div>
@endforeach

{{ $blogs->links() }}
@endsection
