if ($('section').hasClass('homeTerms')){
    $('.homeTerms__slider').slick({
        infinite: 0,
        slidesToShow: 2,
        arrows: 0,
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
}