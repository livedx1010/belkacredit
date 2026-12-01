$('.promoForm .blue-btn').click(function (e) {
    e.preventDefault();
    var btn = $(this);
    var data = $(this).data('valid');
    if (data == 10){
        $('.promoSuccess').slideDown();
        $('.promoForm').slideUp();
        $('.promoForm .input').val('');
        $('.promoForm .input-box').removeClass('invalid');
        var subTtl = $('.promoBtn').data('sub-ttl');
        $('.promoBtn').text(subTtl);
        btn.data('valid','12');
    }
    else {
        btn.closest('form').find(".input-box").addClass('invalid');
        btn.data('valid','10');
    }
});