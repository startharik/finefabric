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
define( 'DB_NAME', 'finefab' );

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
define( 'AUTH_KEY',         'M206:z^aj7XQ/_9xQ9J[+|F>,NnW?TTG[FKe(+!%jJ9|_{JNILH?yq@Ei<r`,`ZQ' );
define( 'SECURE_AUTH_KEY',  '4anwtz?4$GrkM2SJ=7Yre1Bg_i$)_*(OkjWoPz>_1%$7V@#w7d4zh..w^NyD&RY&' );
define( 'LOGGED_IN_KEY',    ';kUG&8fcZ.V6~+*v#4W|]{-(aU^X~yf3?$C3~F1IU.-9OV-1VA3EH3]f&yjD}n/-' );
define( 'NONCE_KEY',        '>(>FjZ6L{U|jKonpS(3BPpTS.)3&u()@>O32HP%=LNJG0k$R2gh5>XTvWfo%+w%{' );
define( 'AUTH_SALT',        'ywmuI;*w~`j+%!d?>Z)] I|I|XxeIEB@d(*cp][>,V5}_|gdUs<,9-J`}% <q)+W' );
define( 'SECURE_AUTH_SALT', 'ap0Ck)DUNdkSpkq^S4NfZ^H}hm4_xRn+<hW2k H:~7x-QB@{NFiSHXFei)#,M(yd' );
define( 'LOGGED_IN_SALT',   'wzK-/0nfU!]B(T!Wl|5YUZkR4+a+nJ$H1GLml#g=M3p_)bC@I?[2mY~Q]d3I5_zT' );
define( 'NONCE_SALT',       'Di)P.c#V@qN!puV{^);[,51LLchUQ}J9p<>9dy35_gL|D>5{B8!,HOD3bo^gp5Tc' );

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


define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', false);
@ini_set('display_errors', 0);


/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
