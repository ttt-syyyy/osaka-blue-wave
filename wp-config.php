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
define( 'AUTH_KEY',          'T=L`HPzt],)hF%oTPp C;YzCH-WKsKE9Pfg=:R5crWIEo.s>l^G1!a2a5z:+T*[j' );
define( 'SECURE_AUTH_KEY',   '0v1LS3qpsbFAj4gyPIbc_~Fo-r,TN%I_^rp%Rc%pq|fhp4y=Ii^d4EB6VuOJ$)WB' );
define( 'LOGGED_IN_KEY',     '0Q=Eltz}#HgWPQZknM,6#li$pa0KZIMb4/H=&>1RV0@Y0c`Rh?rVi*N+@MbU55/z' );
define( 'NONCE_KEY',         ',I5r:~OMz ,zS#gJnPqVv~Hi`T&rSnKe0B<$v $Q1)*!(0ajr;2s~&aGT,ooL3+[' );
define( 'AUTH_SALT',         'Y#_!5*J^AZ<.DD0}$q]8&^a%@^X@ 9oBJ) 4f#AU_O7[0!WZvh&#~t9VGQl|=cp*' );
define( 'SECURE_AUTH_SALT',  '7Kmx}wRgeM]}r~Cl:f_plS;i[0ecC >pj#o:=/KW>DZ=d&r,IWl],|xD[/jyu#lh' );
define( 'LOGGED_IN_SALT',    'ok%ZN`;DyH>2ntkStbg(2m#*zS)N5Y]jySe$/viZ@xh%M-GIhY>D__}Yw>z^e]gU' );
define( 'NONCE_SALT',        'Or<zRS0/p &cw8lg6SUgN~Q<Yi:u[-<r;*i|8-RWV<isIyFkkx7Ad4gB}l,K9j)}' );
define( 'WP_CACHE_KEY_SALT', '2Pc4uAwKO9VoHxLtDyYs~ $g+x[kS.M:$kZ`8Ke#hfIpgcUpk<H:/61VP{mS&fm+' );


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
