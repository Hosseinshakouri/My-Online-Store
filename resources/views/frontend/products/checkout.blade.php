@extends('layouts.frontend.master')

@section('content')
<div>
    <!-- content placeholder -->
    <div class="container">
        <div class="row">
            <div class="content-text">
                <div class="page-body page-cart">
                        
                        <div class="col s12 l9 m8">
                            <h1 class="page-title">سبد خرید شما</h1>
                            <div class="cart_list">
                                <table class="bordered  striped highlight centered responsive-table">
                                    <thead>
                                        <tr>
                                            <th data-field="name">نام محصول</th>
                                            <th data-field="price">قیمت</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($products as $id => $product)
                                        <tr>
                                            <td>{{ $product['title'] }}</td>
                                            <td>{{ $product['price'] }} تومان</td>
                                           
                                            
                                        </tr>
                                        @endforeach




                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="center-align"></td>
                                            <td class="center-align">جمع مبلغ کل: <span class="text-bold pink-text">{{ $productsprice }}</span></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row">
                                <div class="col s12 center-align">
                                    <br />
                                    <button type="submit" class="btn white-text green darken-2">تایید و پرداخت</button>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content placeholder end -->
</div>
<footer>
    <div id="footer_top">
        <div class="container">
            <div class="row">
                <div class="col s12 l4 m4 right">
                    <div class="col s6 l6 m6 right x12">
                        <h4>درباره فَشِن شاپ</h4>
                        <ul class="footer_list">
                            <li><a href="about.html">مزایای فشن شاپ</a></li>
                            <li><a href="about.html">راهنمای خرید از فشن شاپ</a></li>
                            <li><a href="about.html">وبلاگ فشن شاپ</a></li>
                            <li><a href="about.html">فشن شاپ در رسانه ها</a></li>
                            <li><a href="about.html">تامین کنندگان کالا</a></li>
                            <li><a href="about.html">همکاری با فشن شاپ</a></li>
                        </ul>
                    </div>
                    <div class="col m6 l6 s6 x12">
                        <h4>راهنمای مشتریان</h4>
                        <ul class="footer_list">
                            <li><a href="about.html">پرسش های متداول</a></li>
                            <li><a href="about.html">روش های بازگرداندن کالا</a></li>
                            <li><a href="about.html">شرایط و قوانین</a></li>
                            <li><a href="about.html">کنترل کیفیت و بسته بندی</a></li>
                            <li><a class="bold" href="contact.html">تماس با فشن شاپ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col s12 l8 m8">
                    <div class="col s12 m6 right content-text">
                        متقاضی محترم، در صورتی که قالب جاری مطابق سلیقه و خواسته ی شما نیست همین حالا با شماره ی زیر تماس گرفته و با 40% تخفیف، قالب اختصاصی مورد نظر خود را سفارش دهید.<br />
                        <b><i class="fa fa-phone"></i>&nbsp;&nbsp;09190700296&nbsp;(حیدری)</b>
                    </div>
                    <div class="col s12 m6">
                        <div id="newsletter">
                            <p>با عضویت در خبرنامه سایت می توانید از جدیدترین محصولات اضافه شده به فروشگاه و فروش های ویژه با خبر شوید.</p>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col s12">
                                        <div class="row">
                                            <div class="input-field">
                                                <input id="icon_prefix" type="text" class="validate" />
                                                <label for="icon_prefix">ایمیل</label>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="row">
                                            <div class="input-field">
                                                <input id="icon_telephone" type="tel" class="validate" />
                                                <label for="icon_telephone">شماره موبایل</label>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="row">
                                            <div class="input-field">
                                                <button class="btn grey waves-effect" type="submit">
                                                    ارسال
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
    <div id="foote_middle" class="grey lighten-2">
        <div class="container">
            <div class="row">
                <div class="col s12 m4 footer_col">
                    <h4>ارتباط با ما</h4>
                    <div class="footer_contactus content-text">
                        <p><i class="fa fa-home"></i>&nbsp;آدرس: لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.</p>
                        <p><i class="fa fa-phone"></i>&nbsp;تلفن های تماس: 02188888888 - 02199999999</p>
                    </div>
                </div>
                <div class="col s12 m4 footer_col">
                    <h4>درباره فروشگاه فشن شاپ</h4>
                    <div class="content-text">
                        <p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز ....</p>
                    </div>
                </div>
                <div class="col s12 m4 footer_col">
                    <h4>قوانین و مقررات</h4>
                    <div class="content-text">
                        تمامی محصولات این فروشگاه حسب مورد دارای مجوزهای لازم از سازمان های مربوطه می باشد.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
    <div id="footer_bot" class="grey darken-2">
        <div class="container">
            <div class="row">
                <div class="col s8 x12 right right-align">
                    <div class="copyright">
                        کلیه حقوق مادی و معنوی این سایت متعلق به تیم Madnessweb می باشد.
                    </div>
                </div>
                <div class="col s4 x12 left-align">
                    <ul id="footer_socials">
                        <li><a href="contact.html"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="contact.html"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="contact.html"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="contact.html"><i class="fa fa-google-plus"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- cart -->
<div id="cd-shadow-layer"></div>
<div id="cd-cart">
    <span class="closebox"><i class="fa fa-times"></i></span>
    <h2>سبد خرید</h2>
    <ul class="cd-cart-items">
        <li>
            <strong>شلوار جین مردانه</strong>
            <div class="cd-cart-option">
                <p>تعداد:&nbsp;<span class="cd-qty">3 عدد</span></p>
                <p>قیمت:&nbsp;<span class="cd-price">۱،۲۰۰،۰۰۰ ریال</span></p>
            </div>
            <a href="#" class="cd-item-remove cd-img-replace">Remove</a>
        </li>


        <li>
            <strong>تیشرت دخترانه</strong>
            <div class="cd-cart-option">
                <p>تعداد:&nbsp;<span class="cd-qty">3 عدد</span></p>
                <p>قیمت:&nbsp;<span class="cd-price">۵۵۰،۰۰۰ ریال</span></p>
            </div>
            <a href="#" class="cd-item-remove cd-img-replace">Remove</a>
        </li>
        <li>
            <strong>تیشرت پسرانه</strong>
            <div class="cd-cart-option">
                <p>تعداد:&nbsp;<span class="cd-qty">3 عدد</span></p>
                <p>قیمت:&nbsp;<span class="cd-price">۵۹۰،۰۰۰ ریال</span></p>
            </div>
            <a href="#" class="cd-item-remove cd-img-replace">Remove</a>
        </li>
    </ul>
    <!-- cd-cart-items -->

    <div class="cd-cart-total">
        <p>جمع مبلغ کل:&nbsp;<span>۲،۹۲۰،۰۰۰ ریال</span></p>
    </div>
    <!-- cd-cart-total -->

    <a href="#" class="checkout-btn"><i class="fa fa-chevron-circle-right"></i>&nbsp;پرداخت</a>

    <p class="cd-go-to-cart"><a href="cart.html">برو به سبد خرید&nbsp;<i class="fa fa-hand-o-left"></i></a></p>
</div>
<!-- cart -->
<!-- Sidebar -->
<div class='sidebar'>
    <span class="closebox"><i class="fa fa-times"></i></span>
    <div class='title'>دسته بندی محصولات</div>
    <ul class='nav'>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/1.png" />
                </div>
                <span>شلوار مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/2.png" />
                </div>
                <span>تیشرت مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/3.png" />
                </div>
                <span>کلاه مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/4.png" />
                </div>
                <span>پیراهن مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/6.png" />
                </div>
                <span>لباس مجلسی زنانه</span>
            </a>
        </li>

        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/6.png" />
                </div>
                <span>لباس مجلسی زنانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/7.png" />
                </div>
                <span>کت مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/5.png" />
                </div>
                <span>شلوار زنانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/8.png" />
                </div>
                <span>کیف زنانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/9.png" />
                </div>
                <span>پلیور مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/10.png" />
                </div>
                <span>شلوارک مردانه</span>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="sb_img">
                    <img src="sample/clothing/6.png" />
                </div>
                <span>لباس مجلسی زنانه</span>
            </a>
        </li>
    </ul>
</div>
<!-- End Sidebar -->
<!-- login -->
<div class="form-wrap login-wrap bx_form">
    <h4>ورود به سایت</h4>
    <input type="text" placeholder="نام کاربری" name="un" />
    <input type="password" placeholder="کلمه عبور" name="pw" />
    <p class="center-align">
        <button type="button" class="btn pink accent-3 white-text btn-block waves-effect waves-light">ورود</button>

        @endsection