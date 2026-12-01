var scrollTop = $(window).scrollTop();
if (scrollTop > 1){
    $('header').addClass('fix');
}

$(window).scroll(function () {
    scrollTop = $(window).scrollTop();
    if (scrollTop > 1){
        $('header').addClass('fix');
    }
    else {
        $('header').removeClass('fix');
    }
});


$('[data-mob-tabBtn]').click(function(e){
    e.preventDefault();
    var th = $(this);
    if (th.hasClass('active')){
        $('[data-mob-tab]').slideUp();
        $('[data-mob-tabBtn]').removeClass('active');
        $('.mobileBar').removeClass('active');
        $('body').removeClass('noscroll');
    }
    else {
        var tab = th.attr('data-mob-tabBtn');
        console.log(tab);
        $('[data-mob-tab]').slideUp();
        $('[data-mob-tabBtn]').removeClass('active');
        $('[data-mob-tab='+tab+']').slideDown();
        th.addClass('active');
        $('.mobileBar').addClass('active');
        $('body').addClass('noscroll');
    }
});

$('.mobileBar__tab .exit-btn').click(function(e){
    e.preventDefault();
    $('[data-mob-tab]').slideUp();
    $('[data-mob-tabBtn]').removeClass('active');
    $('.mobileBar').removeClass('active');
    $('body').removeClass('noscroll');
});

$('.mobileBar__tab .dropdown').click(function(e){
    e.preventDefault();
    $(this).toggleClass('open');
    $(this).next('.dropdown-container').slideToggle();
});

$('.mobileBar').click(function (e){
    var div = $(".mobileBar__tab");
    var div2 = $(".mobileBar__menu");
    if (!div.is(e.target) && div.has(e.target).length === 0 && !div2.is(e.target) && div2.has(e.target).length === 0) {
        $('[data-mob-tab]').slideUp();
        $('[data-mob-tabBtn]').removeClass('active');
        $('.mobileBar').removeClass('active');
        $('body').removeClass('noscroll');
    }
});