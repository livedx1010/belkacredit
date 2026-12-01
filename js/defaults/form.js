$('.input-box .input').focus(function () {
    $(this).closest('.input-box').addClass('focused');
});
$('.input-box .input').blur(function () {
    $(this).closest('.input-box').removeClass('focused');
});

$('.input').keyup(function(e) {
    var input = $(this);
    var val = input.val();
    if (val != ''){input.closest('.input-box').addClass('not-empty');}
    else {input.closest('.input-box').removeClass('not-empty');}
});