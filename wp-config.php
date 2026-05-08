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
define( 'DB_NAME', 'iihseodulleri_2026' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Test123!!' );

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
define( 'AUTH_KEY',         'RE+Ln9qh*mr;D^C#K4#7x~rH& XABLRht.J}P&}]la _`OnfK.8r}u?{Tlb?]*3e' );
define( 'SECURE_AUTH_KEY',  'hk%0:n9Jv6M.|if@K3 c=[bm:6iR 1q7wmC2ZC69. 3>Uu0a&K*RtrBnLutk2fv=' );
define( 'LOGGED_IN_KEY',    'pPAzmsXwl(h1SbuiXvzFCF[lf`cxkjaEcd<G}ZsV>jmVk+9Hj[t3Wb^bS=Y,Qd-S' );
define( 'NONCE_KEY',        'OZa`}@tycj[t[BlR:pKc@NZ8o_OBr y-eq*p=5>.a?DA%Rh7[rBcNl*sp ^o`ch_' );
define( 'AUTH_SALT',        '>:DoeL!ZgTA6SQ|AyOWn.n)S2.2`s+6dap.x#Z{fu=g=AQGlTQGKimx;yx9p6L~]' );
define( 'SECURE_AUTH_SALT', '>i}U|2mgI2WtC|7l(*ba=}GE9N6t:uN$z~E6^3HYhibX`>sM#E$#NS0A:.8,9R~~' );
define( 'LOGGED_IN_SALT',   'UP}+j%*@I9$0y+fNr+`zQ0FY{0`0:5CaljdrR!`Jq[EJsU^iF-}K{4c^|In;(sw-' );
define( 'NONCE_SALT',       ':5^3$<Z+wCOQw3zYg^^%(fL>.=U[i-q3]x3zzd8tN?6h`43KWO2ru+$K4.:T|m,`' );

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
