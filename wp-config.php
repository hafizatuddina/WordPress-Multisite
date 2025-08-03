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
define( 'DB_NAME', 'wpmu' );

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
define( 'AUTH_KEY',         '8~uAr7Z*Hoecs!?R9;-g1G=++;ZJh~k!,W>bXzx$sQ&1/Q-O_`%i$mH?+6YhR{r!' );
define( 'SECURE_AUTH_KEY',  '}R-m91]YITpCz/D6hkErW?o;/ybvUq}CV+^wAn]#B1%JD,DJB5AGZJo}!I&rbGHt' );
define( 'LOGGED_IN_KEY',    ']TEVMzH_KzE#!_)hr8<O64_d>[>iW4 ;{Ka?~5KvU2@/-D)5k4 w^P24n~xFh8/~' );
define( 'NONCE_KEY',        'Qr?bKSnU?Fn,qPrW!j)+?3yRSIx1C0*{Q>5>zpVbl-lZ_?SE^G/rFET(qw72u:%Q' );
define( 'AUTH_SALT',        'aSw,C;Y{ez/VML:HsoF~$!9yg)|;(Il}UWKQ@]HH61<4eBuc[SA}8XolQ6B8vg[U' );
define( 'SECURE_AUTH_SALT', '8S]TnPrcm#eEDWw-Qo%a/VZ9Bm22{]7d->d[a1eT&/ 1V#qfG>9`GUcar4ESBnUc' );
define( 'LOGGED_IN_SALT',   'r2U_#(!wx$Be{mnwSz1qp;et!tTQcCMK{]dPpQ+#^s9!+&L%VS?17@<tR<0]Wt|!' );
define( 'NONCE_SALT',       'd&yhnGTvBB)mq,bt1C+1}mgI<m`wW%%9&1|B%a#O%q=y;2@bdu<0l$mb@V?|L;Bh' );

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


define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', true );
define( 'DOMAIN_CURRENT_SITE', 'wpmu.test' );
define( 'PATH_CURRENT_SITE', '/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
