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
define( 'DB_NAME', 'crane_rental_services_db' );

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
define( 'AUTH_KEY',         '<1r$O,;{+tw>A#SAr_p OBLgA{2=X)iHXqoKb|4fIB2vArxYdrP[k9|jb QS1_s)' );
define( 'SECURE_AUTH_KEY',  '@,UJYb^6E>7AccNJ`Lq#wUNQStg^P([M0eyn8kcxc.g)oJ9U 7XkS0fJL0c.Egti' );
define( 'LOGGED_IN_KEY',    'B;pX._sE%H/P#ld<-;Xax+.oj!UPGAgx.5i(m8>_lBze2R(62,Di7Be8z{vz {]^' );
define( 'NONCE_KEY',        '[1BcL-vbttS,=3Vz(1M5/g[Ri#@: m:qc(JBPyj_=x+Zcj1]mh`8,#<+~[}oeb4K' );
define( 'AUTH_SALT',        '{W[9& ~GyD?dNf}MZnC-GYMB?43TB/.c&HOOs j5,F~D*?tt{^I)p?3]/B@C^y{:' );
define( 'SECURE_AUTH_SALT', '+!Fl&sMp4WXiaWlatbe1TI DHZiJyasuI&l/%gE%3QIz3xQM^o>V55>onHjU*V~Q' );
define( 'LOGGED_IN_SALT',   'g (-3p2IjtFY,#zqcpcj@e3|KQ+~<&^pdvDFv5@%J)]d@-|LrwY??AEE@/v8>2To' );
define( 'NONCE_SALT',       'WUE10<9Yumo?AJ~i1Bxw2*(@6[f/>:a2UWpl&)+U7>hepm-^$iVX6oHIA +ZJ}zI' );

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
