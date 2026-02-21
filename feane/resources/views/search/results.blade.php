@extends('layout.master')


@section('content')

 <section class="food_section layout_padding-bottom">
    <div class="container">

        <div class="heading_container heading_center">
            <h2>
                Qidiruv natijalari
            </h2>

            @if($query)
                <p>"{{ $query }}" bo‘yicha {{ $foods->count() }} ta natija topildi</p>
            @endif
        </div>

        <div class="filters-content">
            <div class="row grid">

                @forelse($foods as $food)

                    <div class="col-sm-6 col-lg-4 all cat-{{ $food->category->id ?? '' }}">
                        <div class="box">

                            <div class="img-box">
                                <img src="{{ asset('temp/images/' . $food->image) }}" alt="{{ $food->name }}">
                            </div>

                            <div class="detail-box">

                                <h5>{{ $food->name }}</h5>

                                <p>
                                    {{ $food->description }}
                                </p>

                                <div class="options">

                                    @if($food->discount)
                                        <h6>
                                            <del>{{ $food->price }} so'm</del>
                                            {{ $food->discount }} so'm
                                        </h6>
                                    @else
                                        <h6>
                                            {{ $food->price }} so'm
                                        </h6>
                                    @endif

                                </div>

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="col-12 text-center">
                        <h4>Hech qanday natija topilmadi</h4>
                    </div>

                @endforelse

            </div>
        </div>


    </div>
</section>


@endsection