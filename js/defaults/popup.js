$('[data-popup-btn]').click(function (e) {
    e.preventDefault();
    var popup = $(this).data('popup-btn');
    $('[data-popup='+popup+']').fadeIn();
});

$('.exit-btn').click(function (e) {
    e.preventDefault();
    var popup = $(this).closest('.popup');
    popup.fadeOut();
});
$('.exit-action').click(function (e) {
    e.preventDefault();
    var popup = $(this).closest('.popup');
    popup.fadeOut();
});

$('.popup').mousedown(function (e){
    var div = $(".popup-container");
    if (!div.is(e.target) && div.has(e.target).length === 0) {
        $('.popup').fadeOut();
    }
});