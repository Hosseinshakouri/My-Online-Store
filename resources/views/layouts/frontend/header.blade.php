<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="content-language" content="fa" />
    <meta name="apple-itunes-app" content="app-id=10162hffghn90651, affiliate-data=myAffiliateData, app-argument=myURL" />
    <meta name="keywords" content="متاتگ کلمات کلیدی (کلمات کلیدی مدت زیادی است که دیگر پارامتری برای سئو محسوب نمی شود.)" />
    <meta name="description" content="متاتگ توضیحات" />
    <title>فروشگاه فشن</title>
    <!-- favicon -->
    <link rel='shortcut icon' href='/favicon/favicon.ico' type='image/x-icon' />
    <link rel='icon' href='/favicon/favicon.ico' type='image/x-icon' />
    <link rel='apple-touch-icon' href='/favicon/favicon.png' />
    <link rel="apple-touch-icon" sizes="57x57" href="/favicon/apple-icon-57x57.png" />
    <link rel="apple-touch-icon" sizes="60x60" href="/favicon/apple-icon-60x60.png" />
    <link rel="apple-touch-icon" sizes="72x72" href="/favicon/apple-icon-72x72.png" />
    <link rel="apple-touch-icon" sizes="76x76" href="/favicon/apple-icon-76x76.png" />
    <link rel="apple-touch-icon" sizes="114x114" href="/favicon/apple-icon-114x114.png" />
    <link rel="apple-touch-icon" sizes="120x120" href="/favicon/apple-icon-120x120.png" />
    <link rel="apple-touch-icon" sizes="144x144" href="/favicon/apple-icon-144x144.png" />
    <link rel="apple-touch-icon" sizes="152x152" href="/favicon/apple-icon-152x152.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-icon-180x180.png" />
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon/android-icon-192x192.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon/favicon-96x96.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png" />
    <link href="/assets/lib/font-awesome-4.6.2/css/font-awesome.min.css" rel="stylesheet" />
    <link href="/assets/lib/owl.carousel.2.0.0-beta.2.4/assets/owl.carousel.css" rel="stylesheet" />
    <link href="/assets/lib/WOW-master/css/libs/animate.css" rel="stylesheet" />
    <link href="/assets/lib/shopping_cart/css/style.min.css" rel="stylesheet" />
    <link href="/assets/lib/jquery.bxslider/jquery.bxslider.css" rel="stylesheet" />
    <link href="/assets/lib/shop_icons/font/flaticon.min.css" rel="stylesheet" />
    <link href="/assets/lib/materialize/css/materialize.min.css" rel="stylesheet" />
    <link href="/assets/css/main.min.css" rel="stylesheet" />
    <link href="/assets/css/responsive.min.css" rel="stylesheet" />
</head>
<body>

    <section id="topheader">
        <div class="content-text center-align container">
            صفحات طراحی شده برای این قالب شامل 
            <a href="/index.html">صفحه اصلی</a>&nbsp;،&nbsp;<a href="/shop.html">فروشگاه</a>&nbsp;،&nbsp;<a href="/product-detail.html">جزئیات محصول</a>&nbsp;،&nbsp;<a href="/cart.html">سبد خرید</a>&nbsp;،&nbsp;<a href="/about.html">درباره ما</a>&nbsp;و&nbsp;<a href="/contact.html">تماس با ما</a>&nbsp;می باشد.
        </div>
    </section>
    <span class="open_help" onclick="toggleTopHeader()"><i class="fa fa-angle-down"></i></span>

    <header id="header">
        <div class="container">
            <div class="row">
                <div class="col logo_wrapper s3 m3 l3 right-align right">
                    <div class="logo">
                        <a href="/index.html">
                            <img src="/assets/img/logo.jpg" height="100" />
                        </a>
                    </div>
                </div>
                <div class="col header_wrapper s9 m9 l9">
                    <div class="header_right">
                        <div class="categories">
                            <button id="btnSidebar" class="waves-effect btn pink accent-3 white-text waves-light" type="button"><span>دسته بندی ها</span></button>
                        </div>
                        <div id="searchbox" class="waves-effect waves-light" action="{{ route('home.products.all')}}">
                            <input type="search" placeholder="عبارت مورد نظر خود را جستجو نمایید..." />
                            <button type="button" id="btnSearch"><i class="flaticon-magnifying-glass-browser"></i></button>
                        </div>
                    </div>
                    <div class="header_left">
                        <div class="header_links">
                            <ul>
                                <li><a href="#" class="waves-effect login_trigger"><i class="flaticon-user-login-button"></i>&nbsp;وارد شوید</a></li>
                                <li><a href="#" class="modal-trigger signup_trigger waves-effect"><i class="flaticon-add-contact"></i>&nbsp;ثبت نام کنید</a></li>
                            </ul>
                        </div>
                        <div id="shopping_cart" class="wow flash" data-wow-duration="3s" data-wow-delay="2s">
                            <a id="cd-cart-trigger" class="waves-effect" href="javascript:void(0);">
                                <i class="flaticon-commerce-1"></i>
                                &nbsp;&nbsp;
                                سبد خرید
                                <span class="badge">{{ Cookie::has('basket') ? count(json_decode(Cookie::get('basket'), true)) : 0 }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- اسکریپت‌ها -->
    <script src="/assets/js/jquery-2.0.2.min.js"></script>
    <script src="/assets/lib/hero-slider/js/main.js"></script>
    <script src="/assets/js/homepage.js"></script>

</body>
</html>
