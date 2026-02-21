@extends('layout.master')


@section('content')

 <!-- book section -->
<section class="book_section layout_padding">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="heading_container">
            <h2>
                Biz haqimizda fikirlaringizni yozib qoldiring
            </h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="form_container">

                    {{-- BU YERGA Qo‘yasiz --}}
                    @guest
                        <div class="alert alert-warning">
                            Komment qoldirish uchun iltimos 
                            <a href="{{ route('login') }}">Login</a> 
                            yoki 
                            <a href="{{ route('register') }}">Register</a> qiling
                        </div>
                    @endguest

                    @auth
                        <form action="{{ route('admin.comments.store') }}" method="POST">
                            @csrf

                            <textarea name="comment" class="form-control"
                            placeholder="Komment yozing"></textarea>

                            <button class="btn btn-primary mt-2">
                                Yuborish
                            </button>
                        </form>
                    @endauth

                </div>
            </div>

            <div class="col-md-6">
                <div class="map_container ">
                    <div id="googleMap"></div>
                </div>
            </div>
        </div>
    </div>
</section>

  <!-- end book section -->

@endsection