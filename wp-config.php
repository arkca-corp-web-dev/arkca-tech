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
define( 'DB_NAME', 'arkcatech' );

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
define( 'AUTH_KEY',         'F?|S~!77Yg>.>0Df~65zVhHv/f)[H`yWml#_3_#Q Znbxx=XQze X!8PHd>m0Xm<' );
define( 'SECURE_AUTH_KEY',  'KF%1@gnK`/Va9i}%bPH3.8+gg-:^oB`_/739J|bo(OhxTZBdBvvf;J{a&9&QK$Q~' );
define( 'LOGGED_IN_KEY',    'X}XS*EV?Qw$?wt9&,lWbfX3h=[y]T,HI&#|n:a|zGmX[vjCWHzcc,/n@.}!&y~A`' );
define( 'NONCE_KEY',        'a#~CV2%Gvp{#(LGA! ,J9tAcdTvA?f?H.Ht%V!AH`R|N^4o|#rirHZv<a{+[578Y' );
define( 'AUTH_SALT',        '0&>7y}?5h]C-JI4?/X|HlI!`t{)><wr!/7G=sPaT+G--OD #+anH(LI8mIUJLm$5' );
define( 'SECURE_AUTH_SALT', 'F3S:[7PZ|?FsaFowq;D8i>^~yQ^GfsZ47N6hvs|nE[,y=v=v.WMHuoikQjbnU?eV' );
define( 'LOGGED_IN_SALT',   'Y*%:+oJ;2|o<m:7 Btu%Q)xSu~}eT}~zbzxrYCD[SAJFBqsOTUEmMQ 8:Vp%o,&y' );
define( 'NONCE_SALT',       'OzMnd ?DZWD3u%.rtq){d7Dh8rXB4<[.~OVXf-8%>oC5F53XL_`Bg0L3/7peI5T{' );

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
$table_prefix = 'wp_arkcatech_';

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
