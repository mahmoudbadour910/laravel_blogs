@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>تعديل التصنيف</h2>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">اسم التصنيف</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}" required>
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
