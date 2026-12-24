<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'p-324926_wp_qg5fy' );

/** Database username */
define( 'DB_USER', 'p-324_wp_ndwre' );

/** Database password */
define( 'DB_PASSWORD', 'U0Ip1V&*8eTHkPGy' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define('AUTH_KEY', '-c[Ft4/:b#u:v5/45E)P8*;~S#7@tBhN5%~tw!@LN3eBN!1&pyVlIX:B14&bI2cf');
define('SECURE_AUTH_KEY', 'q@60Y(3I#chO7~(~Hp]Hk+O@iwXQ4tCtL3JR66AG5&+]~u_0GyX7n~;o~Lh9LXQc');
define('LOGGED_IN_KEY', '_6Xq40394s]%GSg88ur1]2fJWRBo50&28)/6zI!iE1/p1b#iL%90U8xk)T2;7%H[');
define('NONCE_KEY', '&+mO)5023Q&EJ623%3G8Hco@p)uD&dD!:W8qn78;5GM&4i84@siT7s4]25@q7s#c');
define('AUTH_SALT', 'Ax*CBgCtQS9[H:9/a88AFrY4x-[I/qYV7d349Lg2Fbn34~hD#/Lhf7lu|Q5M-4g7');
define('SECURE_AUTH_SALT', 'm%5NB4F0!U39%03H*:Rr04)6*j:A-24L-lQ1T2f8#8!5yUBpWZ]i|+1w+hMHp8lx');
define('LOGGED_IN_SALT', 'u)9(5A54_W]&L4V00*+W7D+PlV25SM#I++9bp4@O_q38@2~Xl;+0q~8x+]w7mTE2');
define('NONCE_SALT', '8;6k857:+)0Y|r13X641:r25c2*kvB]oB7ev@0W5t!#9Iz+&#]EI[:md;N622*##');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'jn6OcvWR_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
