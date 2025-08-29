@extends('layouts.frontend.master')


@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>


        <!-- content placeholder -->
        <div class="container">
            <!-- Slider -->
            <div class="row">
                <ul class="accordion-group col s12" id="accordion">
                    <li style="background-image: url('/assets/img/pexels-chuck-2084810.jpg');">
                        <div class="accordion-overlay"></div>
                        <h3><a href="/product-detail.html">محصولات درجه یک </a></h3>
                        <section class="hidden-xs">
                            <article>
                                <p class="content-text">
                                زیباترین محصولات را با ما تجربه کنید 
                                <!-- <span style="display: inline-block; width: 100%;" class="center-align"><a class="slider-more" href="/product-detail.html">اطلاعات بیشتر&nbsp;<i class="fa fa-chevron-circle-left"></i></a></span> -->
                                </p>
                            </article>
                        </section>
                    </li>
                    <li class="out" style="background-image: url('/assets/img/pexels-alipazani-2811088.jpg');">
                        <div class="accordion-overlay"></div>
                        <h3><a href="/product-detail.html">محصولات درجه یک </a></h3>
                        <section class="hidden-xs">
                            <article>
                                <p class="content-text">
                                    زیباترین محصولات را با ما تجربه کنید 
                                    <!-- <span style="display: inline-block; width: 100%;" class="center-align"><a class="slider-more" href="/product-detail.html">اطلاعات بیشتر&nbsp;<i class="fa fa-chevron-circle-left"></i></a></span> -->
                                </p>
                            </article>
                        </section>
                    </li>
                    <li style="background-image: url('/assets/img/pexels-bransodre-2446655.jpg');">
                        <div class="accordion-overlay"></div>
                        <h3><a href="/product-detail.html">محصولات درجه یک </a></h3>
                        <section class="hidden-xs">
                            <article>
                                <p class="content-text">
                                زیباترین محصولات را با ما تجربه کنید 
                                <!-- <span style="display: inline-block; width: 100%;" class="center-align"><a class="slider-more" href="/product-detail.html">اطلاعات بیشتر&nbsp;<i class="fa fa-chevron-circle-left"></i></a></span> -->
                                </p>
                            </article>
                        </section>
                    </li>
                    <li style="background-image: url('/assets/img/pexels-marcela-alessandra-789314-2095544.jpg');">
                        <div class="accordion-overlay"></div>
                        <h3><a href="/product-detail.html">محصولات درجه یک </a></h3>
                        <section class="hidden-xs">
                            <article>
                                <p class="content-text">
                                زیباترین محصولات را با ما تجربه کنید 
                                <!-- <span style="display: inline-block; width: 100%;" class="center-align"><a class="slider-more" href="/product-detail.html">اطلاعات بیشتر&nbsp;<i class="fa fa-chevron-circle-left"></i></a></span> -->
                                </p>
                            </article>
                        </section>
                    </li>
                </ul>
            </div>
            <!-- Slider End -->
        </div>
        <div class="clearfix"></div>
        <div id="goods" class="goods sec_back4">
    <!-- Products -->
    <div class="container">
        <h2 class="box-title box-section">
            پرفروش ترین ها
            <a href="{{ route('home.products.shop') }}">مشاهده ی همه&nbsp;<i class="fa fa-arrow-circle-o-left"></i></a>
        </h2>
        <div class="row">
            @foreach($products->take(4) as $product)
            <div class="product prod_style1 col s6 m6 l3 x12">
                <div class="info">
                    <div class="index image_wrapper" style="background-image: url('/{{$product->demo_url}}')"></div>
                    <div class="text">
                        <h2 class="name"><a href="{{ route('home.products.show', $product->id)}}">{{$product->title}} </a></h2>
                        <p class="description">{!! $product->description !!}</p>
                        <p class="price">{{$product->price}} ریال</p>
                        <p class="center-align">
                        <form action="{{ route('home.basket.add', $product->id) }}" method="POST">
                        @csrf
                            <button type="submit" class="addToCart"><i class="fa fa-cart-plus"></i>&nbsp;افزودن به سبد خرید</button>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- Products End -->
</div>

        <div class="clearfix"></div>
        <div class="container">
            <!-- Products -->
            <section id="special_products" class="box-section">
                <h2 class="box-title">
                    جدیدترین محصولات
                    <a href="{{ route('home.products.shop', ['filters' => 'orderby', 'action' => 'newest']) }}">مشاهده ی همه&nbsp;<i class="fa fa-arrow-circle-o-left"></i></a>
                </h2>
                <div class="row">
                    <div class="slider--inner1">
                        @foreach($products as $product)
                        <!-- product -->
                        <div class="product">
                            <div class="product_image">
                                <a href="{{ route('home.products.show', $product->id)}}">
                                    <img src="/{{$product->demo_url}}" />
                                </a>
                                <div class="product_buttons">
                                    <button class="product_heart tooltipped" data-position="top" data-delay="100" data-tooltip="افزودن به لیست علاقه مندی ها"><i class="fa fa-heart"></i></button>
                                    <button class="product_compare tooltipped" data-position="top" data-delay="100" data-tooltip="مقایسه محصول"><i class="fa fa-random"></i></button>
                                    <button class="add_to_cart tooltipped" data-position="top" data-delay="100" data-tooltip="افزودن به سبد خرید"><i class="fa fa-shopping-cart"></i></button>
                                    <div class="quick_view">
                                        <a href="{{ route('home.products.show', $product->id)}}">
                                            <h6>مشاهده جزئیات</h6>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <h5> {{$product->title}} </h5>
                            <p class="price">{{$product->price}} ریال</p>
                            <div class="product_rating small">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                        </div>
                        <!-- end product -->

                        @endforeach

                    </div>
                    <script>
                        $(document).ready(function() {

                            $('.slider--inner1').owlCarousel({
                                items: 4,
                                loop: true,
                                center: true,
                                nav: true,
                                dots: false,
                                autoplay: false,
                                navText: ['<button class="nav-button" type="button"><i class="fa fa-angle-left"></i></button>', '<button class="nav-button" type="button"><i class="fa fa-angle-right"></i></button>'],
                                responsive: {
                                    // breakpoint from 0 up
                                    0: {
                                        items: 1,
                                        center: false
                                    },
                                    // breakpoint from 480 up
                                    480: {
                                        items: 2,
                                        center: false
                                    },
                                    // breakpoint from 768 up
                                    768: {
                                        items: 3
                                    },
                                    // breakpoint from 992 up
                                    992: {
                                        center: false,
                                        items: 4
                                    },
                                    1200: {
                                        autoplay: true,
                                        center: false,
                                        items: 5
                                    }
                                },
                                rtl: true,
                                responsiveClass: true,
                                margin: 10
                            });
                        });
                    </script>
                </div>
            </section>
            <!-- Products End -->
        </div>
        <div class="clearfix"></div>
        <div class="container">
            <section id="special_products2" class="box-section">
                <h2 class="box-title">
                    محبوب ترین محصولات
                    <a href="{{ route('home.products.shop', ['filters' => 'orderby', 'action' => 'mostpopular']) }}">مشاهده ی همه&nbsp;<i class="fa fa-arrow-circle-o-left"></i></a>
                </h2>
                <div class="row">
    <div class="slider--inner2">
        <!-- product -->
        @foreach($products as $product)
        <div class="product">
            <div class="product_image">
                <a href="{{ route('home.products.show', $product->id)}}">
                    <img src="/{{$product->demo_url}}" class="product_image" />
                </a>
                <div class="product_buttons">
                    <button class="product_heart tooltipped" data-position="top" data-delay="100" data-tooltip="افزودن به لیست علاقه مندی ها"><i class="fa fa-heart"></i></button>
                    <button class="product_compare tooltipped" data-position="top" data-delay="100" data-tooltip="مقایسه محصول"><i class="fa fa-random"></i></button>
                    
                    <button class="add_to_cart tooltipped" data-position="top" data-delay="100" data-tooltip="افزودن به سبد خرید"><i class="fa fa-shopping-cart"></i></button>
                    <div class="quick_view">
                        <a href="{{ route('home.products.show', $product->id)}}">
                            <h6>مشاهده جزئیات</h6>
                        </a>
                    </div>
                </div>
            </div>
            <h5>عنوان محصول عنوان محصول </h5>
            <p class="price">۳،۵۰۰،۰۰۰ ریال</p>
            <div class="product_rating small">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star-o"></i>
                <i class="fa fa-star-o"></i>
            </div>
        </div>
        @endforeach
    </div>
    <script>
        $(document).ready(function() {
            $('.slider--inner2').owlCarousel({
                items: 4,
                loop: true,
                center: true,
                nav: true,
                dots: false,
                autoplay: false,
                navText: ['<button class="nav-button" type="button"><i class="fa fa-angle-left"></i></button>', '<button class="nav-button" type="button"><i class="fa fa-angle-right"></i></button>'],
                responsive: {
                    // breakpoint from 0 up
                    0: {
                        items: 1,
                        center: false
                    },
                    // breakpoint from 480 up
                    480: {
                        items: 2,
                        center: false
                    },
                    // breakpoint from 768 up
                    768: {
                        items: 3
                    },
                    // breakpoint from 992 up
                    992: {
                        center: false,
                        items: 4
                    },
                    1200: {
                        autoplay: false,
                        center: false,
                        items: 5
                    }
                },
                rtl: true,
                responsiveClass: true,
                margin: 10
            });
        });
    </script>
</div>
<style>
.product_image img {
    width: 150px; /* عرض ثابت تصویر */
    height: 150px; /* ارتفاع ثابت تصویر */
    object-fit: cover; /* برش دادن تصویر برای تناسب بهتر */
}
</style>

            </section>
        </div>
      

        <!-- content placeholder end -->
    </div>

    @endsection