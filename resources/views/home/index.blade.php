@extends('home.front')

@section('content')
<div class="container marketing">

    <form action="{{ route('home.index') }}" method="GET" class="row g-2 align-items-center mb-4">
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="all" {{ ($selectedCategory ?? 'all') === 'all' ? 'selected' : '' }}>
                    الكل
                </option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string)($selectedCategory ?? '') === (string)$category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">تصفية</button>
        </div>
    </form>

    <div class="row">
        @forelse ($products as $product)
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="fw-normal">{{ $product->name }}</h2>
                        <p>{{ $product->description }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>لا توجد منتجات ضمن هذا الصنف حالياً.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
