<?php
/**
 * FERAN & WAJU theme bootstrap.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

define( 'FW_VERSION', '1.0.0' );
define( 'FW_DIR', get_template_directory() );
define( 'FW_URI', get_template_directory_uri() );
define( 'FW_HERO_SLIDES', 5 );
define( 'FW_CERT_BADGES', 6 );
define( 'FW_GOV_SUBJECT', 'Government / agency inquiry' );

require FW_DIR . '/inc/setup.php';
require FW_DIR . '/inc/seo.php';
require FW_DIR . '/inc/template-tags.php';
require FW_DIR . '/inc/icons.php';
require FW_DIR . '/inc/customizer.php';
require FW_DIR . '/inc/post-types.php';
require FW_DIR . '/inc/forms.php';
require FW_DIR . '/inc/mail.php';
require FW_DIR . '/inc/coming-soon.php';
require FW_DIR . '/inc/security.php';
