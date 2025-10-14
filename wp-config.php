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
define( 'DB_NAME', 'eugene_db' );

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
define( 'AUTH_KEY',         ';I|p|ZAG6R9#NWn5Ft3{<;ZcOkENx;Y|j.A1pDC- $tkkb>g6Dbwfy{+a_{py,U?' );
define( 'SECURE_AUTH_KEY',  '>?o&dT-@A^ia!WRCr[vEJ9ey`(rO8)^?dfi]UUK5PWC}.}4Z3<9+^oqa4u iXe9H' );
define( 'LOGGED_IN_KEY',    'tzBP?WS>U$OFb&GgtVm4@L;Nd4#6P{QeXU`b.z0`,0}q],u42#5jnd0+xIN2Yz>t' );
define( 'NONCE_KEY',        '@PBQl!7#4bKvkc$.#m/G{}n.[)a?S-2?M+RuG!;X> %CbG.R*BFl7-{y<sOUY,~H' );
define( 'AUTH_SALT',        '8N+N9( 034QyC.E]T]$$61?+%gl`b5NMo:()-d]k!)Hv7<sZB@=}$pt$+59!K76n' );
define( 'SECURE_AUTH_SALT', '>)NKoTw%N^~u1%}Udii.J7>UcAvm,LETn7qnT%*J185y vjdS&M&Q|>&c$No_k?`' );
define( 'LOGGED_IN_SALT',   'R=C0*?[DC$3+i#/@-k{v8E=e[e4!XDE##}K)HMwb*Zo8=mR%Ucw/%@8Z9yP~5`yR' );
define( 'NONCE_SALT',       'M8ANi[w[WxA$WlQ-1|y.mRab8/*5x57?$07S8UV]Z9dB|@H<{MdC]D$<@tthhb32' );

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
