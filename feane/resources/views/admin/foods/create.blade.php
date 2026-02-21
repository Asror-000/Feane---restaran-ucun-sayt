@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Yangi ovqat qoshish</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.foods.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Ovqat nomi</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="exampleInputCategory1">Ovqat haqida</label>
            <textarea type="text" name="description" class="form-control" id="description"></textarea>
        </div>

        <div class="mb-3">
            <label>Ovqat narxi</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label>Ovqat rasmi</label>
            <input type="file" name="image" class="form-control" value="{{ old('image') }}" required>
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


        <div class="form-group">
            <label for="exampleInputCategory1">Kategoriani tanlang</label>
                     
            <select name="category_id" id="" class="form-control">
                @foreach($categories as $category)
                    <option value="{{$category->id}}">{{$category->name}}</option>
                @endforeach
            </select>
        </div>


        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
