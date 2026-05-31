<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          'oro~>0/41`F~Q64:4@smV,LM%3!:nN>WGs#~>/v~v|m(dM<Zh8E)!|pFJ_bzR2dV' );
define( 'SECURE_AUTH_KEY',   'kzn~2> b7^`XOg9AvR}jtD)9ZFn)|_fJeIrN}D?^W!?UhsI [ij?DgKL%1WE_Kio' );
define( 'LOGGED_IN_KEY',     'i+Ck&}BK!s#D? .m<g?h@RI&;%Yq7.7&:w0W!aR-~,Zu(>4KF7[txQMbzr&MQ#X8' );
define( 'NONCE_KEY',         'ZtHmr6Yh4NH|`Y8F$i0ntgSPb^T/375#>CB*EXZF@7h?%v6#YJPwjBhO*W*q#](U' );
define( 'AUTH_SALT',         'XG./<^PdSq*L>O**dHwL@-`9kZ=3ghb/]bgGHS[siMw): +`~Xtcg?]}c8bC^2Zn' );
define( 'SECURE_AUTH_SALT',  ' s1:hB(q?+`C1[K_fU*-8k7T!6Ta+*z:JCBnQ)+Fds+;nsZ^[:U@,}[N[q~f?qbE' );
define( 'LOGGED_IN_SALT',    '~s.0_i&c>qF5YP[mRdm_FyZ!T=$9wG*}Bu3H@#18%Ux|fM<:<ruJk2v4faCUy^;%' );
define( 'NONCE_SALT',        '63U|#g:d6h`5Fpbq(g5.fq;zpV/: 6(<?X6K_nOe7ZIUdGaniQ@,*}^_67k;4.Us' );
define( 'WP_CACHE_KEY_SALT', '*h+I0cr5kz/du37Ot_Iy7rn,Vvw:ShW8J  M7d:_P}o3x=(1Up{MD%?,Ef!/L| R' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
