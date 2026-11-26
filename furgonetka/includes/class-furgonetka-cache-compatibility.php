<?php

/**
 * Compatibility with cache and optimization plugins
 *
 * @since      1.9.11
 * @package    Furgonetka
 * @subpackage Furgonetka/includes
 * @author     Furgonetka.pl <woocommerce@furgonetka.pl>
 */
class Furgonetka_Cache_Compatibility
{
    /**
     * Define cache compatibility hooks
     *
     * The map script is served already minified and breaks when minified again,
     * so it is excluded from JS optimization of plugins that also process external scripts.
     *
     * @return void
     */
    public static function define_hooks(): void
    {
        /**
         * LiteSpeed Cache minifies external scripts when "JS Combine External and Inline" is enabled.
         *
         * @see https://wordpress.org/plugins/litespeed-cache
         */
        add_filter( 'litespeed_optimize_js_excludes', array( self::class, 'exclude_map_script' ) );

        /**
         * WP Rocket minifies and combines external scripts. Only this filter is checked for external scripts
         * in both minification and combination (rocket_exclude_js is skipped for them when combining).
         *
         * @see https://wp-rocket.me
         */
        add_filter( 'rocket_minify_excluded_external_js', array( self::class, 'exclude_map_script' ) );
    }

    /**
     * Add the map script to a cache plugin's list of excluded JS files
     *
     * Both LiteSpeed Cache and WP Rocket match list entries as a fragment of the script URL.
     * The entry is the Furgonetka host with the map path (without the scheme),
     * so other scripts with the same path on other hosts are not excluded.
     *
     * @param mixed $excludes - excluded JS URL fragments.
     * @return mixed
     */
    public static function exclude_map_script( $excludes )
    {
        if ( ! is_array( $excludes ) ) {
            return $excludes;
        }

        $host = wp_parse_url( Furgonetka_Admin::get_furgonetka_base_url(), PHP_URL_HOST );

        $excludes[] = $host . Furgonetka_Public::MAP_SCRIPT_PATH;

        return $excludes;
    }
}
