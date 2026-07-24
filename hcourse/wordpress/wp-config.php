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
define( 'DB_NAME', 'hcourse' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'pO_71#av~k/K|(QK&:?OdxkdFp+Bk%SO~o}mu]0UY1/mzkrLUbnQuK@@]oGO#&V8' );
define( 'SECURE_AUTH_KEY',  'T.Thr*a;c:myv>QtaOeuh11&xOla74bS$d^~D_/EIE4NIMaRPVhvnAX Ll~@:4{]' );
define( 'LOGGED_IN_KEY',    '`FeUgRLsgG!#bn%#nG8>f@ncrZ;?A/t3Hm6Q2kI2$$D[B{A3*2A|MD$lk}kO~%z1' );
define( 'NONCE_KEY',        'y7m~Tl7x,SzEIx1^PO)4G7,86@XNI?(nDjs},!8=pGs1NxIf!d.VlAh;dMfMSo@K' );
define( 'AUTH_SALT',        '~#zVu|I6$o-tmDS2)g6dG]Z}|fU|rT$7C`EW zpnOBQGr[W :{*zp[%F8J41#UAP' );
define( 'SECURE_AUTH_SALT', ',U)z%gZy$cfRb,2]D`Qry05_Y{[;4]@rEzzkw)3v+(]n%XCyv?$zI]Hn05<M#3ou' );
define( 'LOGGED_IN_SALT',   '7v;$Gb9KA7g-8I]9!TlR:D|^siDp6{Rwv*2N}>J7HLyhMXb*RX(,=DdU !TO:Q& ' );
define( 'NONCE_SALT',       '[Ez^Evq*Q#,(!qU,Yabz:lW6y=4ilv-#<e0v9;_Z>f 6?8Rnr`sEDqwF=^my*?Hr' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
