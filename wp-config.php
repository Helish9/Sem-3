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
define( 'DB_NAME', 'helish' );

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
define( 'AUTH_KEY',         '@xeW/kuY=8x7?_U8Id@sgE8w;(*]|6G/gD{&Er4Y@fn<#G?[gNxS;E7l7T8wP7#k' );
define( 'SECURE_AUTH_KEY',  'P7S#]kBGy#v(K||~Y{Ih5o2/,[,Pr7.4&Zj(th;W;}`0Ul,HJ$`Mj7C>1 Ywl#=e' );
define( 'LOGGED_IN_KEY',    '<>eVq6FEr`RKfy7P-@FF+]SvE5C$}2pv66q.|TV|?9z21~z/T#kv0iQH]lKO:hGj' );
define( 'NONCE_KEY',        '`]uV@eYa,{f4@3tiv&m%;]6TbImIiK?= Qq}k^!^O/8h`xw5.WYQ3AOm>kNEwsLR' );
define( 'AUTH_SALT',        'EL*nYS>4h>fj-q@dwj)l9x3:l6F6sBjPL:SsNp=+?eYaV9ExIagE.2{4~*BYn!9}' );
define( 'SECURE_AUTH_SALT', '(#.d%0}df]Yyy,f}Wb!$PLWviFk@Jkvml<$^k{Ln(|z-c-P>4zd1z>H]b;bv!$i@' );
define( 'LOGGED_IN_SALT',   '?}6KX0iOwIy1|Rb4RM,N2{tuj)uTM-g@Pq0n/=5s{mupn3Ow |mZ~Z@~b-0I;]ts' );
define( 'NONCE_SALT',       '_77M]w_]JUEy+c%>e6={Z5*.1uG3QD8GZz{=YAE-;>QJy8!E INISE*,zU|:y>vd' );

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
