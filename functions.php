<?php
/**
 * TC10 theme bootstrap.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

define( 'TC10_VERSION', '0.1.0' );
define( 'TC10_DIR', get_template_directory() );
define( 'TC10_URI', get_template_directory_uri() );

require TC10_DIR . '/inc/setup.php';
require TC10_DIR . '/inc/fields.php';
require TC10_DIR . '/inc/post-types.php';
require TC10_DIR . '/inc/template-tags.php';
require TC10_DIR . '/inc/forms.php';
require TC10_DIR . '/inc/seo.php';
require TC10_DIR . '/inc/security.php';
require TC10_DIR . '/inc/consent.php';
require TC10_DIR . '/inc/starter-content.php';
require TC10_DIR . '/inc/starter-pages.php';
require TC10_DIR . '/inc/content-updates.php';
