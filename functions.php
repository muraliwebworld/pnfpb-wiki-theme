<?php
/**
 * PNFPB Wiki Theme – functions.php
 *
 * Bootstraps all theme includes.
 *
 * @package pnfpb-wiki
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/docs-cpt.php';
require get_template_directory() . '/inc/demo-content.php';
