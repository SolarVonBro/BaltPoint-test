@extends('layouts.app')

@section('content')
    <h1>Создать Товар</h1>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <div>
            <label>Категория</label>
            <select name="category_id" required>
                <option value="">Select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Название</label>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>Описание</label>
            <textarea name="description" required></textarea>
        </div>

        <div>
            <label>Цена</label>
            <input type="number" step="0.01" name="price" required>
        </div>

        <button type="submit">Сохранить</button>
    </form>
@endsection
