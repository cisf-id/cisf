<?php
/**
 * OPTIONAL portability snippet for wp-config.php when migrating or testing
 * between Hostinger, Clouden, and temporary staging domains.
 *
 * Copy the lines below ABOVE "That's all, stop editing!" ONLY if you want
 * WordPress to dynamically adapt its Site URL / Home URL to the current host.
 * (For final production on https://www.cisf.or.id, you may remove it and set
 * the canonical URL directly in Settings -> General.)
 */

if ( ! empty( $_SERVER['HTTP_HOST'] ) ) {
	$cisf_scheme = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' ) ? 'https://' : 'http://';
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && strtolower( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) === 'https' ) {
		$cisf_scheme = 'https://';
	}
	$cisf_host = preg_replace( '/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] );
	define( 'WP_HOME', $cisf_scheme . $cisf_host );
	define( 'WP_SITEURL', $cisf_scheme . $cisf_host );
}
