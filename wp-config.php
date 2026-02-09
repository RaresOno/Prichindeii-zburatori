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
define( 'AUTH_KEY',          '5kYi3?3,:K~.q^F.+TBU-,j!Gt;(/1Sdj+9-g,*wPd]TF[V~*u/Gef8~r;Xb3 Vz' );
define( 'SECURE_AUTH_KEY',   '4<15(t:74z>w_^g4E^,2G7C38E$,|%U`O`Do+Oc|;Q.G4J=h=ZdcAf{cxd],oOlJ' );
define( 'LOGGED_IN_KEY',     'oaMDptzZEQ-!o|wY;-<9PaxwgeS[ V!jGL{e34l )^;:E[^Bz<>ia_oLjxH)Q0=X' );
define( 'NONCE_KEY',         'Jb8/[Q|E0Kf^4HTFvi0E3F@dJWb)PfE4=WA)zzLYhf@pH5PrGY~{0xS OcGBt50,' );
define( 'AUTH_SALT',         'GE}<{ V#r6 _}Njuyjd)U#)#X!}-(Q[f}&?f.-6Zitc:1/{k{]*}N2xX<2h_ [W0' );
define( 'SECURE_AUTH_SALT',  'w.1Wvp*u$ek;+$n~Rr gjLz2m_<Ph7dri<`ZH0Ew7!p0cjcR3Cg0#?[8%c.n?!)T' );
define( 'LOGGED_IN_SALT',    'vHtNwyJEgb!l(D~7Y@0ldwW7m]!OH{D.(v(!-W.{zx{I5,M9BWTZ))E,Hov|gsc6' );
define( 'NONCE_SALT',        '%MxO.uZ:@5AEi<FEkU )48UWrMZ00:`@#tU1`qd6f1zO]{Z_,Dy&,Wxnl?sm=Ugt' );
define( 'WP_CACHE_KEY_SALT', '[2ddTI<k7KE%oPQcCR?35Z^(pi{G|Fd9Z,-#b6^*Hj31%#f&m(SGZ+W0whx@Zizv' );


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
