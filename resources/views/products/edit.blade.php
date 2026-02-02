@extends('layouts.app')

@section('content')
    <h1>Редактировать товар</h1>
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Категория</label>
            <select name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Название</label>
            <input type="text" name="title" value="{{ $product->title }}" required>
        </div>

        <div>
            <label>Описание</label>
            <textarea name="description" required>{{ $product->description }}</textarea>
        </div>

        <div>
            <label>Цена</label>
            <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
        </div>

        <button type="submit">Сохранить</button>
    </form>
@endsection
