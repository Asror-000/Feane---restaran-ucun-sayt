@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Ovqatni tahrirlash</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.foods.update', $food->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Ovqat nomi</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $food->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Ovqat haqida</label>
            <textarea name="description" class="form-control">{{ old('description', $food->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Ovqat narxi</label>
            <input type="number" name="price" class="form-control"
                   value="{{ old('price', $food->price) }}" required>
        </div>

        <div class="mb-3">
            <label>Hozirgi rasm</label><br>
            @if($food->image)
                <img src="{{ asset('temp/images/'.$food->image) }}" width="120">
            @endif
        </div>

        <div class="mb-3">
            <label>Yangi rasm</label>
            <input type="file" name="image" class="form-control">
        </div>

        
        <div class="mb-3">
            <label>Skidka (%)</label>
            <input type="number" 
                name="discount" 
                class="form-control"
                min="0" 
                max="100"
                value="{{ old('discount', $food->discount ?? 0) }}">
        </div>

        <div class="mb-3">
            <label>Kategoriani tanlang</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $food->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
