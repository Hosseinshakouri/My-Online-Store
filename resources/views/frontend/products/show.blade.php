@extends('layouts.frontend.master')

@section('content')

<body>

    <!-- لینک‌های مربوط به کتابخانه‌های CSS و جاوااسکریپت Materialize -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <div>
        <!-- content placeholder -->
        <div class="container">
            <div class="row">
                <div class="col s12 l3 m4 right">
                    <div class="sidebar_section">
                        <div class="sidebar_row box-section">
                            <h4>محصولات مرتبط</h4>

                            @foreach ($simillerProducts as $productItem)
                            <div class="card-panel z-depth-0">
                                <div class="row valign-wrapper">
                                    <div class="col s4 l5 m5 right">
                                        <a href="{{ route('home.products.show', $productItem->id) }}" target="_blank">
                                            <img src="/{{ $productItem->demo_url }}" alt="عنوان محصول" class="circle responsive-img" />
                                        </a>
                                    </div>
                                    <div class="col s8 l7 m7">
                                        <a href="{{ route('home.products.show', $productItem->id) }}" target="_blank">
                                            <span class="black-text">
                                                {{ $productItem->title }}
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col s12 l9 m8">
                <div class="PageContent box-section" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
    <h1 class="page-title">{{ $product->title }}</h1>
    <div class="clearfix"></div>
    <div class="content-text page-body" style="display: flex; flex-direction: column; align-items: center;">
        <section class="row" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
            <div class="col s12 m12 l6 x12 right" style="display: flex; justify-content: center; align-items: center;">
                <div class="image-responsive" style="margin-right: 10px; display: flex; justify-content: center; align-items: center;">
                    <img src="/{{ $product->demo_url }}" class="detail-img" style="height: auto; display: block;" />
                </div>
            </div>
            <div class="clearfix"></div>

            <ul class="p-properties" style="list-style: none; padding: 0; text-align: center;">
                <li>قیمت برای شما:&nbsp;<span>{{ $product->price }} تومان</span></li>
                <li>
                    <!-- فرم افزودن به سبد خرید -->
                    <form action="{{ route('home.basket.add', $product->id) }}" method="POST" style="display: flex; justify-content: center;">
                        @csrf
                        <button class="addtocart btn green white-text waves-effect waves-light" type="submit" style="margin: 0 auto;">
                            <i class="fa fa-cart-plus"></i>&nbsp;افزودن به سبد خرید
                        </button>
                    </form>
                </li>
            </ul>
        </section>

        <div style="text-align: center;">
            {!! $product->description !!}
        </div>
    </div>
</div>


                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#sidebar_color_list a').click(function() {
                var colorid = $(this).attr('data-colorid');
                $(this).toggleClass('selected');
                M.toast({
                    html: 'کد رنگ انتخاب شده: ' + colorid,
                    displayLength: 4000
                });
            });
            $('#sidebar_size_list a').click(function() {
                var sizeid = $(this).attr('data-sizeid');
                $(this).toggleClass('selected');
                M.toast({
                    html: 'کد سایز انتخاب شده: ' + sizeid,
                    displayLength: 4000
                });
            });
            $('.tabs').tabs(); // برای فعال کردن تب‌ها
        });
    </script>

</body>

@endsection