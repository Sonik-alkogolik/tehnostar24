<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'seo_project_db' );

/** Database username */
define( 'DB_USER', 'root_user' );

/** Database password */
define( 'DB_PASSWORD', '139edfus92383&$8)@2' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY', '00d1f94d8a8d48dcb4c6c04003c47b5ec6ccd6af279a42c0a9474f36530b229f' );
define( 'SECURE_AUTH_KEY', 'a9a608cf7dbd440096297ab0a75ff6df43c1752e0f3f49ecb9a1cec7d70c682f' );
define( 'LOGGED_IN_KEY', '04d08be79a3b42da8e0630e24b9762ec13b6838dc6ab45fb8ea511aca4800dba' );
define( 'NONCE_KEY', '133f41e39f6541919f23853d310aa4298dc36fbcd75f4710a4b773be1b86ddb5' );
define( 'AUTH_SALT', '90c359300bad44039d92741ceafb1f189bade884d5534680ae96f5081b2f0d9e' );
define( 'SECURE_AUTH_SALT', '2109d67f8b8c499bad15b69c3150affcaf1ca7909c7e42f59b52f6d1abf84770' );
define( 'LOGGED_IN_SALT', 'bf7484c0e7384e38a9d59e6179905d34f5008344b4514c95ba5b6a8bf4b5dbbc' );
define( 'NONCE_SALT', '23f9a27225fb436caeef823ea9e2795f40806bb3211549178fe44f791f2417e6' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */




define( 'WP_HOME', 'https://sprintlike.ru' );
define( 'WP_SITEURL', 'https://sprintlike.ru' );
define( 'FORCE_SSL_ADMIN', true );
define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

