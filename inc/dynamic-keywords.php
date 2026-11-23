<?php
/**
 * Dynamic keywords that editors can type into content.
 *
 * - @year: replaced with the current year (site timezone), e.g. "© @year Comfort Baths".
 *
 * Replacement runs on output only. The stored content keeps the keyword, so
 * editors still see "@year" in the admin and it stays current every year.
 *
 * @package comfort-baths-lps
 */

/**
 * Replace dynamic keywords in a string, or in every string of an array.
 *
 * Objects (e.g. WP_Post from relationship fields) are returned untouched.
 *
 * @param mixed $value Value to process.
 * @return mixed
 */
function comfort_baths_lps_replace_keywords( $value ) {
	if ( is_string( $value ) ) {
		if ( false === strpos( $value, '@year' ) ) {
			return $value;
		}

		// \b stops "@yearly" or "@years" from matching.
		return preg_replace( '/@year\b/', wp_date( 'Y' ), $value );
	}

	if ( is_array( $value ) ) {
		return array_map( 'comfort_baths_lps_replace_keywords', $value );
	}

	return $value;
}

/**
 * Only replace on the front end, so admin screens show the raw keyword.
 * AJAX requests (e.g. CF7 submissions) still get replaced output.
 *
 * @param mixed $value Value to process.
 * @return mixed
 */
function comfort_baths_lps_replace_keywords_frontend( $value ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}

	return comfort_baths_lps_replace_keywords( $value );
}

// ACF fields: covers get_field(), get_sub_field(), the_field() and the_sub_field()
// for every field type, including the options page and nested flexible content.
add_filter( 'acf/format_value', 'comfort_baths_lps_replace_keywords_frontend', 20 );

// Core WordPress content.
foreach ( array(
	'the_content',
	'the_title',
	'the_excerpt',
	'single_post_title',
	'document_title_parts',
	'widget_text',
	'widget_block_content',
	'nav_menu_item_title',
	'bloginfo',
) as $comfort_baths_lps_hook ) {
	add_filter( $comfort_baths_lps_hook, 'comfort_baths_lps_replace_keywords_frontend', 20 );
}
unset( $comfort_baths_lps_hook );

// Contact Form 7 form markup and response messages.
add_filter( 'wpcf7_form_elements', 'comfort_baths_lps_replace_keywords_frontend', 20 );
add_filter( 'wpcf7_display_message', 'comfort_baths_lps_replace_keywords_frontend', 20 );

// Yoast SEO title, description and social tags, if the plugin is active.
add_filter( 'wpseo_title', 'comfort_baths_lps_replace_keywords_frontend', 20 );
add_filter( 'wpseo_metadesc', 'comfort_baths_lps_replace_keywords_frontend', 20 );
add_filter( 'wpseo_opengraph_title', 'comfort_baths_lps_replace_keywords_frontend', 20 );
add_filter( 'wpseo_opengraph_desc', 'comfort_baths_lps_replace_keywords_frontend', 20 );
