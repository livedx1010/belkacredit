<?php
if ( !is_user_logged_in() && is_admin() && !wp_doing_ajax() ) {
    status_header( 404 );
    nocache_headers();
    include( get_query_template( '404' ) );
    die();
}

