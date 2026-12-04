<?php
/**
 * Security headers for public pages, plus keeping the contact form out of caches.
 *
 * These headers deal with what a ZAP baseline scan of the test site found (December 2026).
 * They go on pages WordPress itself serves. Images, CSS and robots.txt are sent by the
 * web server without going through PHP, so those don't get them.
 *
 * The Content-Security-Policy is a cautious one. It stops other sites framing ours and
 * blocks plugins and <base> tricks, but it doesn't limit scripts, styles or iframes,
 * because WordPress blocks, the Google calendar and map embeds and Telegram all rely on them.
 *
 * @package parish-core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'send_headers',
	function () {
		if ( headers_sent() ) {
			return;
		}
		// Don't advertise the PHP version (Hostinger sends "X-Powered-By: PHP/8.3.x").
		header_remove( 'X-Powered-By' );

		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
		header( "Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'" );
		if ( is_ssl() ) {
			// One year. No includeSubDomains, so this can't affect other services on the parish domain.
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
	}
);

/**
 * The contact form carries a nonce that WordPress accepts for 12 to 24 hours. A copy of
 * the page cached for longer than that would make every message fail. So no page holding
 * the form is cached, whether by the LiteSpeed Cache plugin, the Hostinger CDN or the browser.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post || ! has_shortcode( $post->post_content, 'parish_contact_form' ) ) {
			return;
		}
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // Common signal that cache plugins honour.
		}
		do_action( 'litespeed_control_set_nocache', 'parish contact form has a nonce' );
		nocache_headers();
	}
);
