@extends('layouts.admin')

@section('content')
<div dir="rtl">
    <h2>إضافة منتج</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">اسم المنتج</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="quantity">الكمية</label>
            <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" required>
        </div>

        <div>
            <label for="price">السعر</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        <div>
            <label for="description">الوصف</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="category_id">اختر الصنف</label>
            <select id="category_id" name="category_id" class="form-control select-control" required>
                <option value="">اختر الصنف</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">حفظ</button>
    </form>
</div>
@endsection
