<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);
defined('DECADE') || define('DECADE', 315_360_000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);        // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);          // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);         // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);   // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);  // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);     // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);       // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9);      // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125);    // highest automatically-assigned error code

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_LOW instead.
 */
define('EVENT_PRIORITY_LOW', 200);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_NORMAL instead.
 */
define('EVENT_PRIORITY_NORMAL', 100);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_HIGH instead.
 */
define('EVENT_PRIORITY_HIGH', 10);

/*
 |--------------------------------------------------------------------------
 | Identitas Sekolah
 |--------------------------------------------------------------------------
 | Nilai dapat ditimpa dari file .env tanpa mengubah kode.
 */
$websmkEnv = static function ($key, $default = null) {
    foreach ([$_ENV, $_SERVER] as $bag) {
        if (array_key_exists($key, $bag) && $bag[$key] !== '') {
            return $bag[$key];
        }
    }
    $value = getenv($key);

    return ($value === false || $value === '') ? $default : $value;
};

defined('SITE_NAME')         || define('SITE_NAME', $websmkEnv('SITE_NAME', 'SMK Cendekia Nusantara'));
defined('SITE_SHORT')        || define('SITE_SHORT', $websmkEnv('SITE_SHORT', 'SMKCN'));
defined('SITE_TAGLINE')      || define('SITE_TAGLINE', $websmkEnv('SITE_TAGLINE', 'Terampil, Berkarakter, Berdaya Saing Global'));
defined('SITE_ALAMAT')       || define('SITE_ALAMAT', $websmkEnv('SITE_ALAMAT', 'Jl. Pendidikan No. 1, Kec. Lowokwaru, Kota Malang, Jawa Timur 65141'));
defined('SITE_TELP')         || define('SITE_TELP', $websmkEnv('SITE_TELP', '(0341) 551-234'));
defined('SITE_HP')           || define('SITE_HP', $websmkEnv('SITE_HP', '0812-3456-7890'));
defined('SITE_EMAIL')        || define('SITE_EMAIL', $websmkEnv('SITE_EMAIL', 'info@smkcendekia.sch.id'));
defined('SITE_TAHUN_AJARAN') || define('SITE_TAHUN_AJARAN', $websmkEnv('SITE_TAHUN_AJARAN', '2026/2027'));
defined('SITE_LATITUDE')     || define('SITE_LATITUDE', $websmkEnv('SITE_LATITUDE', '-7.9666'));
defined('SITE_LONGITUDE')    || define('SITE_LONGITUDE', $websmkEnv('SITE_LONGITUDE', '112.6326'));
defined('SITE_MAPS_URL')     || define('SITE_MAPS_URL', $websmkEnv('SITE_MAPS_URL', 'https://maps.google.com/?q=SMK+Cendekia+Nusantara+Malang'));
defined('SITE_MAPS_EMBED')   || define('SITE_MAPS_EMBED', $websmkEnv('SITE_MAPS_EMBED', 'https://www.google.com/maps?q=SMK+Cendekia+Nusantara+Malang&output=embed'));

defined('SOCIAL_IG')     || define('SOCIAL_IG', $websmkEnv('SOCIAL_IG', 'https://instagram.com/smkcendekianusantara'));
defined('SOCIAL_YT')     || define('SOCIAL_YT', $websmkEnv('SOCIAL_YT', 'https://youtube.com/@smkcendekianusantara'));
defined('SOCIAL_FB')     || define('SOCIAL_FB', $websmkEnv('SOCIAL_FB', 'https://facebook.com/smkcendekianusantara'));
defined('SOCIAL_TIKTOK') || define('SOCIAL_TIKTOK', $websmkEnv('SOCIAL_TIKTOK', 'https://tiktok.com/@smkcendekianusantara'));

defined('PPDB_TANGGAL_TUTUP') || define('PPDB_TANGGAL_TUTUP', $websmkEnv('PPDB_TANGGAL_TUTUP', '2026-12-31'));
defined('PPDB_JAM_TUTUP')     || define('PPDB_JAM_TUTUP', $websmkEnv('PPDB_JAM_TUTUP', '23:59:59'));

/*
 |--------------------------------------------------------------------------
 | Turso (SQLite over HTTP)
 |--------------------------------------------------------------------------
 */
if (! defined('TURSO_URL') && is_file(WRITEPATH . 'turso-config.php')) {
    require_once WRITEPATH . 'turso-config.php';
}
if (! defined('TURSO_URL') && is_file(ROOTPATH . 'config.local.php')) {
    require_once ROOTPATH . 'config.local.php';
}

defined('TURSO_URL')   || define('TURSO_URL', $websmkEnv('TURSO_URL', ''));
defined('TURSO_TOKEN') || define('TURSO_TOKEN', $websmkEnv('TURSO_TOKEN', ''));
defined('DEMO_MODE')   || define('DEMO_MODE', TURSO_URL === '' || TURSO_TOKEN === '');

unset($websmkEnv);
