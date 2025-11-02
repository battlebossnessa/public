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
define( 'AUTH_KEY',          'GRfrn<W^(/fBK!`8sw[KzIQDs0Mgp4~-rR~X=E}KcK|8J2!_7,Ty4B}?7ScB:kYu' );
define( 'SECURE_AUTH_KEY',   'W8}PrF= (# l)YRk ~!@k`%<RzbY0g`v`x}nXr,pzXF$Mb?^e5VD|d_(jh>)r~IX' );
define( 'LOGGED_IN_KEY',     '5NK|[eBkf&^ IJ8:takIjQA_(_w~>vNM$#y_B?V/>^Gh2cy*UAP^QavMKWa1MhDb' );
define( 'NONCE_KEY',         'O*snP9St};>4(a4g 04ac)ScTG*v3Tv}#&r5S.zq7Erp)63Dv&s-sf5S]*m]Mmk.' );
define( 'AUTH_SALT',         'sq0IE3delO+U;XBME4arXj8@fXjBhU1m9UE5= K,m*Z}eN#P-pJ=d&:sjlERjYb&' );
define( 'SECURE_AUTH_SALT',  'BL:RsN#o7E&78-sF{~,hN0a |6*b57n9(w, nQ<n<FNv,)Zw<y>,- -vY6ZTS#%7' );
define( 'LOGGED_IN_SALT',    'SxU~{f=gNBFgf_ ?f+rj68S1q[@/olRsL4!IZt&R)N9V&B{<UIA(=7w*s`&TrbNd' );
define( 'NONCE_SALT',        '(9}$bu$oj~)%uwU/y~hJsH<8Xis1]zHCIB})mc[/u 2ab:dSDT>~bdEt4<JPIK8Q' );
define( 'WP_CACHE_KEY_SALT', '(}ZL-B tM`X$rSfLq ~rqTM]OP=]f37C0pF$Sy]Dr3(QG^~_,GeK#trk#n+-*h$t' );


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
