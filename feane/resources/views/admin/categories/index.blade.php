@extends('layout.admin-master')


@section('content')

<div class="container">
    <h2>Kategoriyalar ro'yxati</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">+ Ishtimoiy tarmoqlar manzilini qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Slug</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline-block">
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