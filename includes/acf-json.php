<?php

add_filter('acf/settings/save_json', 'my_acf_json_save_point');
function my_acf_json_save_point( $path ) {
    // update path
    $path = get_stylesheet_directory().'/acf';
    // return
    return $path;
}

add_filter('acf/settings/load_json', 'my_acf_json_load_point');
function my_acf_json_load_point( $paths ) {
    // remove original path (optional)
    unset($paths[0]);
    // append path
    $paths[] = get_stylesheet_directory().'/acf';
    // return
    return $paths;
}

function wp_acf_set_language() {
    return acf_get_setting('default_language');
}

function get_global_option( $name ) {
    add_filter('acf/settings/current_language', 'wp_acf_set_language', 100);
    $option = get_field($name, 'option');
    remove_filter('acf/settings/current_language', 'wp_acf_set_language', 100);
    return $option;
}

get_global_option('option_name');

