@extends('layout.admin-master')


@section('content')

<div class="container">
    <h2>Kategoriyalar ro'yxati</h2>
    <a href="{{ route('admin.comments.create') }}" class="btn btn-primary mb-3">+ Ishtimoiy tarmoqlar manzilini qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ismi</th>
                <th>Tel raqami</th>
                <th>Email</th>
                <th>Kommenlar</th>
                <th>Rasm</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comments as $comment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $comment->user->name }}</td>
                <td>{{ $comment->user->phone }}</td>
                <td>{{ $comment->user->email }}</td>
                <td>{{ $comment->comment }}</td>
                <td>
  <img 
            src="{{ $comment->user->image 
                ? asset('storage/' . $comment->user->image) 
                : asset('images/default-user.png') }}"
            width="45"
            height="45"
            style="border-radius:50%; object-fit:cover;"
        >
                </td>
                <td>

                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" style="display:inline-block">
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