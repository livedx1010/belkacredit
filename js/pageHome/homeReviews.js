if ($('section').hasClass('homeReviews')){
    $('.homeReviews__slider').slick({
        infinite: true,
        slidesToShow: 3,
        centerMode: true,
        responsive: [
            {
                breakpoint: 769,
                settings: {
                    slidesToShow: 1,
                    infinite: false,
                }
            },
        ]
    });
    $('.homeReviews__slider').on('beforeChange', function(event, slick, currentSlide, nextSlide){
        $('.homeReviews__slider').find('.load-more').show();
        $('.homeReviews__slider').find('.dots').show();
        $('.homeReviews__slider').find('.last-text').css('display','none');
    });

}
$('.homeReviews .load-more').click(function (e) {
    e.preventDefault();
    console.log(2);
    var slider = $(this).closest('.box');
    slider.find('.load-more').hide();
    slider.find('.dots').hide();
    slider.find('.last-text').css('display','inline');
});