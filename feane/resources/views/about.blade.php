@extends('layout.master')


@section('content')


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

@endsection