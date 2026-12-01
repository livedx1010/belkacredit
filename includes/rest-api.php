<?php
// Enable the option show in rest
add_filter('acf/rest_api/field_settings/show_in_rest', '__return_true');

/* Register function to run at rest_api_init hook */
add_action('rest_api_init', function () {
    register_rest_route('menus/v2', '/header', array(
        'methods' => 'GET',
        'callback' => 'header_menu',
        'args' => array(
            'id' => array(
                'validate_callback' => function ( $param, $request, $key ) {
                    return is_numeric($param);
                }
            ),
        )
    ));
});

function header_menu( $data ) {
    if ( ($locations = get_nav_menu_locations()) && isset($locations['main_menu']) ) {
        $menu = wp_get_nav_menu_object($locations['main_menu']);
        $menuItems = array();
        if ( !empty($menu) ) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);
            if ( $menu_items ) {
                foreach ( $menu_items as $key => $menu_item ) {
                    if ( $menu_item->menu_item_parent == 0 ) {
                        array_push(
                            $menuItems, array(
                                'title' => $menu_item->title,
                                'url' => $menu_item->url
                            )
                        );
                    }
                }
            }
        }
    } else {
        return new WP_Error(
            'no_menus',
            'Could not find any menus',
            array(
                'status' => 404
            )
        );
    }

    return $menuItems;
}
