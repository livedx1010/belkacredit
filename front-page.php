<?php get_header(); ?>
<main>
    <section class="mainCalculator" style="background-image: url(<?php the_field('bg_image'); ?>);">
        <div class="container">
            <div class="mainCalculator__txt">
                <h1><?php the_field('text_title'); ?></h1>
                <p><?php the_field('description'); ?></p>
            </div>
            <div class="mainCalculator__calc">
                <div class="mainCalculator__calc-top">
                    <button data-crd-tab="short" class="active"><span class="colorLightBlue">Short</span> до <span id="calc_short_before">0</span><?php the_field('currency'); ?></button>
                    <button data-crd-tab="long"><span class="colorOrange">Long</span> до <span id="calc_long_before">0</span><?php the_field('currency'); ?></button>
                </div>
                <div class="mainCalculator__calc-main">
                    <div class="left">
                        <div class="slider-row slider-row-money">
                            <div class="label">
                                <p><span class="min">0</span><?php the_field('currency'); ?></p>
                                <div class="num-box">
                                    <div class="minus"><div class="circle"></div></div>
                                    <div class="custom-input_money">
                                        <input type="text" class="slider-input" value="0" inputmode="numeric">
                                        <span class="slider-text"><?php the_field('currency'); ?></span>
                                    </div>
                                    <div class="plus"><div class="circle"></div></div>
                                </div>
                                <p><span class="max">0</span><?php the_field('currency'); ?></p>
                            </div>
                            <div class="slider-bar" id="slider-money"><div class="fixer"></div></div>
                        </div>
                        <div class="slider-row slider-row-time">
                            <div class="label">
                                <p class="min">0 дней</p>
                                <div class="num-box">
                                    <div class="minus"><div class="circle"></div></div>
                                    <div class="custom-input_time">
                                        <input type="text" class="slider-input" value="0" inputmode="numeric">
                                        <span class="slider-text">дней</span>
                                    </div>
                                    <div class="plus"><div class="circle"></div></div>
                                </div>
                                <p class="max">0 дней</p>
                            </div>
                            <div class="slider-bar" id="slider-time">
                                <div class="fixer"></div>
                            </div>
                        </div>
                        <?php $take_sum = get_field('take_sum');
                            if( $take_sum ): ?>
                                <a class="orangeGradient-btn" href="<?php echo $take_sum['take_sum_link']; ?>"><?php echo $take_sum['take_sum_text']; ?> <span>0</span><?php the_field('currency'); ?></a>
                            <?php endif; ?>
                        <?php $promocode = get_field('promocode');
                            if( $promocode ): ?>
                                <p class="promoSuccess"><?php echo $promocode['promocode_success_text']; ?></p>
                                <a class="promoBtn blueUnderline-btn" data-sub-ttl="Ввести другой"><?php echo $promocode['promocode_text']; ?></a>
                                <form action="" class="promoForm">
                                    <div class="row">
                                        <div class="input-box">
                                            <input type="text" class="input">
                                            <span class="error-text"><?php echo $promocode['promocode_error_text']; ?></span>
                                        </div>
                                        <button type="submit" class="blue-btn"><?php echo $promocode['promocode_button']; ?></button>
                                    </div>
                                </form>
                            <?php endif; ?>
                    </div>
                    <div class="right">
                        <div class="right-container">
                            <div class="txt-row">
                                <p><?php the_field('you_taking'); ?></p>
                                <p><span id="result_take">0</span><?php the_field('currency'); ?></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('amount_paid'); ?></p>
                                <p><span id="result_return">0</span><?php the_field('currency'); ?></p>
                            </div>
                            <div class="txt-row without_sale">
                                <p></p>
                                <p><span id="result_without_sale">0</span><?php the_field('currency'); ?></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('amount_term'); ?></p>
                                <p>до <span id="result_date"></span></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('arr'); ?></p>
                                <p><span id="result_arr">0</span>%</p>
                            </div>
                            <div class="dates-top">
                                <p><span id="dates_count"></span> (<span id="dates_count_dis"></span><?php the_field('number_payments'); ?></p>
                                <a href="##" class="loadmore"><?php the_field('button_text_more'); ?></a>
                            </div>
                            <div class="dates">
                                <div class="scroll"></div>
                            </div>
                            <div class="txt-row">
                                <?php
                                $document_one = get_field('document_one');
                                if( $document_one ): ?>
                                    <a download href="<?php echo $document_one['document_one_file'] ?>"><?php echo $document_one['document_one_name']; ?></a>
                                <?php endif; ?>
                                <?php
                                $document_two = get_field('document_two');
                                if( $document_two ): ?>
                                    <a download href="<?php echo $document_two['document_two_file'] ?>"><?php echo $document_two['document_two_name']; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $image_hand = get_field('image_hand'); ?>
                <img class="hand-deco" src="<?php echo esc_url($image_hand['url']); ?>" alt="<?php echo esc_attr($image_hand['alt']); ?>">
            </div>
        </div>
    </section>
    <section class="homeAbout sp">
        <div class="container">
            <?php $registration_image = get_field('registration_image'); ?>
            <img src="<?php echo esc_url($registration_image['url']); ?>" alt="<?php echo esc_attr($registration_image['alt']); ?>">
            <div class="homeAbout__text">
                <h2 class="h2_36"><?php the_field('registration_title'); ?></h2>
                <p><?php the_field('registration_description'); ?></p>
            </div>
        </div>
    </section>
    <section class="homeAdvantages sp">
        <div class="container">
            <h2 class="h2_36"><?php the_field('advantages_section_title'); ?></h2>
            <div class="homeAdvantages__row">
                <?php $advantages_item_1 = get_field('advantages_item_1');
                if( $advantages_item_1 ): ?>
                <div class="homeAdvantages__item">
                    <div class="img"><img src="<?php echo $advantages_item_1['advantages_item_image']['url']; ?>" alt="<?php echo $advantages_item_1['advantages_item_image']['alt']; ?>"></div>
                    <div class="right">
                        <span class="num"><?php echo $advantages_item_1['advantages_item_text_number']; ?></span>
                        <h3><?php echo $advantages_item_1['advantages_item_title']; ?></h3>
                        <p><?php echo $advantages_item_1['advantages_item_description']; ?></p>
                    </div>
                </div>
                <?php endif; ?>
                <?php $advantages_item_2 = get_field('advantages_item_2');
                if( $advantages_item_2 ): ?>
                <div class="homeAdvantages__item">
                    <div class="img"><img src="<?php echo $advantages_item_2['advantages_item_image_2']['url']; ?>" alt="<?php echo $advantages_item_2['advantages_item_image_2']['alt']; ?>"></div>
                    <div class="right">
                        <span class="num"><?php echo $advantages_item_2['advantages_item_text_number']; ?></span>
                        <h3><?php echo $advantages_item_2['advantages_item_title']; ?></h3>
                        <p><?php echo $advantages_item_2['advantages_item_description']; ?></p>
                    </div>
                </div>
                <?php endif; ?>
                <?php $advantages_item_3 = get_field('advantages_item_3');
                if( $advantages_item_3 ): ?>
                    <div class="homeAdvantages__item">
                        <div class="img"><img src="<?php echo $advantages_item_3['advantages_item_image_3']['url']; ?>" alt="<?php echo $advantages_item_3['advantages_item_image_3']['alt']; ?>"></div>
                        <div class="right">
                            <span class="num"><?php echo $advantages_item_3['advantages_item_text_number']; ?></span>
                            <h3><?php echo $advantages_item_3['advantages_item_title']; ?></h3>
                            <p><?php echo $advantages_item_3['advantages_item_description']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php $advantages_item_4 = get_field('advantages_item_4');
                if( $advantages_item_4 ): ?>
                    <div class="homeAdvantages__item">
                        <div class="img"><img src="<?php echo $advantages_item_4['advantages_item_image_4']['url']; ?>" alt="<?php echo $advantages_item_4['advantages_item_image_4']['alt']; ?>"></div>
                        <div class="right">
                            <span class="num"><?php echo $advantages_item_4['advantages_item_text_number']; ?></span>
                            <h3><?php echo $advantages_item_4['advantages_item_title']; ?></h3>
                            <p><?php echo $advantages_item_4['advantages_item_description']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <a href="##" class="orangeGradient-btn big"><?php the_field('advantages_button'); ?></a>
        </div>
    </section>
    <section class="homeFAQ sp">
        <div class="container">
            <h2 class="h2_36"><?php the_field('faq_section_title'); ?></h2>
            <div class="homeFAQ__text">
            <?php
            if( have_rows('faq_section_repeater') ):
                while ( have_rows('faq_section_repeater') ) : the_row();?>
                        <h3 class="acc-title"><?php the_sub_field('faq_section_repeater_question'); ?></h3>
                        <div class="acc-body txt-content">
                            <p><?php the_sub_field('faq_section_repeater_answer'); ?></p>
                        </div>
                    <?php
                endwhile;
            endif;
            ?>
            </div>
            <div class="homeFAQ__img">
                <?php $faq_section_image = get_field('faq_section_image');
                if( !empty($faq_section_image) ): ?>
                    <img src="<?php echo $faq_section_image['url']; ?>" alt="<?php echo $faq_section_image['alt']; ?>" />
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="homeReviews sp">
        <div class="container">
            <h2 class="h2_36"><?php the_field('reviews_section_title'); ?></h2>
            <div class="homeReviews__slider">
                <?php
                if( have_rows('reviews_section_repeater') ): while ( have_rows('reviews_section_repeater') ) : the_row();?>
                <div class="box">
                    <div class="top">
                        <p class="name"><?php the_sub_field('reviews_section_repeater_name'); ?></p>
                        <p class="date"><?php the_sub_field('reviews_section_repeater_date'); ?></p>
                    </div>
                    <div class="comment">
                        <p><?php the_sub_field('reviews_section_repeater_comment'); ?></p>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>
            <a href="##" class="orangeGradient-btn big"><?php the_field('reviews_button'); ?></a>
        </div>
    </section>
    <section class="homeTerms sp">
        <div class="container">
            <h2 class="h2_36"><?php the_field('terms_section_title'); ?></h2>
            <div class="homeTerms__slider">
                <div class="homeTerms__box short">
                    <div class="top">
                        <div class="img">
                            <?php $terms_short_credit_image = get_field('terms_short_credit_image'); ?>
                            <img src="<?php echo esc_url($terms_short_credit_image['url']); ?>" alt="<?php echo esc_attr($terms_short_credit_image['alt']); ?>">
                        </div>
                        <div class="right">
                            <h3><?php the_field('terms_short_credit'); ?></h3>
                            <p><?php the_field('terms_short_credit_do'); ?></p>
                        </div>
                    </div>
                    <div class="tabs">
                        <div class="tabs__header">
                            <p class="active" data-tab-title="short_1"><?php the_field('terms_short_credit_first'); ?></p>
                            <p data-tab-title="short_2"><?php the_field('terms_short_credit_second'); ?></p>
                        </div>
                        <div class="tabs__body">
                            <div class="tab active" data-tab-body="short_1">
                                <div class="tab__top">
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_first_sum'); ?></p>
                                        <p><?php the_field('terms_short_credit_first_sum_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_first_hour'); ?></p>
                                        <p><?php the_field('terms_short_credit_first_hour_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_first_term'); ?></p>
                                        <p><?php the_field('terms_short_credit_first_term_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_first_vozrast'); ?></p>
                                        <p><?php the_field('terms_short_credit_first_vozrast_answer'); ?></p>
                                    </div>
                                </div>
                                <div class="tab__main">
                                    <p class="label"><?php the_field('terms_short_credit_first_stavka'); ?></p>
                                    <p><?php the_field('terms_short_credit_first_stavka_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_first_sposob'); ?></p>
                                    <p><?php the_field('terms_short_credit_first_sposob_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_first_online'); ?></p>
                                    <p><?php the_field('terms_short_credit_first_online_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_first_possibility'); ?></p>
                                    <p><?php the_field('terms_short_credit_first_possibility_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_first_possibility_benefits'); ?></p>
                                    <p><?php the_field('terms_short_credit_first_possibility_benefits_answer'); ?></p>
                                </div>
                            </div>
                            <div class="tab" data-tab-body="short_2">
                                <div class="tab__top">
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_second_sum'); ?></p>
                                        <p><?php the_field('terms_short_credit_second_sum_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_second_hour'); ?></p>
                                        <p><?php the_field('terms_short_credit_second_terms_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_second_term'); ?></p>
                                        <p><?php the_field('terms_short_credit_second_term_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_short_credit_second_vozrast'); ?></p>
                                        <p><?php the_field('terms_short_credit_second_vozrast_answer'); ?></p>
                                    </div>
                                </div>
                                <div class="tab__main">
                                    <p class="label"><?php the_field('terms_short_credit_second_stavka'); ?></p>
                                    <p><?php the_field('terms_short_credit_second_stavka_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_second_sposob'); ?></p>
                                    <p><?php the_field('terms_short_credit_second_sposob_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_second_online'); ?></p>
                                    <p><?php the_field('terms_short_credit_second_online_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_second_possibility'); ?></p>
                                    <p><?php the_field('terms_short_credit_second_possibility_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_short_credit_second_possibility_benefits'); ?></p>
                                    <p><?php the_field('terms_short_credit_second_possibility_benefits_answer'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="homeTerms__box long">
                    <div class="top">
                        <div class="img">
                            <?php $terms_long_credit_image = get_field('terms_long_credit_image'); ?>
                            <img src="<?php echo esc_url($terms_long_credit_image['url']); ?>" alt="<?php echo esc_attr($terms_long_credit_image['alt']); ?>">
                        </div>
                        <div class="right">
                            <h3><?php the_field('terms_long_credit'); ?></h3>
                            <p><?php the_field('terms_long_credit_do_title'); ?></p>
                        </div>
                    </div>
                    <div class="tabs">
                        <div class="tabs__header">
                            <p class="active" data-tab-title="short_1"><?php the_field('terms_long_credit_first'); ?></p>
                            <p data-tab-title="short_2"><?php the_field('terms_long_credit_second'); ?></p>
                        </div>
                        <div class="tabs__body">
                            <div class="tab active" data-tab-body="short_1">
                                <div class="tab__top">
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_first_sum'); ?></p>
                                        <p><?php the_field('terms_long_credit_first_sum_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_first_sum_hour'); ?></p>
                                        <p><?php the_field('terms_long_credit_first_sum_hour_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_first_srok'); ?></p>
                                        <p><?php the_field('terms_long_credit_first_srok_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_first_vozrast'); ?></p>
                                        <p><?php the_field('terms_long_credit_first_vozrast_answer'); ?></p>
                                    </div>
                                </div>
                                <div class="tab__main">
                                    <p class="label"><?php the_field('terms_long_credit_first_vozrast_stavka'); ?></p>
                                    <p><?php the_field('terms_long_credit_first_vozrast_stavka_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_first_vozrast_sposob'); ?></p>
                                    <p><?php the_field('terms_long_credit_first_vozrast_sposob_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_first_online'); ?></p>
                                    <p><?php the_field('terms_long_credit_first_online_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_first_possibility'); ?></p>
                                    <p><?php the_field('terms_long_credit_first_possibility_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_first_benefits'); ?></p>
                                    <p><?php the_field('terms_long_credit_first_benefits_answer'); ?></p>
                                </div>
                            </div>
                            <div class="tab" data-tab-body="short_2">
                                <div class="tab__top">
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_second_sum'); ?></p>
                                        <p><?php the_field('terms_long_credit_second_sum_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_second_sum_hour'); ?></p>
                                        <p><?php the_field('terms_long_credit_second_sum_hour_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_second_srok'); ?></p>
                                        <p><?php the_field('terms_long_credit_second_srok_answer'); ?></p>
                                    </div>
                                    <div class="box">
                                        <p class="label"><?php the_field('terms_long_credit_second_vozrast'); ?></p>
                                        <p><?php the_field('terms_long_credit_second_vozrast_answer'); ?></p>
                                    </div>
                                </div>
                                <div class="tab__main">
                                    <p class="label"><?php the_field('terms_long_credit_second_vozrast_stavka'); ?></p>
                                    <p><?php the_field('terms_long_credit_second_vozrast_stavka_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_second_vozrast_sposob'); ?></p>
                                    <p><?php the_field('terms_long_credit_second_vozrast_sposob_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_second_online'); ?></p>
                                    <p><?php the_field('terms_long_credit_second_online_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_second_possibility'); ?></p>
                                    <p><?php the_field('terms_long_credit_second_possibility_answer'); ?></p>
                                    <p class="label"><?php the_field('terms_long_credit_second_benefits'); ?></p>
                                    <p><?php the_field('terms_long_credit_second_benefits_answer'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="homeOffers sp">
        <div class="container">
            <h2 class="h2_36"><?php the_field('services_credit_title'); ?></h2>
            <div class="homeOffers__left">
                <div class="scroll-container txt-content txt-content-small">
                    <p><?php the_field('services_credit_description'); ?></p>
                </div>
            </div>
            <div class="homeOffers__right">
                    <?php
                    if( have_rows('services_credit_new_tag') ): while ( have_rows('services_credit_new_tag') ) : the_row(); ?>
                        <a href="<?php the_sub_field('services_credit_new_tag_link'); ?>"><?php the_sub_field('services_credit_new_tag_text'); ?></a>
                    <?php
                    endwhile; endif;
                    ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

