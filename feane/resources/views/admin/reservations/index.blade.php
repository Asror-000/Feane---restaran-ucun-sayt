@extends('layout.admin-master')


@section('content')


@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Ism</th>
            <th>Tel raqam</th>
            <th>Stol</th>
            <th>Sana</th>
            <th>Vaqt</th>
            <th>Amallar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reservations as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->name }}</td>
            <td>{{ $r->phone }}</td>
            <td>{{ $r->table->capacity }} kishilik</td>
            <td>{{ $r->date->format('d.m.Y') }}</td>
            <td>{{ $r->start_time }} - {{ $r->end_time }}</td>
            <td>
                <a href="{{ route('admin.reservations.edit',$r->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.reservations.destroy',$r->id) }}"
                      method="POST"
                      style="display:inline-block"
                      onsubmit="return confirm('O‘chirishga ishonchingiz komilmi?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


@endsection
