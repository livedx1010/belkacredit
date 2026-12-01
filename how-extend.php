<?php
/*
Template Name: Как продлить кредит
*/
?>
<?php get_header(); ?>
<?php
    $front_page = get_option('page_on_front');
?>
<main>
    <section class="getCredit secFirst secLast">
        <div class="container">
            <div class="getCredit__text">
                <h1 class="h2_36"><?php the_field('text_title'); ?></h1>
                <div class="getCredit__steps">
                    <?php if( have_rows('stages_loan_extension') ): while( have_rows('stages_loan_extension') ): the_row();
                        $stages_image = get_sub_field('stages_loan_extension_image');
                        $stages_title = get_sub_field('stages_loan_extension_title');
                        $stages_description = get_sub_field('stages_loan_extension_description');
                        ?>
                        <div class="box">
                            <img src="<?php echo $stages_image['url']; ?>" alt="<?php echo $stages_image['alt'] ?>" />
                            <div class="right">
                                <h3><?php echo $stages_title; ?></h3>
                                <p><?php echo $stages_description; ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="getCredit__terminal">
                    <h2 data-mobile-title="<?php the_field('payment_terminals_title_mobile'); ?>"><?php the_field('payment_terminals_title'); ?></h2>
                    <?php
                    $terminal_image = get_field('payment_terminals_image');
                    if( !empty( $terminal_image ) ): ?>
                        <img src="<?php echo esc_url($terminal_image['url']); ?>" alt="<?php echo esc_attr($terminal_image['alt']); ?>" />
                    <?php endif; ?>
                    <div class="getCredit__terminal-text">
                        <h3><?php the_field('payment_terminals_description'); ?></h3>
                        <ol>
                            <?php
                            if( have_rows('payment_terminals_repeater') ): while ( have_rows('payment_terminals_repeater') ) : the_row();?>
                                <li><?php the_sub_field('payment_terminals_description'); ?></li>
                            <?php
                            endwhile;
                            endif;
                            ?>
                        </ol>
                        <div class="logo-row">
                            <?php
                            $terminals_gallery = get_field('payment_terminals_gallery');
                            if( $terminals_gallery ): ?>
                                <?php foreach( $terminals_gallery as $gallery ): ?>
                                    <img src="<?php echo $gallery['url']; ?>" alt="<?php echo $gallery['alt']; ?>" />
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="getCredit__terms">
                    <h2><?php the_field('prolongation_conditions_title'); ?></h2>
                    <ul>
                        <?php
                        if( have_rows('left_column_repeater') ): while ( have_rows('left_column_repeater') ) : the_row();?>
                            <li><?php the_sub_field('left_column_repeater_paragraph'); ?></li>
                        <?php
                        endwhile;
                        endif;
                        ?>
                    </ul>
                    <ul>
                        <?php
                        if( have_rows('right_column_repeater') ): while ( have_rows('right_column_repeater') ) : the_row();?>
                            <li><?php the_sub_field('right_column_repeater_paragraph'); ?></li>
                        <?php
                        endwhile;
                        endif;
                        ?>
                    </ul>
                </div>
            </div>
            <div class="mainCalculator__calc mainCalculator__calc-mini">
                <div class="mainCalculator__calc-top">
                    <button data-crd-tab="short" class="active"><span class="colorLightBlue">Short</span> до <span id="calc_short_before">0</span><?php the_field('currency', $front_page); ?></button>
                    <button data-crd-tab="long"><span class="colorOrange">Long</span> до <span id="calc_long_before">0</span><?php the_field('currency', $front_page); ?></button>
                </div>
                <div class="mainCalculator__calc-main">
                    <div class="left">
                        <div class="slider-row slider-row-money">
                            <div class="label">
                                <p><span class="min">0</span><?php the_field('currency', $front_page); ?></p>
                                <div class="num-box">
                                    <div class="minus"><div class="circle"></div></div>
                                    <div class="custom-input_money">
                                        <input type="text" class="slider-input" value="0" inputmode="numeric">
                                        <span class="slider-text"><?php the_field('currency', $front_page); ?></span>
                                    </div>
                                    <div class="plus"><div class="circle"></div></div>
                                </div>
                                <p><span class="max">0</span><?php the_field('currency', $front_page); ?></p>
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
                        <?php $take_sum = get_field('take_sum', $front_page);
                        if( $take_sum ): ?>
                            <a class="orangeGradient-btn" href="<?php echo $take_sum['take_sum_link']; ?>"><?php echo $take_sum['take_sum_text']; ?> <span>0</span><?php the_field('currency'); ?></a>
                        <?php endif; ?>
                        <?php $promocode = get_field('promocode', $front_page);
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
                                <p><?php the_field('you_taking', $front_page); ?></p>
                                <p><span id="result_take">0</span><?php the_field('currency', $front_page); ?></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('amount_paid', $front_page); ?></p>
                                <p><span id="result_return">0</span><?php the_field('currency', $front_page); ?></p>
                            </div>
                            <div class="txt-row without_sale">
                                <p></p>
                                <p><span id="result_without_sale">0</span><?php the_field('currency', $front_page); ?></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('amount_term', $front_page); ?></p>
                                <p>до <span id="result_date"></span></p>
                            </div>
                            <div class="txt-row">
                                <p><?php the_field('arr', $front_page); ?></p>
                                <p><span id="result_arr">0</span>%</p>
                            </div>
                            <div class="dates-top">
                                <p><span id="dates_count"></span> (<span id="dates_count_dis"></span><?php the_field('number_payments', $front_page); ?></p>
                                <a href="##" class="loadmore"><?php the_field('button_text_more', $front_page); ?></a>
                            </div>
                            <div class="dates">
                                <div class="scroll"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

