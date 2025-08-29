@extends('layouts.frontend.master')


@section('content')

<body>
    <link href="assets/css/responsive.min.css" rel="stylesheet" />
    <section id="topheader">
        <div class="content-text center-align container">
            صفحات طراحی شده برای این قالب شامل <a href="index.html">صفحه اصلی</a>&nbsp;،&nbsp;<a href="shop.html">فروشگاه</a>&nbsp;،&nbsp;<a href="product-detail.html">جزئیات محصول</a>&nbsp;،&nbsp;<a href="cart.html">سبد خرید</a>&nbsp;،&nbsp;<a href="about.html">درباره ما</a>&nbsp;و&nbsp;<a href="contact.html">تماس با ما</a>&nbsp;می باشد.
        </div>
    </section>
    <span class="open_help" onclick="toggleTopHeader()"><i class="fa fa-angle-down"></i></span>


    <div>
        <!-- content placeholder -->
        <section class="shop_section">
            <div class="container">
                <div class="row">
                    <div class="col s12 m12 l3 right">
                        <div class="sidebar_section offset">
                            <div class="sidebar_row box-section">
                                <h4>فیلتر قیمت:</h4>
                                <div id="price-slider"></div>
                                <div class="priceSliderWrapper">
                                    <span class="price1"></span>
                                    <span class="price2"></span>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="sidebar_row box-section">
                                <h4>فیلتر رنگ:</h4>
                                <div id="sidebar_color_list" class="sidebar_item_list">
                                    <ul>
                                        <li><a href="javascript:void(0);" data-colorid="13"><span style="color: black"><i class="fa fa-square"></i></span></a></li>
                                        <li><a href="javascript:void(0);" data-colorid="44"><span style="color: red"><i class="fa fa-square"></i></span></a></li>
                                        <li><a href="javascript:void(0);" data-colorid="5"><span style="color: green"><i class="fa fa-square"></i></span></a></li>
                                        <li><a href="javascript:void(0);" data-colorid="14"><span style="color: yellow"><i class="fa fa-square"></i></span></a></li>
                                        <li><a href="javascript:void(0);" data-colorid="22"><span style="color: orange"><i class="fa fa-square"></i></span></a></li>
                                        <li><a href="javascript:void(0);" data-colorid="19"><span style="color: orangered"><i class="fa fa-square"></i></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="sidebar_row box-section">
                                <h4>فیلتر سایز:</h4>
                                <div id="sidebar_size_list" class="sidebar_item_list">
                                    <ul>
                                        <li><a href="javascript:void(0);" data-sizeid="2">S</a></li>
                                        <li><a href="javascript:void(0);" data-sizeid="3">M</a></li>
                                        <li><a href="javascript:void(0);" data-sizeid="4">L</a></li>
                                        <li><a href="javascript:void(0);" data-sizeid="5">XL</a></li>
                                        <li><a href="javascript:void(0);" data-sizeid="6">XXL</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="sidebar_row box-section">
                                <h4>فیلتر برندهای محصولات:</h4>
                                <div id="sidebar_brands">
                                    <ul>
                                        <li>
                                            <input type="checkbox" data-groupid="1" id="sb_group-1" />
                                            <label for="sb_group-1">گروه محصول 1</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="2" id="sb_group-2" />
                                            <label for="sb_group-2">گروه محصول 2</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="3" id="sb_group-3" />
                                            <label for="sb_group-3">گروه محصول 3</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="4" id="sb_group-4" />
                                            <label for="sb_group-4">گروه محصول 4</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="5" id="sb_group-5" />
                                            <label for="sb_group-5">گروه محصول 5</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="6" id="sb_group-6" />
                                            <label for="sb_group-6">گروه محصول 6</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="7" id="sb_group-7" />
                                            <label for="sb_group-7">گروه محصول 7</label>
                                        </li>
                                        <li>
                                            <input type="checkbox" data-groupid="8" id="sb_group-8" />
                                            <label for="sb_group-8">گروه محصول 8</label>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="col s12 m12 l9">
                        <div class="products">
                            <div class="clearfix"></div>
                            <div class="row">
                                <div class="col s12 m6 right existwrapper right-align rtl">
                                    <p>
                                        <input type="checkbox" id="chkExist" />
                                        <label for="chkExist">
                                            موجود باشد؟
                                        </label>
                                    </p>
                                </div>
                                <div class="col s12 m6">
                                    <div class="switch products_view_type">
                                        <label>
                                            <i class="fa fa-th"></i>
                                            <input type="checkbox" onchange="change_viewtype(this)" id="chkViewType" />
                                            <span class="lever"></span>
                                            <i class="fa fa-list"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row">
                                @foreach($products as $product)

                                <div class="product prod_style1 col s6 m6 l4 x12 product--item view-grid is_exist">
                                    <div class="info wow fadeInLeft" data-wow-delay="0s">
                                        <div class="index image_wrapper" style="background-image: url('{{ $product->demo_url }}')"></div>
                                        <div class="text">
                                            <h2 class="name"><a href="product-detail.html">{{$product->title}}</a></h2>
                                            <p class="description">{!! $product->description !!}</p>
                                            <p class="price">{{$product->price}}ریال</p>
                                            <div class="product-colors"><span style="background-color: black;"></span><span style="background-color: green;"></span><span style="background-color: orange;"></span><span style="background-color: red;"></span></div>

                                            <p class="center-align">
                                            <a href="{{route ('home.basket.add',$product->id )}}" class="button">افزودن به سبد خرید</a>                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @endforeach

                            </div>
                            <div class="clearfix"></div>
                            <div class="row">
                                <div class="_pagination" style="text-align: center; margin-top: 20px;">
                                    <ul style="list-style: none; padding: 0; margin: 0; display: inline-flex;">
                                        <li class="prev disabled" style="margin: 0 5px;">
                                            <a href="#" style="color: #ccc; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">&lt;</a>
                                        </li>
                                        <li class="active" style="margin: 0 5px;">
                                            <a href="#" style="color: white; padding: 10px 15px; background: #3498db; border-radius: 5px; text-decoration: none; transition: 0.3s;">1</a>
                                        </li>
                                        <li style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">2</a>
                                        </li>
                                        <li style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">3</a>
                                        </li>
                                        <li style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">4</a>
                                        </li>
                                        <li style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">5</a>
                                        </li>
                                        <li style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">6</a>
                                        </li>
                                        <li class="next" style="margin: 0 5px;">
                                            <a href="#" style="color: #3498db; padding: 10px 15px; background: #f5f5f5; border-radius: 5px; text-decoration: none; transition: 0.3s;">&gt;</a>
                                        </li>
                                    </ul>
                                </div>

                                <script>
                                    $(document).ready(function() {
                                        $('._pagination li').on('click', function(event) {
                                            event.preventDefault();
                                            var $this = $(this),
                                                $pagination = $this.parent(),
                                                $pages = $pagination.children(),
                                                $active = $pagination.find('.active');

                                            if ($this.hasClass('prev')) {
                                                if ($pages.index($active) > 1) {
                                                    $active.removeClass('active').prev().addClass('active');
                                                }
                                            } else if ($this.hasClass('next')) {
                                                if ($pages.index($active) < $pages.length - 2) {
                                                    $active.removeClass('active').next().addClass('active');
                                                }
                                            } else {
                                                $this.addClass('active').siblings().removeClass('active');
                                            }

                                            $active = $pagination.find('.active');

                                            $('.prev')[$pages.index($active) == 1 ? 'addClass' : 'removeClass']('disabled');
                                            $('.next')[$pages.index($active) == $pages.length - 2 ? 'addClass' : 'removeClass']('disabled');

                                        });

                                        $('._pagination li:eq(1)').trigger('click');
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script src="assets/lib/noUiSlider.8.5.1/nouislider.min.js"></script>
        <script src="assets/lib/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="assets/lib/scrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script>
            $(document).ready(function() {
                var minPrice = 0;
                var maxPrice = 1000000;
                changePrice(minPrice, maxPrice);
                var slider = document.getElementById('price-slider');
                noUiSlider.create(slider, {
                    start: [minPrice, maxPrice],
                    connect: true,
                    step: 10000,
                    behaviour: 'tap',
                    range: {
                        'min': minPrice,
                        'max': maxPrice
                    },
                    format: {
                        to: function(value) {
                            return parseInt(value);
                        },
                        from: function(value) {
                            return parseInt(value);
                        }
                    },
                    tooltips: false
                });
                slider.noUiSlider.on('change', function(values, handle) {
                    changePrice(values[0], values[1]);
                    Materialize.toast(('مبلغ انتخاب شده بین ' + values[0] + ' تومان تا ' + values[1] + 'تومان می باشد.'), 4000);
                });
                slider.noUiSlider.on('slide', function(values, handle) {
                    changePrice(values[0], values[1]);
                });
                // methods
                $('#chkExist').change(function() {
                    Materialize.toast(($(this).prop('checked') == true ? 'موجود باشد' : 'نمایش همه'), 4000);
                    //alert($(this).prop('checked') == true ? 'بله' : 'خیر');
                });
                $('#sidebar_color_list a').click(function() {
                    var colorid = $(this).attr('data-colorid');
                    $(this).toggleClass('selected');
                    Materialize.toast('کد رنگ انتخاب شده: ' + colorid, 4000);
                    //alert('کد رنگ انتخاب شده: ' + colorid);
                });
                $('#sidebar_size_list a').click(function() {
                    var sizeid = $(this).attr('data-sizeid');
                    $(this).toggleClass('selected');
                    Materialize.toast('کد سایز انتخاب شده: ' + sizeid, 4000);
                    //alert('کد سایز انتخاب شده: ' + sizeid);
                });

                // group scrollbar
                $('#sidebar_brands').mCustomScrollbar({
                    axis: 'y',
                    theme: 'dark',
                    scrollButtons: {
                        enable: true
                    },
                    advanced: {
                        updateOnContentResize: true
                    }
                });
                $('#sidebar_brands input').change(function() {
                    var checked = $(this).prop('checked');
                    var status = checked == true ? 'انتخاب شد' : 'از حالت انتخاب خارج شد';
                    var gid = $(this).attr('data-groupid');
                    var label = $(this).find('+label').html() + ' (کد: ' + gid + ')';
                    Materialize.toast(label + " *** " + status, 4000);
                });
            });

            function changePrice(p1, p2) {
                if (p1 != undefined && p2 != undefined) {
                    $('.price1').html(p1 + ' تومان');
                    $('.price2').html(p2 + ' تومان');
                }
            }

            function change_viewtype(_this) {
                var _vtype = $(_this).prop('checked');
                if (_vtype == true) {
                    $('.product--item').removeClass('view-grid');
                    $('.product--item').addClass('view-list');
                } else {
                    $('.product--item').removeClass('view-list');
                    $('.product--item').addClass('view-grid');
                }
            }
        </script>

        <!-- content placeholder end -->
    </div>

    @endsection