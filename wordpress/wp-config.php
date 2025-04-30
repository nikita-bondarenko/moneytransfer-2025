<?php

// BEGIN iThemes Security - Не меняйте и не удаляйте эту строку
// iThemes Security Config Details: 2
define( 'DISALLOW_FILE_EDIT', true ); // Отключить редактор файлов - Безопасность > Настройки > Подстройки WordPress > Редактор файлов
// END iThemes Security - Не меняйте и не удаляйте эту строку

define( 'ITSEC_ENCRYPTION_KEY', 'UlZITWx5I3h2Tjp+cz95QF9rLTE9TlJ0MkVhPUNMJXlwKmo9VGhmamJ9ZnImK3peS05uWTtqen1PTWRsSXpeUg==' );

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

define( 'DB_NAME', "moneytransfer" );

/** Database username */
define( 'DB_USER', "moneytransfer" );

/** Database password */
define( 'DB_PASSWORD', "kiydLZLmhFcf444F2" );

/** Database hostname */
define( 'DB_HOST', "moneytransfer-mysql" );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );


// define('WP_HOME', 'http://moneytransfer.su');
// define('WP_SITEURL', 'http://moneytransfer.su');
define('FORCE_SSL_ADMIN', true);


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
define( 'AUTH_KEY',         'PoXV+6q)cXI(sB?5p.DPjrzPI:$dOPFskO#;sU:)Yf/7X@[(Jv?_JB:0P]Rq2f+M' );
define( 'SECURE_AUTH_KEY',  'fBg2#Ys8v?EfiC(2Vybwyr,;u2y2z,i^NpEOJ!|Rnm7O_A[r~^nrVOTO8x;EjC#&' );
define( 'LOGGED_IN_KEY',    '~/:%20,`*aoKI*5TX+I.cI;r:VQ9dGk[^JX>2hqy}0jn>LkdZjl_;Ha(!qYrs?eW' );
define( 'NONCE_KEY',        'I1[STm$(eD`63gre-<DrhPx5/J6AL/ @YbFTw0Dfb@Xm@A,d+N!j^|w6bR.^[^@Q' );
define( 'AUTH_SALT',        'sYi5a</u-LLG4Shr?$W_wf0/ap6V@1&#`I2ZJC;$^Q:k0zGC_GMoN&td|2=OaAva' );
define( 'SECURE_AUTH_SALT', '{/Z8`Y{kTHO91 yU*q:PiNcAn+S mv^N;[fxJE2Rp1=9LrL9Q|)ArGClP8,_A&Kw' );
define( 'LOGGED_IN_SALT',   'C))X^d6E/Xb32igPmkQN;jhAjC*:Kj2sRm58o</wQr NTyh$-8wey372^nH.kc:a' );
define( 'NONCE_SALT',       ',@@dl+9%p=!X!l@Taw;]=ZxCf<A,eW4/A-PxSisqxGs!w$9nY4k=T5M7@DuzC8ou' );
if (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
) {
    $_SERVER['HTTPS'] = 'on';
}
/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'mt_';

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
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
