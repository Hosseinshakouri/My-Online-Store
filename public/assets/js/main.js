wow = new WOW(
       {
           boxClass: 'wow', // default
           animateClass: 'animated', // default
           offset: 0, // default
           mobile: true, // default
           live: true // default
       }
   );
wow.init();
function close_sidebar() {
    $('.sidebar').removeClass('isOpen');
    $('#btnSidebar').removeClass('close');
}

function toggleTopHeader() {
    if ($('#topheader').css('display') == 'none') {
        $('#topheader').show(function () {
            $(this).slideDown();
            $('.open_help i').removeClass('fa-angle-down').addClass('fa-angle-up');
        });
    } else {
        $('#topheader').slideUp(function () {
            $('#topheader').hide();
            $('.open_help i').removeClass('fa-angle-up').addClass('fa-angle-down');
        });
    }

}

$(document).ready(function () {

    $('.closebox').click(function () {
        close_sidebar();
        $('#overlay_close').click();
        $('#cd-cart').removeClass('speed-in');
        $('#overlay_close,#cd-shadow-layer').fadeOut();
    });

    $('#topheader').hide(function () {
        $(this).slideUp();
    });

    $('#btnSidebar').on('click', function () {
        $('.sidebar').toggleClass('isOpen');
        if ($('.sidebar').hasClass('isOpen')) {
            $('#overlay_close').fadeIn();
            $('#btnSidebar').addClass('close');
            $('body').css('overflow', 'hidden');
        } else {
            $('#btnSidebar').removeClass('close');
        }
    });
    $('.login_trigger').click(function (e) {
        e.preventDefault();
        $('.signup-wrap').removeClass('active');
        $('.login-wrap').addClass('active');
        $('#overlay_close').fadeIn();
    });
    $('.signup_trigger').click(function (e) {
        e.preventDefault();
        $('.login-wrap').removeClass('active');
        $('.signup-wrap').addClass('active');
        $('#overlay_close').fadeIn();
    });
    $('#overlay_close').click(function () {
        $('.bx_form').removeClass('active');
        close_sidebar();
        $('body').css('overflow', 'auto');
        $(this).fadeOut();
    });
});


