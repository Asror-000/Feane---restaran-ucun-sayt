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

<form action="{{ route('admin.reservations.update',$reservation->id) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="table_id" class="form-control mb-2">
        @foreach($tables as $table)
            <option value="{{ $table->id }}"
                {{ $reservation->table_id == $table->id ? 'selected' : '' }}>
                {{ $table->capacity }} kishilik
            </option>
        @endforeach
    </select>

    <input type="text" name="name" value="{{ old('name',$reservation->name) }}" class="form-control mb-2">
    <input type="text" name="phone" value="{{ old('phone',$reservation->phone) }}" class="form-control mb-2">
    <input type="email" name="email" value="{{ old('email',$reservation->email) }}" class="form-control mb-2">
    <input type="date" name="date" value="{{ $reservation->date->format('Y-m-d') }}" class="form-control mb-2">
    <input type="time" name="start_time" value="{{ $reservation->start_time }}" class="form-control mb-2">
    <input type="time" name="end_time" value="{{ $reservation->end_time }}" class="form-control mb-2">

    <button class="btn btn-primary">Saqlash</button>
</form>

</div>
@endsection
