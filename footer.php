<?php
    $front_page = get_option('page_on_front');
?>
<footer class="footer-default">
    <div class="container">
        <div class="window long window-contacts">
            <h3><?php the_field('customer_support', $front_page); ?></h3>
            <div class="contact-box">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0)">
                        <path d="M14.5911 11.0085L12.4978 8.91519C11.7502 8.16759 10.4793 8.46666 10.1803 9.43852C9.95597 10.1114 9.20837 10.4852 8.53552 10.3356C7.04031 9.96184 5.02178 8.01807 4.64798 6.4481C4.42369 5.77522 4.87226 5.02762 5.5451 4.80336C6.51699 4.50432 6.81603 3.23339 6.06843 2.48579L3.97513 0.392493C3.37705 -0.130831 2.47992 -0.130831 1.9566 0.392493L0.536148 1.81294C-0.884302 3.30815 0.685669 7.27046 4.19941 10.7842C7.71316 14.2979 11.6755 15.9427 13.1707 14.4475L14.5911 13.027C15.1145 12.4289 15.1145 11.5318 14.5911 11.0085Z" fill="#A8CCE1"/>
                    </g>
                    <defs>
                        <clipPath id="clip0">
                            <rect width="15" height="15" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
                <div class="txt">
                    <?php $phone = get_field('site_telephone', $front_page); ?>
                    <a class="tel" href="tel:<?php echo str_replace(array(')','('), '', $phone); ?>"><?php echo str_replace(array(')','('), ' ', $phone); ?></a>
                    <span><?php the_field('free_ukraine', $front_page); ?></span>
                    <!--                    <a class="tel" href="##">--><?php //the_field('call_back'); ?><!--</a>-->
                </div>
            </div>
            <div class="contact-box contact-box-date">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.8033 2.19671C11.3868 0.780147 9.50332 0 7.5 0C5.49668 0 3.61324 0.780147 2.19668 2.19671C0.780117 3.61327 0 5.49668 0 7.5C0 9.50332 0.780117 11.3868 2.19668 12.8033C3.61324 14.2198 5.49668 15 7.5 15C9.50332 15 11.3868 14.2199 12.8033 12.8033C14.2199 11.3867 15 9.50332 15 7.5C15 5.49668 14.2199 3.61324 12.8033 2.19671ZM7.5 13.5279C4.17618 13.5279 1.47211 10.8238 1.47211 7.5C1.47211 7.49455 1.47229 7.48916 1.47231 7.48377C1.47231 7.48239 1.47211 7.48107 1.47211 7.4797C1.47211 7.47738 1.4724 7.47516 1.47246 7.47287C1.48708 4.1889 4.141 1.51711 7.41809 1.47316C7.42494 1.47284 7.43174 1.47214 7.43868 1.47214C7.44284 1.47214 7.44688 1.47264 7.45102 1.47275C7.46736 1.47264 7.48365 1.47214 7.50003 1.47214C10.8238 1.47214 13.5279 4.17624 13.5279 7.50003C13.5279 10.8238 10.8238 13.5279 7.5 13.5279Z" fill="#A8CCE1"/>
                    <path d="M12.0792 7.86224C11.8341 7.86224 11.6354 7.66354 11.6354 7.41845C11.6354 7.17335 11.8341 6.97466 12.0792 6.97466H12.6141C12.3629 4.51149 10.3652 2.55748 7.88292 2.37402V2.8397C7.88292 3.08479 7.68423 3.28349 7.43913 3.28349C7.19403 3.28349 6.99534 3.08479 6.99534 2.8397V2.38463C4.54976 2.62428 2.60172 4.58488 2.38132 7.03598H2.86038C3.10548 7.03598 3.30417 7.23467 3.30417 7.47976C3.30417 7.72486 3.10548 7.92355 2.86038 7.92355H2.37769C2.58174 10.4141 4.56883 12.4073 7.05669 12.6211V12.0585C7.05669 11.8134 7.25538 11.6147 7.50048 11.6147C7.74558 11.6147 7.94427 11.8134 7.94427 12.0585V12.6211C10.4525 12.4055 12.4517 10.3813 12.6279 7.86224H12.0792ZM9.29696 6.33124L7.81431 7.81392C7.73107 7.89716 7.61822 7.94392 7.50051 7.94392C7.38282 7.94392 7.26991 7.89716 7.18671 7.81392L4.60586 5.23308C4.43254 5.05978 4.43254 4.7788 4.60586 4.60548C4.77915 4.43216 5.06014 4.43216 5.23346 4.60548L7.50054 6.87253L8.66942 5.70364C8.84272 5.53032 9.1237 5.53032 9.29702 5.70364C9.47028 5.87693 9.47028 6.15795 9.29696 6.33124Z" fill="#A8CCE1"/>
                </svg>
                <div class="txt">
                    <p>
                        Пн-Пт: <?php the_field('time_start_first', $front_page); ?> - <?php the_field('time_end_first', $front_page); ?><br>
                        Сб-Вс: <?php the_field('time_start_second', $front_page); ?> - <?php the_field('time_end_second', $front_page); ?>
                    </p>
                </div>
            </div>
            <div class="contact-box">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0)">
                        <path d="M13.6615 13.3929C13.9987 13.3929 14.2908 13.2815 14.5392 13.0617L10.2895 8.81193C10.1875 8.88495 10.0887 8.95594 9.99533 9.02345C9.6773 9.25776 9.41918 9.4406 9.22098 9.57162C9.0228 9.70293 8.75913 9.83678 8.42999 9.97343C8.10063 10.1102 7.79379 10.1784 7.50914 10.1784H7.50081H7.49248C7.20781 10.1784 6.90097 10.1103 6.57164 9.97343C6.2423 9.83678 5.97863 9.70293 5.78064 9.57162C5.58247 9.4406 5.32448 9.25779 5.00629 9.02345C4.91762 8.95845 4.81928 8.88712 4.71296 8.81079L0.462402 13.0617C0.710743 13.2815 1.00309 13.3929 1.34024 13.3929H13.6615Z" fill="#A8CCE1"/>
                        <path d="M0.84527 6.1358C0.527266 5.92379 0.245265 5.68098 -0.000244141 5.40747V11.8734L3.74546 8.12765C2.99611 7.60449 2.0306 6.94131 0.84527 6.1358Z" fill="#A8CCE1"/>
                        <path d="M14.1623 6.1358C13.0221 6.90748 12.0531 7.57181 11.2551 8.12914L14.9993 11.8735V5.40747C14.7592 5.67547 14.4803 5.91812 14.1623 6.1358Z" fill="#A8CCE1"/>
                        <path d="M13.66 1.60718H1.33871C0.908861 1.60718 0.578384 1.75233 0.346873 2.04234C0.115172 2.33248 -0.000488281 2.69534 -0.000488281 3.1305C-0.000488281 3.482 0.152999 3.86285 0.459837 4.27318C0.766676 4.68334 1.09318 5.00551 1.43918 5.23985C1.62886 5.37386 2.20087 5.77152 3.15521 6.43269C3.67038 6.78969 4.11839 7.10086 4.50339 7.36938C4.83155 7.59803 5.11456 7.79604 5.34823 7.96037C5.37505 7.97919 5.41723 8.00936 5.47323 8.04939C5.53355 8.09272 5.60988 8.14771 5.70406 8.21571C5.8854 8.34686 6.03606 8.45288 6.15605 8.53387C6.27588 8.61489 6.42106 8.70539 6.59137 8.80588C6.76156 8.90623 6.92207 8.9817 7.07272 9.03189C7.22341 9.08205 7.3629 9.10721 7.49122 9.10721H7.49955H7.50789C7.63618 9.10721 7.7757 9.08205 7.92641 9.03189C8.07704 8.9817 8.23741 8.9064 8.40773 8.80588C8.57788 8.70539 8.72287 8.6147 8.84308 8.53387C8.96307 8.45288 9.11373 8.34689 9.2951 8.21571C9.38908 8.14771 9.46542 8.09269 9.52574 8.04953C9.58176 8.00933 9.62392 7.97935 9.65091 7.96037C9.83293 7.83371 10.1166 7.63651 10.498 7.37169C11.1919 6.88953 12.2139 6.17986 13.5683 5.23985C13.9756 4.95534 14.316 4.61201 14.5895 4.21035C14.8625 3.80869 14.9993 3.38736 14.9993 2.94651C14.9993 2.57818 14.8666 2.26301 14.6018 2.00051C14.3367 1.73833 14.0227 1.60718 13.66 1.60718Z" fill="#A8CCE1"/>
                    </g>
                    <defs>
                        <clipPath id="clip0">
                            <rect width="15" height="15" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
                <div class="txt">
                    <?php $mail = get_field('site_mail', $front_page); ?>
                    <a href="mailto:<?php echo str_replace(array(')','('), '', $mail); ?>"><?php echo str_replace(array(')','('), ' ', $mail); ?></a>
                </div>
            </div>
        </div>
        <div class="window short window-soc">
            <h3><?php the_field('footer_social_text', $front_page); ?></h3>
            <ul>
                <?php $social_item_1 = get_field('social_item_1', $front_page);
                if( $social_item_1 ): ?>
                    <li><a href="<?php echo $social_item_1['social_item_link']; ?>" target="_blank"><img src="<?php echo $social_item_1['social_item_image']['url']; ?>" alt="<?php echo $social_item_1['social_item_image']['alt']; ?>"></a></li>
                <?php endif; ?>
                <?php $social_item_2 = get_field('social_item_2', $front_page);
                if( $social_item_2 ): ?>
                    <li><a href="<?php echo $social_item_2['social_item_link']; ?>" target="_blank"><img src="<?php echo $social_item_2['social_item_image']['url']; ?>" alt="<?php echo $social_item_1['social_item_image']['alt']; ?>"></a></li>
                <?php endif; ?>
                <?php $social_item_3 = get_field('social_item_3', $front_page);
                if( $social_item_3 ): ?>
                    <li><a href="<?php echo $social_item_3['social_item_link']; ?>" target="_blank"><img src="<?php echo $social_item_3['social_item_image']['url']; ?>" alt="<?php echo $social_item_1['social_item_image']['alt']; ?>"></a></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="window long window-terms">
            <p><?php the_field('license', $front_page); ?></p>
        </div>
        <div class="window short window-menu">
            <?php
            wp_nav_menu(
                array(
                    'menu_id'        => '',
                    'theme_location' => 'footer_menu',
                    'menu_class'     => '',
                    'container'      => '',
                    'items_wrap'     =>'<ul id="%1$s" class="%2$s">%3$s</ul>'
                )
            )
            ?>
        </div>
    </div>
</footer>
<script type="text/javascript">
    let api_url = '<?php echo API_PATH; ?>';
    let money_default = '<?php echo get_field('slider_value_amount', $front_page) ? : ""; ?>';
    let time_default = '<?php echo get_field('slider_value_term', $front_page) ? : ""; ?>';
    let currency = '<?php echo get_field('currency', $front_page); ?>';
</script>
<?php wp_footer(); ?>
</body>
</html>
