//MASK INPUT PHONE
var phone = $('[type=tel]').get(0);
if (phone) {
    var maskOptionsPhone = {
        mask: '000 000 00 00'
    };
    var maskPhone = IMask(phone, maskOptionsPhone);
}

//MASK INPUT DATE
var date = $('.input-date').get(0);
if (date) {
    var maskOptionsDate = {
        mask: '00.00.0000'
    };
    var maskDate = IMask(date, maskOptionsDate);
}

//MASK INPUT BANK CARD
var card = $('.input-card').get(0);
if (card) {
    var maskOptionsBank = {
        mask: '0000 0000 0000 0000'
    };
    var mask = IMask(card, maskOptionsBank);
}

//BUTTON TO SWAP PHONE (REGISTRATION STEP 2)
$('[data-popup="phone-swap"] .swapPhone').click(function (e) {
    e.preventDefault();
    var input = $(this).closest('.popup').find('[type=tel]').get(0);
    var mask = IMask(input, maskOptionsPhone);
    var val = mask.unmaskedValue;
    if (val.length == 10) {
        var tel = '+38 ' + mask.value;
        $(input).closest('.input-box').removeClass('invalid');
        $(input).closest('.popup').fadeOut();
        $('.registration__form .phone-txt').text(tel);
    } else {
        $(input).closest('.input-box').addClass('invalid');
    }
});


//TIMER ON page-re__thx.html
if ($('div').hasClass('timer-circle')) {
    var i = 120;

    setInterval(function () {
        i--;
        if (i >= 0) {
            timerDev(i);
        }
        if (i == 0) {
            // $('.timer-box .stack').addClass('new');
        }
    }, 1000);

    function timerDev(i) {
        var i = i;
        var seconds = i % 60;
        var minutes = Math.trunc(i / 60);
        if (seconds < 10) {
            seconds = '0' + seconds;
        }
        $('.timer-circle p').text(minutes + ':' + seconds);
    }
}


//PASSPORT ALERT OFF
$('.registration__success-window .exit-btn').click(function () {
    $(this).closest('.registration__success-window').slideUp();
    $(this).closest('.registration__success-window').addClass('hidden');
});

//PASSPORT SWAP

$('[name=passport]').change(function (e) {
    var val = $('[name=passport]:checked').val();
    $('[data-pass-tab]').removeClass('active');
    $('[data-pass-tab='+val+']').addClass('active');
});