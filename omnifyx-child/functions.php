<?php

/**
 * Loads parent theme's style first and then child theme's style.css so you can override parent styles
 */
function lunax_child_theme_enqueue_styles() {
	global $wp_styles;

    $parent_style = 'lunax_child_theme_parent_style';
    $parent_base_dir = 'lunax';
	$child_dir_id = basename(get_stylesheet_directory());

	// WP enqueues the child style automatically. We want to dequeue it so we can load parent first and child theme's css later
	// We'll also append the last modified times for versions and for better cache clean up.
	if ( ! empty( $wp_styles->queue ) ) {
		$srch_arr = [
			$parent_base_dir,
			$parent_base_dir . '-style',
			$parent_base_dir . '_style',
			$child_dir_id,
			$child_dir_id . '-style',
			$child_dir_id . '_style',
		];

		foreach ( $wp_styles->queue as $registered_style_id ) {
			if ( in_array( $registered_style_id, $srch_arr ) ) {
				wp_dequeue_style( $registered_style_id );
				wp_deregister_style( $registered_style_id );
			}
		}
	}

    // We use last modified as version as it's a reliable way to tell when the file was modified so
    // the browser can load the new file if necessary and not use the cached version.
    $parent_ver = '1.1';
    $parent_style_css_file = get_template_directory() . '/style.css';

    if (file_exists($parent_style_css_file)) {
    	$parent_ver = filemtime($parent_style_css_file);
    } else {
    	$v = wp_get_theme( $parent_base_dir )->get('Version');

    	if (!empty($v)) {
		    $parent_ver = $v;
	    }
    }

    wp_enqueue_style( $parent_style,
        get_template_directory_uri() . '/style.css',
        array(),
	    $parent_ver
    );

    wp_enqueue_style( $parent_style . '_child_style',
        get_stylesheet_directory_uri() . '/style.css',
        array( $parent_style ),
        filemtime(get_stylesheet_directory() . '/style.css')
    );
}
add_action( 'wp_enqueue_scripts', 'lunax_child_theme_enqueue_styles', 25 );

add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );


function no_wp_comments_api() {
    // Check if the request is a REST API request (optional, the filter above is often enough for spam bots)
    if ( defined( 'REST_API_REQUEST' ) && REST_API_REQUEST ) {
        wp_die( 'Comments are closed and cannot be submitted via the REST API.', '', array( 'status' => 403 ) );
    }
}
add_action('pre_comment_on_post', 'no_wp_comments_api');


function omnifyx_enqueue_tracking() {
    // Register the Visitor Tracking library
    wp_enqueue_script(
        'visitor-tracer',
        'https://app.visitortracking.com/assets/js/tracer.js',
        array(),
        null,
        true  // load in footer
    );

    // Register and enqueue the init script, dependent on the tracer
    wp_enqueue_script(
        'omnifyx-tracking',
        get_stylesheet_directory_uri() . '/js/tracking.js',
        array( 'visitor-tracer' ),
        filemtime( get_stylesheet_directory() . '/js/tracking.js' ),
        true
    );

    // Call init after both scripts load
    wp_add_inline_script( 'omnifyx-tracking', 'init_tracer();' );
}
add_action( 'wp_enqueue_scripts', 'omnifyx_enqueue_tracking', 30 );


function omnifyx_security_headers() {
    // Prevent clickjacking
    header( 'X-Frame-Options: SAMEORIGIN' );
    // Prevent MIME-type sniffing
    header( 'X-Content-Type-Options: nosniff' );
    // Control referrer information sent with requests
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    // Permissions policy — restrict sensitive browser features
    header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
    // HSTS: enforce HTTPS for 1 year, including subdomains
    if ( is_ssl() ) {
        header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
    }
}
add_action( 'send_headers', 'omnifyx_security_headers' );


// Ensure all images below the fold get native lazy loading
function omnifyx_force_lazy_loading( $attr, $attachment, $size ) {
    if ( ! isset( $attr['loading'] ) ) {
        $attr['loading'] = 'lazy';
    }
    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'omnifyx_force_lazy_loading', 10, 3 );


// Preload the primary web font to improve LCP
function omnifyx_preload_assets() {
    // Preload General Sans — the primary display font used across headings
    echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/css/general-sans.css' ) . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
    echo '<noscript><link rel="stylesheet" href="' . esc_url( get_template_directory_uri() . '/assets/css/general-sans.css' ) . '"></noscript>' . "\n";
    // DNS-prefetch for the visitor tracking domain to reduce connection overhead
    echo '<link rel="dns-prefetch" href="//app.visitortracking.com">' . "\n";
}
add_action( 'wp_head', 'omnifyx_preload_assets', 1 );