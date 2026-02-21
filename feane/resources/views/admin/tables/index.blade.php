@extends('layout.admin-master')


@section('content')

<div class="container">
    <h2>Stollar ro'yxati</h2>
    <a href="{{ route('admin.tables.create') }}" class="btn btn-primary mb-3">+ Ishtimoiy tarmoqlar manzilini qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Necha kishilig stol</th>
                <th>Stol soni</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tables as $table)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $table->capacity }}</td>
                <td>{{ $table->quantity }}</td>
                <td>
                    <a href="{{ route('admin.tables.edit', $table->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" style="display:inline-block">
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