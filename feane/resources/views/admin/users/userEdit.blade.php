@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Foydalanuvchini tahrirlash</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.user.update',$user->id) }}" method="POST" enctype="multipart/form-data">>
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Foydalanuvchini ismi</label>
            <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Foydalanuvchini email</label>
            <input type="text" name="email" class="form-control" value="{{ old('email',$user->email) }}" required>
        </div>

        <div class="mb-3">
            <label>Foydalanuvchini paroli</label>
            <input type="text" name="password" class="form-control" value="{{ old('password') }}" required>
        </div>

        <div class="mb-3">
            <label>Foydalanuvchini tel raqami</label>
            <input type="number" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}" required>
        </div>

        <div class="mb-3">
            <label>Foydalanuvchini roli</label>
            <input type="text" name="role" class="form-control" value="{{ old('role',$user->role) }}" required>
        </div>

        <div class="mb-3">
            <label>Yangi rasm</label>
            <input type="file" name="image" class="form-control">
            <img src="{{ asset('storage/'.$user->image) }}" alt="" width="50"  class="box-img">
        </div>
        

        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
