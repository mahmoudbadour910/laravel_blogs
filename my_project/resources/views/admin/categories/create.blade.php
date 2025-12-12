@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>إضافة تصنيف جديد</h2>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">اسم التصنيف</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
