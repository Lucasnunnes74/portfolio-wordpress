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
define( 'DB_NAME', 'local_portfolio' );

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
define( 'AUTH_KEY',         '(s^&1F!&n9xXm~O9~UY.Oi4nP*KT9)DBN8k?D3@-dw.K^bHa?B b7$(%KECjN.Dy' );
define( 'SECURE_AUTH_KEY',  'lA,*n~~{%etYGU+/(}Nr_sQ=+B+pHWgh)UF[,z:go}eq?8B8$,Q##L[~J7V+of]k' );
define( 'LOGGED_IN_KEY',    '@mupxT(}IIn|V<TU4R{y[GPhM}&ufv%/aKPk6IyOmbr&~/h$Z{v40]seNMPkC]9O' );
define( 'NONCE_KEY',        'M?.*Hsj~o|~pc!D`$H((xAG$M>b~SS8S`-t6QG}t{2n,]D1R)2:C#/kE7m1^E)u:' );
define( 'AUTH_SALT',        'u~A8*|JU;?[m>8Sj<Bn?{Z!-L=TkSGG&Fb>zze!=u^K@@#@.o)}dqi[Zu=0U$LPt' );
define( 'SECURE_AUTH_SALT', 'ohvC=mJcl>,.@t)sST_QEY6!io rQ>]YWZ37AJ]k9^BEeE{P5;.4M9S~zV|44/wT' );
define( 'LOGGED_IN_SALT',   'aOFW9y8ga-,q]m2+gb5+#^Z!Yc4)i]901F5I1y V@B/k35{noR_M&-w)JBuz3YM(' );
define( 'NONCE_SALT',       'G8iUIm;)U6*`!u]7f Ww)~!]OA}xs!h2Yi XeMkZh-qU1leUor{k4su6;S9yJJ=p' );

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