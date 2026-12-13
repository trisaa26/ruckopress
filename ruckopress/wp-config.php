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

define('AUTOSAVE_INTERVAL', 300); //seconds
define('WP_POST_REVISIONS', false);

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ruckopress' );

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
define( 'AUTH_KEY',         '($T5QxA-|yZ]X=u-JMJ^*8_6/=%a4LRbJaT@+u0PoS6IUJ4A^Z]N%/`)=Or.^DZ_' );
define( 'SECURE_AUTH_KEY',  '_f[KAg]7_@!9_{zIS:Cf>8,Ftci-bHQ6)E/F P?%]Vyz]zY:!-c?Y%3Q,!u,w%%}' );
define( 'LOGGED_IN_KEY',    'xU:*4A9:Zu@Ps@8tRZ1`:?~zd#P-sqPCds oA+nG+gYj+= (C%ZX-=DDqNc<!=l8' );
define( 'NONCE_KEY',        '$s/YSi#qj[*Y?1.nu+..-dJP]y5}Q>}p&y&yx`g=hlZ-2A50R%/VN$_lP==OM5eO' );
define( 'AUTH_SALT',        '#JM*8?4S@uOu/15HpWEL#19[xA.VNCze{X%`QmO4 &4+a]:=3T4J?^eep=0*:qdh' );
define( 'SECURE_AUTH_SALT', '<_NKu=1-%s}W(-c cq@ij: D78Fz8;vmpgFi5T1|f^QJd&ScTgATTl*Pd0#9UUEA' );
define( 'LOGGED_IN_SALT',   ',wp| l:S ztTWeH,_dL4]/rdI6F)uOv5E!Ik9;Y)~Y&GUk==w^#1K;w=}#I)D<y*' );
define( 'NONCE_SALT',       '94snZ$x>P?X+^u{Z(//p4>BZE$_8-F1rMK:x93qn$d[J{&Bcf!+46.Q=rUSTjP}6' );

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
