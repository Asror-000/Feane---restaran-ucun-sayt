@extends('layout.admin-master')


@section('content')

<div class="container">
    <h2>Foydalanuvchilar ro'yxati</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ism</th>
                <th>Email</th>
                <th>Tel raqam</th>
                <th>Roli</th>
                <th>Rasm</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <img src="{{ asset('storage/'.$user->image) }}" alt="" width="50"  class="box-img">
                </td>
                <td>
                    <a href="{{route('admin.user.edit',$user->id)}}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{route('admin.user.delete',$user->id)}}" method="POST" style="display:inline-block">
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