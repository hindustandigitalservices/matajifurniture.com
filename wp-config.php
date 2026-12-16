<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u682624442_mataji' );

/** Database username */
define( 'DB_USER', 'u682624442_mataji' );

/** Database password */
define( 'DB_PASSWORD', 'Mataji@247' );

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
define( 'AUTH_KEY',         'Rg^v&lA}Q3HTk&%#wRIHxi]]@W!qQk*!<pa@Tm}g)5DY6IpwiYM%gci_{S]cOKqH' );
define( 'SECURE_AUTH_KEY',  '{i[I+6I`s(~(0`ks_T(g+;kPhPeYUQ[@,hy3rr9 )(tAMK=!H&N1[x([kX;STxi?' );
define( 'LOGGED_IN_KEY',    '8z*+yo(B.y@g*oA(yEItVI,]s?CvxIC1vV&]<AUoPEq|W%7jPC/<:5p8h0f,4qv6' );
define( 'NONCE_KEY',        ']q[3%Z2rSK)re7=T9|3jI%-[Z~ *((r1*c~>%2uuVHXhQ|S4:|Ee-V@EtTiG?j`p' );
define( 'AUTH_SALT',        'CSZ={0U1A3GvQ|TleF0Di-FI_zA6P~JK<xgmTH]aK6Yfy%$#aGm}F^S@<8)>h{>r' );
define( 'SECURE_AUTH_SALT', '!y>Ndpp`]nIGIsXXQBP5~E$X@-]V.xrR8lySZGrJqS&;[Qk8TbC[X@-oV9Y[ Mu#' );
define( 'LOGGED_IN_SALT',   '#9s(PSOD`UNRFA1[_i9M{ ~-(b|:TOqz#Sm^F*}SY-2(]|Pd:Ed?u;QH*9qY$eW!' );
define( 'NONCE_SALT',       '0`;CH7^(Ke/hJBm4S#<&][MZBv$*/]X05Ty&>TLEd#7ut%e`/ROs5ule.7eM#%$h' );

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
