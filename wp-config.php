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
define( 'DB_NAME', 'woocommerce_db' );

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
define( 'AUTH_KEY',         'Ite+seBy%?MPL5bND$m-7lf@~_Rm,vQ~gnm$_~]a=0>[^t#K9&Fg#87t8:ZWk>b4' );
define( 'SECURE_AUTH_KEY',  '<oBtp~4MQF<uvB7h~!5p`<;> lW.%pQZWpqK%tP.X9eFbYR1i1-rhRt%,yT^@u.,' );
define( 'LOGGED_IN_KEY',    'jmDxnYnb$-E8V8O4/bQrD@8)WbH#%K&p$u1;3:OAG^Je!)|)]<GJQ=*0~|PA(T]U' );
define( 'NONCE_KEY',        'I/(jvCPF?M4[SPseZ!:Fn71vFo?u$,rxKR_ osu6[V_s*^+6BMzH)K9hc&I+{xX3' );
define( 'AUTH_SALT',        '?n)gG:M+97qNxf}x_[8M ta^s_VN{PXZPQ{;l/doHYwqW_mM}w{c~yw-I)U_-Pj6' );
define( 'SECURE_AUTH_SALT', 'Me}(:<J=!us`sg;%5RFa$!5b;E|OW)`r+q9bX?qoE`ju/X`UZu58uT_&=fxh&Rr+' );
define( 'LOGGED_IN_SALT',   ']K! Jwan~Y{t%HVOH4vc&4&V]vD+|Sor9$doA;ft+A)(Qh(XLrE H4JQVmdT.;I7' );
define( 'NONCE_SALT',       '$;PsGhMo_K^m^Ezk0b&sYfY/qzu>. GQ)1Jy*H)zinj<dl,DztM+,kvJ,kTZ,wrG' );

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
