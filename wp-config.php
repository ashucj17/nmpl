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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'sVSg(y/id.!?=^mjn,CzuE9e##_?$>.V*AJ}g.i}JU5?P{-h-c>R][VJL5q^fPy#' );
define( 'SECURE_AUTH_KEY',   '|([rt!$Az)9q6e7tPepjD&ox3xjE4r85!B-h[CiE/y,<=aA#FgJ:6)^^##NA8d3&' );
define( 'LOGGED_IN_KEY',     '1wRGzcy>*EJ,MntYO&:E=G*+uDFUjeJr@Gqe}-m%<&h `0fvLw^0w+R;@Tth+1?1' );
define( 'NONCE_KEY',         '-2EfRlF*>bXx)a%!AEMmiJbiTHs2|>: _RYA!kG@bq 7@:b4j AN) Yocyc$Xp.e' );
define( 'AUTH_SALT',         '0^UH][#U?T9,h)Hk)W1{u~<xg zSBqPR~{,pR;+rhrFi)`2L%G|k~V~sC^/I7XHn' );
define( 'SECURE_AUTH_SALT',  'V;^?<W/[oKh23hZphu7N!RC0?voGS_Cqh%{36#b}]7 ;*X};7(0T*BXn4N9Gm|_q' );
define( 'LOGGED_IN_SALT',    '4;+)3a/6Im^=)9zIJwJPy%`5F~9AU/!`FTaAbY-.4Hmr~y]w78o?BdKSFJ;)?SG,' );
define( 'NONCE_SALT',        ':yVb$UvG[]|R TdtK5gj,%Azsvz2Yq6p1hC]mMOSMl;{$o)dGf$}O|-!OuBO;.oX' );
define( 'WP_CACHE_KEY_SALT', 'jf*f<OE*Quq8bSSmfuf<p uX#`iGb`G](Y<de)-WI@%/9-^2|N*p:wJ4V-W`$E$+' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
