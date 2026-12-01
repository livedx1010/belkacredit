<?php

// Disable update Woocommerce Lucky Wheel Premium
add_filter('site_transient_update_plugins', 'filter_plugin_updates');
function filter_plugin_updates($value){
    if(!is_object($value)) return $value;
    unset($value->response['woocommerce-lucky-wheel/woocommerce-lucky-wheel.php']);
    return $value;
}

