<?php
define( 'WP_CACHE', true );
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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'emojicar_wp640' );

/** Database username */
define( 'DB_USER', 'emojicar_wp640' );

/** Database password */
define( 'DB_PASSWORD', '@0(C3d.@eS2]SpTj' );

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
define( 'AUTH_KEY',         'sl7bjlvglarauvzlzdflky48zsluwslet6eq2ft9yj6yaqc69ywfec0q0kue20un' );
define( 'SECURE_AUTH_KEY',  '6afaw1f9xko5o33ntcixbzhsqa2ngjfp8quwqce1upnwv1hyqigs1dfpsacqhzie' );
define( 'LOGGED_IN_KEY',    'jnmzowfripwhrrmopuhchansv3hompm2jw4158wlqxmxnli0ko7fgeguxji7vnht' );
define( 'NONCE_KEY',        '16ltyquwix1ggk1m910xjvugjrgtjrtcwfgin7ymzkbrw1iu66pj6rr8bqz5hdxp' );
define( 'AUTH_SALT',        'mj7ai5jiwluiz1tp6z0h1cjgb1ddsnb0lyjpo3bopzhs7kuhbbwp6or3rkdycdcp' );
define( 'SECURE_AUTH_SALT', 'z3irrm0gtwuuizc72vaccl4ndbfpm7mjyxdn2t4dkcaa3tm1gaws2ldbykhwjl9h' );
define( 'LOGGED_IN_SALT',   'mk9ebla6uv1pripyx4ntnsnjhaspmm3jevaqower2mxfvjd45izknz6dvncvko9g' );
define( 'NONCE_SALT',       'h8x72uhfytf9frgjombo9y99etjo7h6s8dfanhcukro6ejl2l124jrur5orgmrdz' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpcr_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

define('JWT_AUTH_SECRET_KEY', 'Ezphera./-.,2*@');
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
