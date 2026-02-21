@extends('layout.admin-master')


@section('content')

<div class="container">
    <h2>Menu ovqatlari ro'yxati</h2>
    <a href="{{ route('admin.foods.create') }}" class="btn btn-primary mb-3">+ Menuga ovqat qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Slug</th>
                <th>Ovqat haqida</th>
                <th>Narxi</th>
                <th>Kategoriyasi</th>
                <th>Rasmi</th>
                <th>Chegirma narx</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($foods as $food)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $food->name }}</td>
                <td>{{ $food->slug }}</td>
                <td>{{ $food->description }}</td>
                <td>{{ $food->price }}</td>
                <td>{{ $food->category->name }}</td>
                <td>
                    <img src="{{ asset('temp/images/'.$food->image) }}" width="120">
                </td>
                <td>
                    @if($food->discount > 0)
                        <del>{{ $food->price }} so‘m</del>
                        <strong>{{ $food->final_price }} so‘m</strong>
                    @else
                        <p>-</p>
                    @endif

                </td>
                <td>
                    <a href="{{ route('admin.foods.edit', $food->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.foods.destroy', $food->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">O‘chirish</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection