<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="{{asset('temp/images/favicon.png') }}" type="">

  <title> Feane </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{asset('temp/css/bootstrap.css') }}" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="{{asset('temp/css/font-awesome.min.css') }}" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="{{asset('temp/css/style.css') }}" rel="stylesheet" />
  <!-- responsive style -->
  <link href="{{asset('temp/css/responsive.css') }}" rel="stylesheet" />

</head>

<body>


 <div class="hero_area">
    <div class="bg-box">
      <img src="{{asset('temp/images/hero-bg.jpg') }}" alt="">
</div>
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="{{route('home.page')}}">
            <span>
              Feane
            </span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item active">
                <a class="nav-link" href="{{route('home.page')}}">Bosh sahifa <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{route('menu.page')}}">Menu</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{route('about.page')}}">Haqida</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{route('book.page')}}">Fikir qoldirish</a>
              </li>
            </ul>
            <div class="user_option">
            
            
              <form  action="{{ route('search') }}" method="GET" class="form-inline" style="display:flex; align-items:flex-center; justify-content:center;">

               <input type="text" placeholder="Qidiruv..." name="query" value="{{ request('query') }}"  style="border-radius:7px; border: 2px solid #ffbe33; color:black; outline:none;">

                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                  <i class="fa fa-search" aria-hidden="true"></i>
                </button>
              </form>
              @guest
                  <a href="{{route('login')}}" class="order_online">
                    Kirish
                  </a>
              @endguest

              @auth
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                     <button
                        type="submit"
                        class="order_online"
                    >
                        Chiqish
                    </button>
                  </form>
                  

              @endauth
            </div>
          </div>
        </nav>
      </div>
    </header>
    

    
    <!-- slider section -->
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>                   
                      Tez ovqatlanish restorani
                    </h1>
                    <p>
                      Bizning fast food — bu shunchaki ovqat emas, bu rohat!
                      Do‘stlar bilan, oila bilan yoki yolg‘iz bo‘lsangiz ham — eng to‘g‘ri tanlov!
                    </p>
                  
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>                   
                      Tez ovqatlanish restorani
                    </h1>
                    <p>
                     Mazali fast food bu yerda.
Tez tayyorlanadi, issiq beriladi.
Narxlar hamyonbop.
Bir marta tatib ko‘ring — yana kelasiz!
                    </p>
                  
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>                   
                      Tez ovqatlanish restorani
                    </h1>
                    <p>
                     Tez va mazali fast food.
                    Har kuni yangi tayyorlanadi.
                    Halol mahsulot, toza xizmat.
                    Burger, lavash, hot-dog va ichimliklar bor.
                    Och qolsangiz — to‘g‘ri manzil shu!
                    </p>
                  
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
            <li data-target="#customCarousel1" data-slide-to="1"></li>
            <li data-target="#customCarousel1" data-slide-to="2"></li>
          </ol>
        </div>
      </div>

    </section>
    <!-- end slider section -->
  </div>

  <!-- offer section -->

  <section class="offer_section layout_padding-bottom">
    <div class="offer_container">
      <div class="container ">
        <div class="row">
@foreach($discountFoods as $food)
<div class="col-md-6">
  <div class="box">
    <div class="img-box">
      <img src="{{ asset('temp/images/'.$food->image) }}" alt="{{ $food->name }}">
    </div>

    <div class="detail-box">
      <h5>{{ $food->name }}</h5>

      <h6>
        <span>{{ $food->discount }}%</span> Chegirma
      </h6>

      <a >
          <strong>{{ $food->final_price }} so‘m</strong>
        <!-- svg o‘sha-o‘sha -->
      </a>
    </div>
  </div>
</div>
@endforeach

        </div>
      </div>
    </div>
  </section>

  <!-- end offer section -->

  <!-- food section -->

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
      <div class="btn-box">
        <a href="{{route('all.menu')}}">
          Hammasini ko'rish
        </a>
      </div>
    </div>
  </section>

  <!-- end food section -->

  <!-- about section -->

  <section class="about_section layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="{{asset('temp/images/about-img.png') }}" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
               
                Biz Feanemiz
              </h2>
            </div>
            <p>
              Mazali va sifatli fast food sizni kutmoqda.
Bizda har kuni yangi mahsulotlardan tayyorlangan burger, lavash, hot-dog va boshqa tezkor taomlar mavjud.
Ovqatlarimiz halol, toza va did bilan pishiriladi.
Buyurtmalar tez tayyorlanadi, kutib qolmaysiz.
Narxlar hamyonbop, sifat esa doimo yuqori.
Oilangiz, do‘stlaringiz yoki yolg‘iz bo‘lsangiz ham — mazali ovqat uchun eng to‘g‘ri tanlov shu.
Och qolsangiz, uzoq qidirmang — mazasi bilan esda qoladigan fast food shu yerda.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end about section -->

  <!-- book section -->
<section id="book_section" class="book_section layout_padding">
    <div class="container">
        <div class="heading_container">
            <h2>Stol bron qilish</h2>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form_container">

                    {{-- Xatolar chiqishi --}}
                    @if ($errors->any())
                      <div class="alert alert-danger">
                          <ul class="mb-0">
                              @foreach($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                          </ul>
                      </div>
                  @endif


                    {{-- Success xabar --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('table_reservations.store') }}" method="POST">
                        @csrf

                        <div>
                            <input type="text" name="name" class="form-control" placeholder="Sizning ismingiz" required />
                        </div>

                        <div>
                            <input type="text" name="phone" class="form-control" placeholder="Tel raqamingiz" required />
                        </div>

                        <div>
                            <input type="email" name="email" class="form-control" placeholder="Sizning email" required />
                        </div>

                        <div>
<select name="table_id" class="form-control" required>
    <option value="" disabled selected>Necha kishilik stol?</option>
    @foreach($tables as $table)
        <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
            {{ $table->capacity }} kishilik
        </option>
    @endforeach
</select>

@error('table_id')
    <div class="text-danger">{{ $message }}</div>
@enderror


                        </div>

                        <div>
                            <input type="date" name="date" class="form-control" required>
                        </div>

                        <div>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>

                        <div>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>

                        <div class="btn_box">
                            <button type="submit" class="btn btn-primary">
                                Bronni amalga oshirish
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="map_container">
                    <div id="googleMap"></div>
                </div>
            </div>
        </div>
    </div>
</section>

  <!-- end book section -->

  <!-- client section -->

  <section class="client_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center psudo_white_primary mb_45">
        <h2>
          Mijozlarni biz haqimizda fikirlari
        </h2>
      </div>
      <div class="carousel-wrap row ">
        <div class="owl-carousel client_owl-carousel">
          @foreach($comments as $comment)
            <div class="item">
              <div class="box">
                <div class="detail-box">
                  <p>
                    {{$comment->comment}}
                  </p>
                  <h6>
                    {{$comment->name}}
                  </h6> 
                </div>
                <div class="img-box">
<img src="{{ asset('storage/'.$comment->image) }}" alt="" class="box-img">
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- footer section -->
  <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>
              Kontaklar
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Manzil
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Koll center +01 1234567890
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  demo@gmail.com
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">
              Feane
            </a>
            <p>

Bu Internetdagi birinchi haqiqiy generatorga aylanishi kerak. U bilan birlashtirilgan 200 dan ortiq lotin so'zlaridan iborat lug'atdan foydalaniladi            </p>
            <div class="footer_social">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-pinterest" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>
            
          </h4>Ish vaqti
          <p>
            Har kuni
          </p>
          <p>
            10.00 - 10.00 
          </p>
        </div>
      </div>
      <div class="footer-info">
        <p>
          &copy; <span id="displayYear"></span> All Rights Reserved By
          <a href="https://html.design/">Free Html Templates</a><br><br>
          &copy; <span id="displayYear"></span> Distributed By
          <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
        </p>
      </div>
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script src="{{asset('temp/js/jquery-3.4.1.min.js') }}"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="{{asset('temp/js/bootstrap.js') }}"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <!-- nice select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <!-- custom js -->
  <script src="{{asset('temp/js/custom.js') }}"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>

</html>

  <!-- end client section -->
