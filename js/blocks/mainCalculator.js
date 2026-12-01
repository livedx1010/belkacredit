let dateCookie = new Date(new Date().getTime() + 2592000000);
let hostname = document.location.hostname.split('.');
let domain = hostname[hostname.length - 2] + '.' + hostname[hostname.length - 1];

var prices = new Object();

if ($('.mainCalculator__calc').length) {
    $.ajax({
        url: api_url + 'products-prices',
        success: function (data) {
            $( ".mainCalculator__calc-top" ).addClass( "load" );
            $( ".mainCalculator__calc-main" ).addClass( "load" );
            prices = data;
            init_calc();
        },
        error: function () {
            console.log('Error api: ', api_url);
        }
    });
}

function init_calc() {
    var short_time = Object.keys(prices.s.dl);
    var short_money = Object.keys(prices.s.dl[short_time[0]].d);
    var short_time_step = short_time[1] - short_time[0];
    var short_money_step = short_money[1] - short_money[0];


    var long_time = Object.keys(prices.l.dl);
    var long_money = Object.keys(prices.l.dl[long_time[0]].d);
    var long_time_step = long_time[1] - long_time[0];
    var long_money_step = long_money[1] - long_money[0];

    //создаем переменную состояния
    var credit_type = 'short';
    //перезаписываем переменную состояния из куки
    if(getCookie('credit_type')) credit_type = getCookie('credit_type');


    var calc_main = $('.mainCalculator__calc-main');
    var calc_top_btn = $('.mainCalculator__calc-top button');
    var dates = $('.dates');
    var dates_top = $('.dates-top');


    var short_long_min = short_money.indexOf(long_money[0]);
    var short_long_max = long_money.indexOf(short_money[short_money.length - 1]) + 1;

    //перезаписываем значение суммы из куки. Где меняем дефолтное значение суммы
    if(getCookie('loan_sum')) money_default = getCookie('loan_sum');
    var max_money = 2 * short_money.length * (long_money.length - short_long_max) - short_money.length;
    if (+money_default <= +short_money[short_money.length - 1]) {
        var value_money = short_money.indexOf(money_default) * (long_money.length - short_long_max);
    } else {
        var value_money = (long_money.indexOf(money_default) + long_money.length - 2 * short_long_max) * short_money.length;
    }

    var slider_money = $("#slider-money");
    var money_slider_input = slider_money.closest('.slider-row').find('.slider-input');
    var money_slider_min = slider_money.closest('.slider-row').find('.min');
    var money_slider_max = slider_money.closest('.slider-row').find('.max');

    //перезаписываем значение срока из куки. Где меняем дефолтное значение срока
    if(getCookie('loan_term')) time_default = getCookie('loan_term');
    var max_time = 2 * short_time.length * long_time.length - short_time.length;
    if(credit_type == 'short') {
        var value_time = short_time.indexOf(time_default) * long_time.length;
    } else {
        var value_time = (long_time.indexOf(time_default) + long_time.length) * short_time.length;
    }

    var slider_time = $("#slider-time");
    var time_slider_input = slider_time.closest('.slider-row').find('.slider-input');
    var time_slider_text = slider_time.closest('.slider-row').find('.slider-text');
    var time_slider_min = slider_time.closest('.slider-row').find('.min');
    var time_slider_max = slider_time.closest('.slider-row').find('.max');

    slider_money.slider({
        range: "min",
        min: 0,
        max: max_money,
        step: 1,
        value: value_money,
        slide: function (event, ui) {
            changeSliderMoney(ui.value);
            update_results();
        },
        change: function (event, ui) {
            changeSliderMoney(ui.value);
            update_results();
            ajax_schedule();
        },
    });

    function changeSliderMoney(curVal) {
        var round = Math.round(curVal / (long_money.length - short_long_max));

        if (round < short_long_min) {
            curVal = short_money[round];

            money_slider_input.val(new Intl.NumberFormat('ru').format(curVal));

            if (credit_type == 'long') {
                money_slider_min.text(new Intl.NumberFormat('ru').format(short_money[0]));
                money_slider_max.text(new Intl.NumberFormat('ru').format(short_money[short_money.length - 1]));

                time_from_long_to_short();
            }
        } else if (round >= short_long_min && round <= short_money.length - 1) {
            curVal = short_money[round];

            if (credit_type == 'long') {
                curVal = Math.round(curVal / long_money_step) * long_money_step;
            }

            money_slider_input.val(new Intl.NumberFormat('ru').format(curVal));
        } else {
            curVal = long_money[Math.round(curVal / short_money.length - long_money.length + 2 * short_long_max)];

            money_slider_input.val(new Intl.NumberFormat('ru').format(curVal));

            if (credit_type == 'short') {
                money_slider_min.text(new Intl.NumberFormat('ru').format(long_money[0]));
                money_slider_max.text(new Intl.NumberFormat('ru').format(long_money[long_money.length - 1]));

                time_from_short_to_long();
            }
        }
    }

    slider_time.slider({
        range: "min",
        min: 0,
        max: max_time,
        step: 1,
        value: value_time,
        slide: function (event, ui) {
            changeSliderTime(ui.value);
            update_results();
        },
        change: function (event, ui) {
            changeSliderTime(ui.value);
            update_results();
            ajax_schedule();
        },
    });

    function changeSliderTime(curVal) {
        var round = Math.round(curVal / long_time.length);

        if (round <= short_time.length - 1) {
            curVal = short_time[round];

            time_slider_input.val(curVal);
            time_slider_text.text(string_ending(curVal, 'day'));

            if (credit_type == 'long') {
                time_slider_min.text(short_time[0] + string_ending(short_time[0], 'day'));
                time_slider_max.text(short_time[short_time.length - 1] + string_ending(short_time[short_time.length - 1], 'day'));

                money_from_long_to_short();
            }
        } else {
            curVal = long_time[Math.round(curVal / short_time.length - long_time.length)];

            time_slider_input.val(curVal);
            time_slider_text.text(string_ending(curVal, 'week'));

            if (credit_type == 'short') {
                time_slider_min.text(long_time[0] + string_ending(long_time[0], 'week'));
                time_slider_max.text(long_time[long_time.length - 1] + string_ending(long_time[long_time.length - 1], 'week'));

                money_from_short_to_long();
            }
        }
    }

    //inputs
    $('.slider-row .slider-input').on('input', function () {
        $(this).val($(this).val().replace(/[^0-9^\s]/, ''));
    });

    money_slider_input.change(function () {
        var value = $(this).val().replace(/\s/g, '');

        if (+value <= +short_money[short_money.length - 1]) {
            if (credit_type == 'short') {
                value = Math.round(value / short_money_step) * short_money_step;
            } else {
                value = Math.round(value / long_money_step) * long_money_step;
            }

            if (value < +short_money[0])
                value = short_time[0];

            var slider_value = short_money.indexOf(value.toString()) * (long_money.length - short_long_max);
            slider_money.slider('option', 'value', slider_value);
        } else {
            value = Math.round(value / long_money_step) * long_money_step;

            if (value > +long_money[long_money.length - 1])
                value = long_money[long_money.length - 1];

            var slider_value = (long_money.indexOf(value.toString()) + long_money.length - 2 * short_long_max) * short_money.length;
            slider_money.slider('option', 'value', slider_value);
        }
    });

    time_slider_input.change(function () {
        var value = $(this).val().replace(/\s/g, '');

        if (credit_type == 'short') {
            value = Math.round(value / short_time_step) * short_time_step;

            if (value < +short_time[0])
                value = short_time[0];
            if (value > +short_time[short_time.length - 1])
                value = short_time[short_time.length - 1];

            var slider_value = short_time.indexOf(value.toString()) * long_time.length;
            slider_time.slider('option', 'value', slider_value);
        } else {
            value = Math.round(value / long_time_step) * long_time_step;

            if (value < +long_time[0])
                value = long_time[0];
            if (value > +long_time[long_time.length - 1])
                value = long_time[long_time.length - 1];

            var slider_value = (long_time.indexOf(value.toString()) + long_time.length) * short_time.length;
            slider_time.slider('option', 'value', slider_value);
        }
    });

    //tabs btns
    $('[data-crd-tab]').click(function () {
        var crd = $(this).data('crd-tab');
        if (crd == 'short') {
            time_from_long_to_short();
            money_from_long_to_short();
        } else {
            time_from_short_to_long();
            money_from_short_to_long();
        }
    });

    function money_from_short_to_long() {
        calc_main.addClass('orange-ui-slider');
        calc_top_btn.removeClass('active');
        calc_top_btn.eq(1).addClass('active');
        credit_type = 'long';
        dates_top.addClass('show');

        money_slider_min.text(new Intl.NumberFormat('ru').format(long_money[0]));
        money_slider_max.text(new Intl.NumberFormat('ru').format(long_money[long_money.length - 1]));

        var money = slider_money.slider('option', 'value');
        var money_round = Math.round(money / (long_money.length - short_long_max));
        if (money_round < short_long_min) {
            var money_val = (long_money.length - short_long_max) * short_long_min;
            slider_money.slider('option', 'value', money_val);
        } else if (money_round >= short_long_min || money_round <= short_money.length - 1) {
            var money_val = Math.round(short_money[money_round] / long_money_step) * long_money_step;
            money_val = short_money.indexOf(money_val.toString()) * (long_money.length - short_long_max);
            slider_money.slider('option', 'value', money_val);
        }
    }

    function money_from_long_to_short() {
        calc_main.removeClass('orange-ui-slider');
        calc_top_btn.removeClass('active');
        calc_top_btn.eq(0).addClass('active');
        credit_type = 'short';
        dates_top.removeClass('show');
        dates_top.find('.open').removeClass('open');
        dates.slideUp();

        money_slider_min.text(new Intl.NumberFormat('ru').format(short_money[0]));
        money_slider_max.text(new Intl.NumberFormat('ru').format(short_money[short_money.length - 1]));

        var money = slider_money.slider('option', 'value');
        var money_round = Math.round(money / (long_money.length - short_long_max));
        if (money_round > short_money.length - 1) {
            var money_val = (long_money.length - short_long_max) * (short_money.length - 1);
            slider_money.slider('option', 'value', money_val);
        } else {
            var money_val = Math.round(short_money[money_round] / long_money_step) * long_money_step;
            money_val = short_money.indexOf(money_val.toString()) * (long_money.length - short_long_max);
            slider_money.slider('option', 'value', money_val);
        }
    }

    function time_from_short_to_long() {
        calc_main.addClass('orange-ui-slider');
        calc_top_btn.removeClass('active');
        calc_top_btn.eq(1).addClass('active');
        credit_type = 'long';
        dates_top.addClass('show');

        time_slider_min.text(long_time[0] + string_ending(long_time[0], 'week'));
        time_slider_max.text(long_time[long_time.length - 1] + string_ending(long_time[long_time.length - 1], 'week'));

        slider_time.slider('option', 'value', short_time.length * long_time.length);
    }

    function time_from_long_to_short() {
        calc_main.removeClass('orange-ui-slider');
        calc_top_btn.removeClass('active');
        calc_top_btn.eq(0).addClass('active');
        credit_type = 'short';
        dates_top.removeClass('show');
        dates_top.find('.open').removeClass('open');
        dates.slideUp();

        time_slider_min.text(short_time[0] + string_ending(short_time[0], 'day'));
        time_slider_max.text(short_time[short_time.length - 1] + string_ending(short_time[short_time.length - 1], 'day'));

        slider_time.slider('option', 'value', (short_time.length - 1) * long_time.length);
    }

    //plus & minus
    $('.slider-row-money .minus').click(function () {
        var value = money_slider_input.val().replace(/\s/g, '');

        if (credit_type == 'short') {
            var index = short_money.indexOf(value) - 1;

            if (index >= 0) {
                var slider_value = index * (long_money.length - short_long_max);
                slider_money.slider('option', 'value', slider_value);
            }
        } else {
            var index = long_money.indexOf(value) - 1;
            var slider_value = 0;

            if (index < 0) {
                slider_value = (short_long_min - 1) * (long_money.length - short_long_max);
            } else if (index < short_long_max) {
                slider_value = short_money.indexOf(long_money[index]) * (long_money.length - short_long_max);
            } else {
                slider_value = (index + long_money.length - 2 * short_long_max) * short_money.length;
            }

            slider_money.slider('option', 'value', slider_value);
        }
    });

    $('.slider-row-money .plus').click(function () {
        var value = money_slider_input.val().replace(/\s/g, '');

        if (credit_type == 'short') {
            var index = short_money.indexOf(value) + 1;
            var slider_value = 0;

            if (index < short_money.length) {
                slider_value = index * (long_money.length - short_long_max);
            } else {
                slider_value = (short_long_max + long_money.length - 2 * short_long_max) * short_money.length;
            }

            slider_money.slider('option', 'value', slider_value);
        } else {
            var index = long_money.indexOf(value) + 1;

            if (index < short_long_max) {
                var slider_value = short_money.indexOf(long_money[index]) * (long_money.length - short_long_max);
                slider_money.slider('option', 'value', slider_value);
            } else if (index < long_money.length) {
                var slider_value = (index + long_money.length - 2 * short_long_max) * short_money.length;
                slider_money.slider('option', 'value', slider_value);
            }
        }
    });

    $('.slider-row-time .minus').click(function () {
        var value = time_slider_input.val().replace(/\s/g, '');

        if (credit_type == 'short') {
            var index = short_time.indexOf(value) - 1;

            if (index >= 0) {
                var slider_value = index * long_time.length;
                slider_time.slider('option', 'value', slider_value);
            }
        } else {
            var index = long_time.indexOf(value) - 1;

            if (index < 0) {
                var slider_value = (short_time.length - 1) * long_time.length;
                slider_time.slider('option', 'value', slider_value);
            } else {
                var slider_value = (index + long_time.length) * short_time.length;
                slider_time.slider('option', 'value', slider_value);
            }
        }
    });

    $('.slider-row-time .plus').click(function () {
        var value = time_slider_input.val().replace(/\s/g, '');

        if (credit_type == 'short') {
            var index = short_time.indexOf(value) + 1;

            if (index < short_time.length) {
                var slider_value = index * long_time.length;
                slider_time.slider('option', 'value', slider_value);
            } else {
                var slider_value = long_time.length * short_time.length;
                slider_time.slider('option', 'value', slider_value);
            }
        } else {
            var index = long_time.indexOf(value) + 1;

            if (index < long_time.length) {
                var slider_value = (index + long_time.length) * short_time.length;
                slider_time.slider('option', 'value', slider_value);
            }
        }
    });

    var button = calc_main.find('.orangeGradient-btn span');
    var result_take = $('#result_take');
    var result_return = $('#result_return');
    var result_date = $('#result_date');
    var result_arr = $('#result_arr');
    var result_without_sale = $('#result_without_sale');
    var result_without_sale_row = calc_main.find('.without_sale');

    function update_results() {
        var money = money_slider_input.val().replace(/\s/g, '');
        var time = time_slider_input.val().replace(/\s/g, '');

        button.text(new Intl.NumberFormat('ru').format(money));
        result_take.text(new Intl.NumberFormat('ru', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(money));

        var date = '';

        var prod_id;

        if (credit_type == 'short') {

            prod_id = prices.s.pid;

            if (+money < +short_money[0] || +money > +short_money[short_money.length - 1] || +time < +short_time[0] || +time > +short_time[short_time.length - 1] || money % short_money_step != 0)
                return;

            date = prices.s.dl[time].mpd;

            if (prices.s.dl[time].d[money].d == undefined) {
                result_return.text(new Intl.NumberFormat('ru', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(prices.s.dl[time].d[money].s));
                result_without_sale_row.hide();
            } else {
                result_without_sale.text(new Intl.NumberFormat('ru', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(prices.s.dl[time].d[money].s));
                result_without_sale_row.show();
                result_return.text(new Intl.NumberFormat('ru', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(prices.s.dl[time].d[money].d));
            }

            result_arr.text(prices.s.dl[time].d[money].a);
        } else {

            prod_id = prices.l.pid;

            if (+money < +long_money[0] || +money > +long_money[long_money.length - 1] || +time < +long_time[0] || +time > +long_time[long_time.length - 1] || money % long_money_step != 0)
                return;

            date = prices.l.dl[time].mpd;

            result_return.text(new Intl.NumberFormat('ru', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(prices.l.dl[time].d[money].a));
            result_arr.text(prices.l.dl[time].d[money].ar);
            result_without_sale_row.hide();
        }

        date = date.split('-');

        result_date.text(date[2] + '.' + date[1] + '.' + date[0]);

        //выводим куки
        document.cookie = "credit_type=" + credit_type + "; path=/; domain=" + domain + "; expires=" + dateCookie.toUTCString();
        document.cookie = "loan_sum=" + money + "; path=/; domain=" + domain + "; expires=" + dateCookie.toUTCString();
        document.cookie = "loan_term=" + time + "; path=/; domain=" + domain + "; expires=" + dateCookie.toUTCString();
        document.cookie = "loan_productid=" + prod_id + "; path=/; domain=" + domain + "; expires=" + dateCookie.toUTCString();
    }

    //payments list
    $('.dates-top .loadmore').click(function (e) {
        e.preventDefault();
        $(this).toggleClass('open');
        dates.slideToggle();
    });

    function ajax_schedule() {
        if (credit_type == 'long') {
            var money = money_slider_input.val().replace(/\s/g, '');
            var time = time_slider_input.val().replace(/\s/g, '');

            $.ajax({
                url: api_url + 'product/' + prices.l.pid + '/loan-schedule/' + time + '/' + money,
                beforeSend: function () {
                    dates_top.addClass('ajax');
                    dates.addClass('ajax');
                },
                success: function (data) {
                    $('#dates_count').text(data.length + string_ending(data.length, 'payment'));
                    var out = '';
                    data_count_dis = data.length ? data.filter(d => d.dis).length : 0;

                    for (var i = 0; i < data.length; i++) {
                        var cl = '';

                        if (i < data_count_dis)
                            cl = ' class="colorGreen"';


                        var date = data[i].d.split('-');

                        date = date[2] + '.' + date[1] + '.' + date[0];

                        out += '<div class="txt-row"><p>' + date + '</p><p' + cl + '>' + new Intl.NumberFormat('ru', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }).format(data[i].p) + currency + '</p></div>';
                    }

                    $("#dates_count_dis").text( data_count_dis );

                    dates.find('.scroll').html(out);
                    dates_top.removeClass('ajax');
                    dates.removeClass('ajax');
                },
                error: function (data) {
                    console.log('Ajax error', data);
                }
            });
        }
    }

    function string_ending(number, type) {
        var text = {
            day: [' день', ' дня', ' дней'],
            week: [' неделя', ' недели', ' недель'],
            payment: [' платеж', ' платежа', ' платежей']
        };
        number = number % 100;
        if (number == 1 || (number > 20 && number % 10 == 1)) {
            return text[type][0];
        } else if ((number < 10 || number > 20) && (number % 10 == 2 || number % 10 == 3 || number % 10 == 4)) {
            return text[type][1];
        } else {
            return text[type][2];
        }
    }

    // Promocode
    var promoform = calc_main.find('.promoForm');
    var promoSuccess = calc_main.find('.promoSuccess');
    var inputBox = promoform.find('.input-box');

    $('.promoBtn').click(function (e) {
        promoform.slideToggle();
    });

    promoform.submit(function (e) {
        e.preventDefault();
        var input = promoform.find('input');
        promoSuccess.removeClass('active');

        if (input.val() != '') {
            inputBox.removeClass('invalid');
            $.ajax({
                url: api_url + 'discount/' + input.val(),
                success: function (data) {
                    prices = data;
                    promoSuccess.find('span').text(prices.s.dp);
                    promoSuccess.addClass('active');
                    promoform.slideUp();
                    update_results();
                },
                error: function () {
                    inputBox.addClass('invalid');
                }
            });
        } else {
            inputBox.addClass('invalid');
        }
    });

    $('#calc_short_before').text(new Intl.NumberFormat('ru').format(short_money[short_money.length - 1]));
    $('#calc_long_before').text(new Intl.NumberFormat('ru').format(long_money[long_money.length - 1]));
    if(credit_type == 'long') {
        //добавляем стили при состоянии "long"
        calc_main.addClass('orange-ui-slider');
        calc_top_btn.removeClass('active');
        calc_top_btn.eq(1).addClass('active');
        dates_top.addClass('show');

        //добавляем минимальное и максимальное значение срока при состоянии "long"
        time_slider_min.text(long_time[0] + string_ending(long_time[0], 'week'));
        time_slider_max.text(long_time[long_time.length - 1] + string_ending(long_time[long_time.length - 1], 'week'));

        //добавляем минимальное и максимальное значение суммы при состоянии "long"
        money_slider_min.text(new Intl.NumberFormat('ru').format(long_money[0]));
        money_slider_max.text(new Intl.NumberFormat('ru').format(long_money[long_money.length - 1]));
    } else {
        //добавляем минимальное и максимальное значение суммы при состоянии "short"
        money_slider_min.text(new Intl.NumberFormat('ru').format(short_money[0]));
        money_slider_max.text(new Intl.NumberFormat('ru').format(short_money[short_money.length - 1]));

        //добавляем минимальное и максимальное значение срока при состоянии "short"
        time_slider_min.text(short_time[0] + string_ending(short_time[0], 'day'));
        time_slider_max.text(short_time[short_time.length - 1] + string_ending(short_time[short_time.length - 1], 'day'));
    }
    changeSliderMoney(value_money);
    changeSliderTime(value_time);
    update_results();
    ajax_schedule();
}

// Get cookie function
function getCookie(name) {
    let matches = document.cookie.match(new RegExp("(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"));
    return matches ? decodeURIComponent(matches[1]) : false;
}