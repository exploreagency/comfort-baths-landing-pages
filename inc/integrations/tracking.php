<?php
/**
 * Lead tracking: hidden Contact Form 7 fields for campaign attribution
 * and the CDM integration values.
 *
 * See docs/tracking.md. The market and service page fields are not used
 * on this theme.
 *
 * @package comfort-baths-lps
 */

/**
 * Every tracking field, as field name => kind.
 *
 * Kinds:
 * - param:    filled in the browser from a URL parameter of the same name, kept in a cookie.
 * - page_url: filled in the browser with the current address plus stored ad parameters.
 * - fixed:    a value the client sets on the field in CF7; the theme never touches it.
 *
 * Each lead form needs a [hidden <name>] tag for every entry.
 *
 * @return array<string, string> Field name => kind.
 */
function comfort_baths_lps_tracking_fields() {
	return array(
		'utm_campaign'    => 'param',
		'utm_medium'      => 'param',
		'utm_source'      => 'param',
		'adgroup_id'      => 'param',
		'utm_term'        => 'param',
		'match_type'      => 'param',
		'network'         => 'param',
		'utm_adid'        => 'param',
		'utm_device'      => 'param',
		'gbraid'          => 'param',
		'gclid'           => 'param',
		'msclkid'         => 'param',
		'cdm_client_id'   => 'param',
		'url'             => 'page_url',
		'x-cdm-client-id' => 'fixed',
		'x-api-key'       => 'fixed',
	);
}

/**
 * Names of the tracking fields of one kind.
 *
 * @param string $kind One of 'param', 'page_url' or 'fixed'.
 * @return string[] Field names.
 */
function comfort_baths_lps_tracking_fields_of_kind( $kind ) {
	return array_keys(
		array_filter(
			comfort_baths_lps_tracking_fields(),
			function ( $field_kind ) use ( $kind ) {
				return $kind === $field_kind;
			}
		)
	);
}

/**
 * The URL parameters carried in the `url` field: every URL-parameter field
 * except cdm_client_id, which is a CDM value rather than an ad parameter.
 *
 * @return string[] Parameter names.
 */
function comfort_baths_lps_tracking_url_params() {
	return array_values( array_diff( comfort_baths_lps_tracking_fields_of_kind( 'param' ), array( 'cdm_client_id' ) ) );
}

/**
 * Pass the field lists to the front-end script (src/js/tracking.js).
 *
 * @return void
 */
function comfort_baths_lps_tracking_script_config() {
	$config = array(
		'params'    => comfort_baths_lps_tracking_fields_of_kind( 'param' ),
		'urlParams' => comfort_baths_lps_tracking_url_params(),
		'urlFields' => comfort_baths_lps_tracking_fields_of_kind( 'page_url' ),
	);

	wp_add_inline_script( 'comfort-baths-lps-js', 'window.comfortBathsLpsTracking = ' . wp_json_encode( $config ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'comfort_baths_lps_tracking_script_config', 20 );

/**
 * Add every tracking field the default template of a new form lacks. Return
 * false from the comfort_baths_lps_tracking_add_fields_to_new_forms filter
 * to stop it.
 *
 * @param string $template The default template for the property.
 * @param string $prop     The form property: 'form', 'mail', etc.
 * @return string The template, with the tracking tags appended to the form.
 */
function comfort_baths_lps_tracking_add_fields_to_new_form( $template, $prop ) {
	if ( 'form' !== $prop || ! apply_filters( 'comfort_baths_lps_tracking_add_fields_to_new_forms', true ) ) {
		return $template;
	}

	$tags = array();

	foreach ( array_keys( comfort_baths_lps_tracking_fields() ) as $name ) {
		if ( ! preg_match( '/\[hidden\s+' . preg_quote( $name, '/' ) . '[\s\]]/', $template ) ) {
			$tags[] = '[hidden ' . $name . ']';
		}
	}

	if ( empty( $tags ) ) {
		return $template;
	}

	return rtrim( $template ) . "\n\n" . implode( "\n", $tags ) . "\n";
}
add_filter( 'wpcf7_default_template', 'comfort_baths_lps_tracking_add_fields_to_new_form', 10, 2 );
