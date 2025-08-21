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
define( 'DB_NAME', 'study-wordpress-db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '5m] *.av8}U4CSMDVN4h`[U?Uy>Imq2=JqlF:@$k8UNfP(%oXNTe/%;Nirj[V,(P' );
define( 'SECURE_AUTH_KEY',  '5q-{++1Yq;C7)%pH`qiuI`j/<o*=O+tCkhbhdz!^UQT^H7e<8ZG)xE`Rd{<x0kN<' );
define( 'LOGGED_IN_KEY',    'dzg/8{c* cKJ5n;61=+N,r!sYke= H/jdH6;oM_b[zW($D]~W|bsn)TO5k=4G`pM' );
define( 'NONCE_KEY',        '1o5)&Kbs88a_0K!<thPM as=Y`?0CHIGjG@Dgq<?>~os;Oh,.L<+Ds=p4n,665`j' );
define( 'AUTH_SALT',        '{59j:s~b1U&W?.U|)s5!@4cC,+CZPcTT8>~eC4dX<(?dC2kh*N:R:/oe6MJ7%S+E' );
define( 'SECURE_AUTH_SALT', 'uFQwc7fEY*#:=ei<@LD`ZsTKK-$4=6$+7*;>]C!Q?=R=`kSN<Bm6G?mE`MUx$pR3' );
define( 'LOGGED_IN_SALT',   'il!.:o Z.)<<C)zy~c-]$e&T$=NAXyyS~=Dguy_-.fJ9Q9iF`%?0&APB?!PBaA$X' );
define( 'NONCE_SALT',       'x~z*.mLhco1mr>VjAPF$|%L>7~{#@U*xO Kd~ybD0-AD$U>20E,]BGCgcggoUVCk' );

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
define( 'WP_DEBUG', true );
define( 'SAVEQUERIES', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
