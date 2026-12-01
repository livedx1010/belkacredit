<?php

// Disable blog_public, if stage domain
if ( wp_get_environment_type() == 'local' )
    update_option('blog_public', '0');

