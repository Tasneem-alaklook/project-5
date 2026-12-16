@extends('layouts.admin')

@section('content')
<div dir="rtl">
    <h2>تعديل المنتج</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">اسم المنتج</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div>
            <label for="quantity">الكمية</label>
            <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity) }}" required>
        </div>

        <div>
            <label for="price">السعر</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" required>
        </div>

        <div>
            <label for="description">الوصف</label>
            <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label for="category_id">الصنف</label>

            @if ($category)
                <p>الصنف الحالي: <strong>{{ $category->name }}</strong> (ID: {{ $category->id }})</p>
            @endif

            <select id="category_id" name="category_id" class="form-control">
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">تحديث</button>
    </form>
</div>
@endsection
