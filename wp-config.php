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
define( 'DB_NAME', 'dbcerosiete' );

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
define( 'AUTH_KEY',         'NPw;,jV{jB,_v#DrI^#>,-XFu0XOY048?jTbK0zl*=@+^@n#H1K,t_dI|-b-ey=0' );
define( 'SECURE_AUTH_KEY',  '-s-_Ufb2gU|OTz#jBI_;/=:5RRSl@Ut`l&xm=YWKXRXi .?.exVmLkXLoH01{9&;' );
define( 'LOGGED_IN_KEY',    '*0OOo,ekIIY2t_elR*!x)G}XcZJ^)J$YA|:bgnNo^d2r6W#Bsy&U2M_(S4T2V18G' );
define( 'NONCE_KEY',        '-]Pm7?I7HA*7Sm2OY(FmYdCY3n=`,#E=;K0N` Lh36qD +eO!n]vz!ba~fqzun2Y' );
define( 'AUTH_SALT',        '2CEe46y?Hj?0r,*-T;Ks5SnN7PFd*11W,.cK[GL+suojvw5l/:u+@K}_e!7w2mO3' );
define( 'SECURE_AUTH_SALT', 'F#R|BT8j{j@HEO;PYzHV{/w:I(t*;?hjX6.fu1RtzyF~ofbz%;tJDwj#1.qJ/[L|' );
define( 'LOGGED_IN_SALT',   '1wnH4&2_?.3.<6FuDcYsPy@e2)13!oVQ%/{-|f*sY&!l+-XjVdkhxs[HJu1YpnhC' );
define( 'NONCE_SALT',       '-/m:Xi;$P6*.11F%AfVyuEA{L3[W?gmr6&-&Zu+AET+w]_QJr%K>F Kmj:Z-yI r' );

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
$table_prefix = 'db07con_';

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
