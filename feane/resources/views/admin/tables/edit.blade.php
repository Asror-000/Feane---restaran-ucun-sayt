@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Stollar ozgartirish</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tables.update',$table->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Necha kishilig stol</label>
            <input type="text" name="capacity" class="form-control" value="{{ old('capacity',$table->capacity) }}" required>
        </div>

        <div class="mb-3">
            <label>Stol soni</label>
            <input type="text" name="quantity" class="form-control" value="{{ old('quantity',$table->quantity) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
