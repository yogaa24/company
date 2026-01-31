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
define( 'DB_NAME', 'db-company' );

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
define( 'AUTH_KEY',         '>gX=,erQR]+iJ!{lnyrmeXBAa_mzIjJ!zf9r@3n=V^REJ^o)?M{?Q,$q[60g^}JN' );
define( 'SECURE_AUTH_KEY',  '-3v*UTB~[l(z C?w(5RGSFI/b1~`p/s,%~@=(FrgM$3+3|Ho a9}%w@%)Km-Qt&c' );
define( 'LOGGED_IN_KEY',    'R:%[&B5JFN;l0~}/4L (X1UuR!zh#O-zo*s`7{GumD$!hrz )nY7&e|.$cH%MctN' );
define( 'NONCE_KEY',        'lRI~3II)WrLHYW8YI6Mtw|&t*l,J?nh}`d@eEc&dZFIz{`]n{*vPXBA:T4O2>{A5' );
define( 'AUTH_SALT',        'aG#vMw>;KqDKF(pzi{YNt~Jso8A7(V87zQVCSOwcO8/Y[ mV$K`,;;Wkg:}*zeo;' );
define( 'SECURE_AUTH_SALT', '$Q(R_p[n;uQw}#KB7W8s5]$ix71+zk;@VVFTQ+4A]#GB,3@%:uy6%BJj<kRf};0+' );
define( 'LOGGED_IN_SALT',   'Qk[#<F2MZ@-C:D(+oK<`{+g<X p(+RHcG;kUhS*%f@(qaamL^#J.bpsAH%#yT6[`' );
define( 'NONCE_SALT',       'MOJqY]t9D9iw_`O#[_IcB3E_Ya9|2T{!2FS`c*%^yfO</xNSb$X1+5!1s5[xYPIs' );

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
