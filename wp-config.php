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
define( 'AUTH_KEY',          'r#N@[=tXvzP#2PLwvQOnsh.P@nsvv!A+{JyX{}V4E9d07:(4w/0Pi71/qhs>Rq)X' );
define( 'SECURE_AUTH_KEY',   'I>5M@XsPF_Ehy-s@C_>qq5=3P`.gZZo6WQ3[C}x)QR)^lD*F[n*<,7ozmOAi$@$4' );
define( 'LOGGED_IN_KEY',     'I?~:jKqjcS}wgIb{M&+`:30l@25B>?Hu1*io4Uw~bZ^6D.zlai#c4%O&5=I:2lhh' );
define( 'NONCE_KEY',         'W2W_e4Q$2%LT#r%cySewfu.4ZKts8>Y18DdtS~/}<Fu^krgF}Ze7rI0mn%dh@V(=' );
define( 'AUTH_SALT',         '$7`%DnlLW3W,K|E}VFOIf|o$e`a}4t:w_,J%M<%i~F@PAQ1#s.,I6<pn*Xr2^3?q' );
define( 'SECURE_AUTH_SALT',  '=McdqbtG>A|8{8=:2XNg3L0[Dh:?i|6xNi#Wfh?5aCGl;flQ@#S8i6K%wc~ivStU' );
define( 'LOGGED_IN_SALT',    'V<(/=VdvH3HJ6$x,`|R!ge)JQqd&(97Js2&x3O!~fz!5z9D_,^!DdgAxuLf90w~N' );
define( 'NONCE_SALT',        'rUYQV]4Skxy`#BlYYd%>-{?Z6g)I=ge~F2$k&bmU1g{3EOmtEQ}ZrA}Eeg-`a{s:' );
define( 'WP_CACHE_KEY_SALT', 'v7$Ndp1vQx}wA:~9PI]!TKWkW6@0UMX Jg<VR~UIqg2[,09p/F23>bz]zvG-&5CS' );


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
