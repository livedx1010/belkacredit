<?php
function theme_filter_query( $query, $error = true ) {
    if ( is_search() ) {
        $query->is_search = false;
        $query->query_vars[ 's' ] = false;
        $query->query[ 's' ] = false;
        if ( true == $error ) {
            $query->is_404 = true;
        }
    }
}

function search_form($a) {
    return null;
}

add_action( 'parse_query', 'theme_filter_query' );
add_filter( 'get_search_form', 'search_form' );

function theme_remove_search_widget() {
    unregister_widget('WP_Widget_Search');
}
add_action( 'widgets_init', 'theme_remove_search_widget' );

