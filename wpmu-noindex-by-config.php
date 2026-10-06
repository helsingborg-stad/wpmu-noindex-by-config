<?php
/**
 * Plugin Name: WPMU Noindex by Config
 * Description: Disables indexing for all sites based on configuration.
 * Version: 0.0.0
 * Author: Helsingborgs stad
 */

if ( defined( 'WPMU_NOINDEX' ) && constant( 'WPMU_NOINDEX' ) === true ) {
    add_filter( 'wp_robots', function ( $robots ) {
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
        return $robots;
    } );
}
