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
define( 'DB_NAME', 'rojoebrands' );

/** Database username */
define( 'DB_USER', 'rojoewp' );

/** Database password */
define( 'DB_PASSWORD', 'RojoeBrands2026!' );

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
define( 'AUTH_KEY',          'AY><[?Sv.D67gbnZ^>+`TSTM{G4N-&*iyeDE`gO4-rv`8p#V_64d{2Hl:0kwnqh&' );
define( 'SECURE_AUTH_KEY',   'GNtTn@3B{wOktldaAKkvJ}6/=sHn93gd,@ia6feH!:;W1/(*H6uO7u1Kjm9 :S Z' );
define( 'LOGGED_IN_KEY',     '&VvDs<:u`U~mU.Z<`2BWBIh#+*}e-.WyE`hJwp;%VH;&z]<KmWhR[AqJ?fph1~r*' );
define( 'NONCE_KEY',         'F4CI@ZC(P#/D 6RFm~ZtzXr)CrQ(X8&<Tx&8fH=YTFBGGJAhLT1|a5?(DpFViD/r' );
define( 'AUTH_SALT',         '59eymq/lBdnjOznF5*<W&hME_Y/E/,P:m:rS/+*-G`LnL{TS2IiHl)h4OS)(4#|_' );
define( 'SECURE_AUTH_SALT',  'eoHhBAx>m&,Ok=p|Cq,MP,h&i/WlrJb.@SSZ<IHt0eY6Mg W66xM.wjBk]ePZun,' );
define( 'LOGGED_IN_SALT',    '00sP{?28=aT.b;Pes4hXbVQ2j{E4E;B+Qe#+ry7)gi&Byu[{*ie^>DWb5anu|P S' );
define( 'NONCE_SALT',        'fAKE~$JdT(Svj)MxYKKw:$?06x[PBk*/Ck@)/stjRGDS{[69a8.sSK<]3mtCdunO' );
define( 'WP_CACHE_KEY_SALT', 'D#:L*cmyjXrNOJ8*?[!)TKc~0p~H@S-tFKRg)K+?cp~zll[^2Ghl*iLCBN+qpwUB' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
