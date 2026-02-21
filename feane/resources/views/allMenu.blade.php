@extends('layout.master')

@section('content')

  <section class="food_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
            Bizning Menu
        </h2>
      </div>

      <ul class="filters_menu">
          <li class="active" data-filter="*">Hammasi</li>
          @foreach($categories as $category)
              <li data-filter=".cat-{{ $category->id }}">
                  {{ $category->name }}
              </li>
          @endforeach
      </ul>


      <div class="filters-content">
    <div class="row grid">
        @foreach($categories as $category)
            @foreach($category->foods as $food)
                <div class="col-sm-6 col-lg-4 all cat-{{ $category->id }}">
                    <div class="box">
                        <div class="img-box">
                            <img src="{{ asset('temp/images/'.$food->image) }}" alt="">
                        </div>
                        <div class="detail-box">
                            <h5>{{ $food->name }}</h5>
                            <p>{{ $food->description }}</p>
                            <div class="options">
                                <h6>${{ $food->price }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

      </div>
    </div>
  </section>


@endsection