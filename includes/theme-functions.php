<?php


function selfiecredit_scripts() {
    wp_enqueue_style( 'main-style', get_template_directory_uri() .'/assets/styles/main.min.css');
    wp_enqueue_script( 'main-script', get_template_directory_uri() .'/assets/scripts/main.min.js', array('jquery'), '1.0', true);
}
add_action( 'wp_enqueue_scripts', 'selfiecredit_scripts' );

add_theme_support('title-tag');

register_nav_menus( array(
    'main-menu'             => 'Главное меню',
    'mobile_menu'           => 'Мобильное меню',
    'mobile_menu_logged'    => 'Мобильное меню зарегистрированного пользователя',
    'footer_menu'           => 'Футер меню',
) );



