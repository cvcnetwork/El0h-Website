<?php

// BEGIN iThemes Security - Do not modify or remove this line
// iThemes Security Config Details: 2
define( 'DISALLOW_FILE_EDIT', true ); // Disable File Editor - Security > Settings > WordPress Tweaks > File Editor
define( 'FORCE_SSL_ADMIN', true ); // Redirect All HTTP Page Requests to HTTPS - Security > Settings > Secure Socket Layers (SSL) > SSL for Dashboard
// END iThemes Security - Do not modify or remove this line

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'riaan_surveyel0h' );

/** MySQL database username */
define( 'DB_USER', 'riaan_el0huser' );

/** MySQL database password */
define( 'DB_PASSWORD', '9nQP86DffqF6ZdMV0XAj4VEx' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'cd&t`9+i$KCI{9E`z$;K$^4o#NfFs<nnyJo~!LKx&Hda}4lh(dggM`=8;0 V#HHs' );
define( 'SECURE_AUTH_KEY',  '+* By_{Tn`}4{F7K_n[=d<w]Iw7)P_zYc%6SI5-yFY_qY@b_Qs*tYf)kB<^tYW8(' );
define( 'LOGGED_IN_KEY',    'g>%22f1s@R@^%yLlonWoRC:]qPSl8-f28I@9Rh&XVee5I:M6nw4aR[L)]pkn5j.m' );
define( 'NONCE_KEY',        '^D?l8K_w>AIMqdE~q*(M?^SFUZk6iec;e96r$gb&rJ_5TjlfD)_jx&&:;diI-1aW' );
define( 'AUTH_SALT',        '8XQ [mWdSj+f>*koPXG^T%,9h5Pfa2VEw{X]ZJDM-(i~S]VM1o+SOCD2BcOWa?)%' );
define( 'SECURE_AUTH_SALT', '$QHlY$$9+h^io5+ri3!Q6=?lPpJvs>4?@)BMQ;/Q@A1p0eM==orqRx$u8l7<Ntg}' );
define( 'LOGGED_IN_SALT',   'pm}#k/~j+_c@a4e} SR3qZ(%]XKnLBNJ9sfQI6s~Xqf0[s`{@;lc!1~( QjXOlQ?' );
define( 'NONCE_SALT',       'zgcR3nr)c]I:vPWOO}+)E!SJ(dC8:%$#L;PZ+M2{19}%_ieI6M3O [#qGv?=1+y~' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpel0h_';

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
define( 'WP_DEBUG', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
