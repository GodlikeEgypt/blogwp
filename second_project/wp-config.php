<?php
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
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'second_project' );

/** MySQL database username */
define( 'DB_USER', 'Myat' );

/** MySQL database password */
define( 'DB_PASSWORD', 'admin' );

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
define( 'AUTH_KEY',         'xlc+P`5_ds:;K?l]E!1 GLc<RpLL#FMr9}dZ[}(6cRVOarAG`ddJj,E@)}Ue,+h8' );
define( 'SECURE_AUTH_KEY',  'rFCHBEV<[$Q8 2=R=_<N?;?S&F<M+dFIx@ycq`fb_Rv13 [H8ra~9&1,6i{^0uEN' );
define( 'LOGGED_IN_KEY',    'mk)o>y+t~8F;rn#rixH})Z n;6NHP0s:x>-M`(V,a~UzYOFC,UDo#zX4V+FNT` A' );
define( 'NONCE_KEY',        'j?$B!kE`T0_eHx3!yDE/P:VEFU4sYy<u^S(QF>sQE&[u5;HE;wLhyFN?k8!rim$Q' );
define( 'AUTH_SALT',        'YP- %9YV?qTlhWT~k_tQbghrr){v1 _eqjXOHaL)J#GXCtT~CL.<YK!qX sX@)r:' );
define( 'SECURE_AUTH_SALT', 'tFhmL1/8~T1eqk[M[Zz;7.USkQG`nqqq}sf5KIll_*$LPb0f1%=Mq;.D916:lw>G' );
define( 'LOGGED_IN_SALT',   'H4jY0q+$K*menrG%>}a6GVy!2fq8(I k<58$O4eefq%l6o$`HHrmG=oW[A6ealGw' );
define( 'NONCE_SALT',       'gWC*EZZvBA@p_,pT{bEeqp=y*nn]e@N$&p*b[c`,.d[ah7e`W=!bhs%A9yq<y?Se' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once( ABSPATH . 'wp-settings.php' );
