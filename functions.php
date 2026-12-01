<?php
/**
 * Counselor Credits: brand and content for the shared Credits parent theme.
 * Layout, components and behaviour live in the parent.
 */

defined( 'ABSPATH' ) || exit;

/** This theme's stylesheet, after the parent's. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'counselor-credits-style',
		get_stylesheet_uri(),
		[ 'credits-style' ],
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
}, 20 );

/** Template wording (keys are listed in the parent's inc/content.php). */
add_filter( 'credits_text', function ( $text ) {
	return array_merge( $text, [
		'header_button'     => 'Start free check',
		'footer_disclaimer' => 'CounselorCredits is an independent advisory service. State licensing boards make all licensing decisions. Partner University pays us for marketing and student support services; we are not paid per enrollment.',
		'guides_title'      => 'Counseling licensure guides',
		'guides_intro'      => 'Plain-language guides to hours, coursework and state rules.',
		'post_cta_title'    => 'Find out what you’re missing',
		'post_cta_text'     => 'Free, no transcript needed for the first check.',
		'post_cta_button'   => 'Start my free check',
		'states_title'      => 'Counseling license rules by state',
		'states_intro'      => 'Choose your state to see its rules.',
		'404_states_text'   => 'Find your state and see its licensing rules.',
		'404_guides_text'   => 'Articles on hours, coursework and state rules.',
		'404_check_title'   => 'Free 2-minute check',
		'404_check_text'    => 'See whether a top-up is likely for you.',
		'404_check_cta'     => 'Start the check',
	] );
} );

/** State statuses, shown as the homepage cards. */
add_filter( 'credits_state_statuses', function () {
	return [
		'allowed'             => [ 'label' => 'Top-ups allowed', 'modifier' => '' ],
		'conditions'          => [ 'label' => 'Allowed with conditions', 'modifier' => 'status-card--caution' ],
		'degree-must-qualify' => [ 'label' => 'Degree must already qualify', 'modifier' => 'status-card--stop' ],
	];
} );

/** Names listed on the homepage before their pages exist. VERIFY each with its board. */
add_filter( 'credits_planned_states', function () {
	return [
		'allowed'             => [ 'Illinois', 'Texas', 'Minnesota', 'Tennessee', 'Indiana', 'Maryland', 'Oklahoma', 'Arizona', 'Oregon', 'Kentucky', 'Connecticut' ],
		'conditions'          => [ 'California', 'New York', 'Pennsylvania', 'Massachusetts', 'Michigan', 'Colorado' ],
		'degree-must-qualify' => [ 'Florida', 'North Carolina', 'Ohio', 'Alabama' ],
	];
} );
