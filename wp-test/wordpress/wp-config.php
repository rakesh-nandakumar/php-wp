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
define( 'DB_NAME', 'wp' );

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
define( 'AUTH_KEY',         '|:C1L9<c/,XLvd[JfrLZx1sZ-MQZ`I3jy=ARomXTS$U&,z%zZE`|0_A/|hGG8c x' );
define( 'SECURE_AUTH_KEY',  '15W&kgx`iHwh+1WRQLkBIK!oSq9EG&HHUN,()!5E$A{{#P#76r3)GfD)`QhF5C;N' );
define( 'LOGGED_IN_KEY',    'pc|$b)B,`6?!X;;[[6D&?BiMAG8Q<]G+}Y<OAl@:F_-|c)|[%s.:F~*-_)lDt*$[' );
define( 'NONCE_KEY',        'Pz>}1N!zAI92a0Vb2lnA|HmP)7TnP+H[9S=:A102y)[4)@UfM_+ZJD8L|adsl.S^' );
define( 'AUTH_SALT',        '2Sg&<3^HI%7!9I+h]j{}k/Ztw-9jV1$S+Smf8o{W?BAB&CW1.?@-BBi3^xUcVvKG' );
define( 'SECURE_AUTH_SALT', 'V~8Kb64zCd^BS$B@4Ig]}W#KlmwXq(o,=}d_{8r`W+Ayl>+(Es@$[Sxm04V7& ;*' );
define( 'LOGGED_IN_SALT',   '!]:<o+s:kAH$X)R;N:0[K1i@dhEwApuqLm} zb1ElQY`Y@QK6Wf4&=QASqOecN1M' );
define( 'NONCE_SALT',       '0D*d2fKVcIabbqH}DOObxJZ2H~YH[Dyc(xa4D%FIv7eIpVl @9LIL8.?U:>20PGt' );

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
