<?php
/**
 * Hazel's theme bootstrap.
 *
 * @package Hazels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hazels_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/template-tags.php',
	'/inc/customizer.php',
	'/inc/woocommerce.php',
);

foreach ( $hazels_includes as $hazels_file ) {
	require_once get_template_directory() . $hazels_file;
}
