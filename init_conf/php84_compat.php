<?php
/**
 * PHP 8.4 compatibility layer for Abdoun CMS.
 *
 * The application was written for PHP 5.6 and uses APIs that were removed in
 * PHP 7/8: the original mysql_* extension, mcrypt, ereg(), each() and the
 * magic-quotes helpers. This file is loaded through auto_prepend_file so every
 * entry point (public site, admin, rss.php, bundled connectors) gets the same
 * behaviour without touching hundreds of call sites.
 *
 * The mysql_* shim is implemented on top of mysqli and deliberately keeps the
 * old error semantics (false + mysql_error() instead of exceptions) because
 * the application uses `mysql_query(...) or die(mysql_error())` extensively.
 *
 * This is a bridge, not a modernisation: new code should use PDO/parameterised
 * queries directly instead of relying on these functions.
 */

/* ------------------------------------------------------------------------- *
 * Bareword array keys (e.g. $modules[mysql_db], $_GET[l], $res[id]) were
 * silently treated as strings in PHP 5 but are an "undefined constant" Error
 * in PHP 8. Define them as the strings they always meant to be.
 * ------------------------------------------------------------------------- */
$abdoun_bareword_keys = array(
    '_author', '_date', '_file', 'body', 'brand', 'code', 'ddate', 'descr',
    'description', 'direction', 'email', 'enabled', 'form', 'group', 'icon',
    'id', 'id_content', 'intro', 'keywords', 'l', 'language', 'mysql_db',
    'name', 'new_string', 'notes', 'ordered', 'page', 'parent', 'pass', 'q',
    'question', 'shortcut', 'sitename', 'title', 'type', 'user', 'username',
);
foreach ($abdoun_bareword_keys as $abdoun_bareword_key) {
    if (!defined($abdoun_bareword_key)) {
        define($abdoun_bareword_key, $abdoun_bareword_key);
    }
}
unset($abdoun_bareword_keys, $abdoun_bareword_key);

/* ------------------------------------------------------------------------- *
 * mysqli error mode: keep PHP 5 style silent failures.
 * ------------------------------------------------------------------------- */
mysqli_report(MYSQLI_REPORT_OFF);

/* ------------------------------------------------------------------------- *
 * Legacy constants
 * ------------------------------------------------------------------------- */
if (!defined('MYSQL_ASSOC')) {
    define('MYSQL_ASSOC', MYSQLI_ASSOC);
}
if (!defined('MYSQL_NUM')) {
    define('MYSQL_NUM', MYSQLI_NUM);
}
if (!defined('MYSQL_BOTH')) {
    define('MYSQL_BOTH', MYSQLI_BOTH);
}

/**
 * MySQL 8 made GROUPS a reserved keyword. The application builds table names
 * dynamically from the `page` URL parameter, so a plain `from groups` can be
 * produced by many call sites. Quote that identifier as it goes through the
 * query layer; other table names from the same parameter are unaffected.
 */
function abdoun_mysql_fix_identifiers($sql)
{
    return preg_replace('/\b(from|into|update|join)\s+groups\b/i', '$1 `groups`', (string) $sql);
}

/**
 * Resolve the connection a legacy mysql_* call should use.
 * mysql_* always worked on the "last opened" connection when no link was
 * passed, so we keep that connection in a global slot.
 */
function abdoun_mysql_link($link = null)
{
    if ($link instanceof mysqli) {
        return $link;
    }
    if (isset($GLOBALS['abdoun_mysql_default_link'])
        && $GLOBALS['abdoun_mysql_default_link'] instanceof mysqli
    ) {
        return $GLOBALS['abdoun_mysql_default_link'];
    }

    return null;
}

/**
 * Column names of a result set, used by the mysql_db helpers to build their
 * column-oriented arrays.
 */
function abdoun_mysql_columns($result)
{
    if (!$result instanceof mysqli_result) {
        return array();
    }

    $columns = array();
    foreach (mysqli_fetch_fields($result) as $field) {
        $columns[] = $field->name;
    }

    return $columns;
}

/* ------------------------------------------------------------------------- *
 * mysql_* -> mysqli
 * ------------------------------------------------------------------------- */
if (!function_exists('mysql_connect')) {
    function mysql_connect($server = '', $username = '', $password = '', $new_link = false, $client_flags = 0)
    {
        $link = @mysqli_connect((string) $server, (string) $username, (string) $password);
        if ($link instanceof mysqli) {
            $GLOBALS['abdoun_mysql_default_link'] = $link;
        }

        return $link;
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($database, $link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? @mysqli_select_db($link, (string) $database) : false;
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? @mysqli_query($link, abdoun_mysql_fix_identifiers($query)) : false;
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? mysqli_error($link) : '';
    }
}

if (!function_exists('mysql_errno')) {
    function mysql_errno($link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? mysqli_errno($link) : 0;
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($string, $link = null)
    {
        $link = abdoun_mysql_link($link);
        $string = (string) $string;

        if (!$link) {
            return addslashes($string);
        }

        $escaped = @mysqli_real_escape_string($link, $string);

        return $escaped === false ? addslashes($string) : $escaped;
    }
}

if (!function_exists('mysql_escape_string')) {
    function mysql_escape_string($string)
    {
        return mysql_real_escape_string($string);
    }
}

/**
 * Run a query with bound parameters. Uses mysqli_execute_query (PHP 8.2+),
 * which prepares, binds and executes in one step and returns the same
 * mysqli_result object the legacy mysql_* shim returns.
 *
 * $params is a positional array of values for the `?` placeholders in $sql.
 * Values are sent separately from the SQL text, so they cannot alter it.
 */
if (!function_exists('abdoun_mysql_execute')) {
    function abdoun_mysql_execute($sql, $params = null)
    {
        $link = abdoun_mysql_link();
        if (!$link) {
            return false;
        }
        $sql = abdoun_mysql_fix_identifiers($sql);
        if (!is_array($params) || !$params) {
            return @mysqli_query($link, $sql);
        }

        return @mysqli_execute_query($link, $sql, array_values($params));
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }

        return mysqli_fetch_array($result, $result_type);
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }

        return mysqli_fetch_assoc($result);
    }
}

if (!function_exists('mysql_fetch_row')) {
    function mysql_fetch_row($result)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }

        return mysqli_fetch_row($result);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result)
    {
        if (!$result instanceof mysqli_result) {
            return 0;
        }

        return mysqli_num_rows($result);
    }
}

if (!function_exists('mysql_affected_rows')) {
    function mysql_affected_rows($link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? mysqli_affected_rows($link) : 0;
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id($link = null)
    {
        $link = abdoun_mysql_link($link);

        return $link ? mysqli_insert_id($link) : 0;
    }
}

if (!function_exists('mysql_field_name')) {
    function mysql_field_name($result, $field_index)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }
        $field = mysqli_fetch_field_direct($result, (int) $field_index);

        return $field ? $field->name : false;
    }
}

if (!function_exists('mysql_field_type')) {
    function mysql_field_type($result, $field_index)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }
        $field = mysqli_fetch_field_direct($result, (int) $field_index);
        if (!$field) {
            return false;
        }

        $types = array(
            MYSQLI_TYPE_TINY => 'int', MYSQLI_TYPE_SHORT => 'int',
            MYSQLI_TYPE_LONG => 'int', MYSQLI_TYPE_LONGLONG => 'int',
            MYSQLI_TYPE_INT24 => 'int', MYSQLI_TYPE_YEAR => 'int',
            MYSQLI_TYPE_FLOAT => 'real', MYSQLI_TYPE_DOUBLE => 'real',
            MYSQLI_TYPE_DECIMAL => 'real', MYSQLI_TYPE_NEWDECIMAL => 'real',
            MYSQLI_TYPE_STRING => 'string', MYSQLI_TYPE_VAR_STRING => 'string',
            MYSQLI_TYPE_CHAR => 'string', MYSQLI_TYPE_BLOB => 'blob',
            MYSQLI_TYPE_TINY_BLOB => 'blob', MYSQLI_TYPE_MEDIUM_BLOB => 'blob',
            MYSQLI_TYPE_LONG_BLOB => 'blob', MYSQLI_TYPE_DATE => 'date',
            MYSQLI_TYPE_DATETIME => 'datetime', MYSQLI_TYPE_TIMESTAMP => 'timestamp',
            MYSQLI_TYPE_TIME => 'time', MYSQLI_TYPE_NULL => 'null',
        );

        return isset($types[$field->type]) ? $types[$field->type] : 'string';
    }
}

if (!function_exists('mysql_data_seek')) {
    function mysql_data_seek($result, $offset)
    {
        if (!$result instanceof mysqli_result) {
            return false;
        }

        return mysqli_data_seek($result, (int) $offset);
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result)
    {
        if ($result instanceof mysqli_result) {
            mysqli_free_result($result);
        }

        return true;
    }
}

if (!function_exists('mysql_close')) {
    function mysql_close($link = null)
    {
        $link = abdoun_mysql_link($link);
        if (!$link) {
            return false;
        }
        $closed = @mysqli_close($link);
        if (isset($GLOBALS['abdoun_mysql_default_link'])
            && $GLOBALS['abdoun_mysql_default_link'] === $link
        ) {
            unset($GLOBALS['abdoun_mysql_default_link']);
        }

        return $closed;
    }
}

/* ------------------------------------------------------------------------- *
 * mcrypt -> openssl (RIJNDAEL_256 is not available in OpenSSL, so this is a
 * best-effort equivalent using AES-256; the legacy crypt helper in this
 * project does not persist any data, but the shim prevents a fatal error when
 * the class is instantiated by the module loader).
 * ------------------------------------------------------------------------- */
if (!defined('MCRYPT_RIJNDAEL_256')) {
    define('MCRYPT_RIJNDAEL_256', 'rijndael-256');
}
if (!defined('MCRYPT_RIJNDAEL_128')) {
    define('MCRYPT_RIJNDAEL_128', 'rijndael-128');
}
if (!defined('MCRYPT_MODE_ECB')) {
    define('MCRYPT_MODE_ECB', 'ecb');
}
if (!defined('MCRYPT_MODE_CBC')) {
    define('MCRYPT_MODE_CBC', 'cbc');
}
if (!defined('MCRYPT_RAND')) {
    define('MCRYPT_RAND', 1);
}

if (!function_exists('mcrypt_get_iv_size')) {
    function mcrypt_get_iv_size($cipher, $mode)
    {
        return $cipher === MCRYPT_RIJNDAEL_256 ? 32 : 16;
    }
}

if (!function_exists('mcrypt_create_iv')) {
    function mcrypt_create_iv($size, $source = MCRYPT_RAND)
    {
        return random_bytes(max(1, (int) $size));
    }
}

if (!function_exists('mcrypt_encrypt')) {
    function mcrypt_encrypt($cipher, $key, $data, $mode, $iv = null)
    {
        $key = str_pad((string) $key, 32, "\0");
        $opensslCipher = 'aes-256-' . ($mode === MCRYPT_MODE_ECB ? 'ecb' : 'cbc');
        $iv = $mode === MCRYPT_MODE_ECB
            ? ''
            : substr((string) $iv . str_repeat("\0", 16), 0, 16);

        return openssl_encrypt((string) $data, $opensslCipher, $key, OPENSSL_RAW_DATA, $iv);
    }
}

if (!function_exists('mcrypt_decrypt')) {
    function mcrypt_decrypt($cipher, $key, $data, $mode, $iv = null)
    {
        $key = str_pad((string) $key, 32, "\0");
        $opensslCipher = 'aes-256-' . ($mode === MCRYPT_MODE_ECB ? 'ecb' : 'cbc');
        $iv = $mode === MCRYPT_MODE_ECB
            ? ''
            : substr((string) $iv . str_repeat("\0", 16), 0, 16);

        $plain = openssl_decrypt((string) $data, $opensslCipher, $key, OPENSSL_RAW_DATA, $iv);

        // mcrypt returned NUL-padded plaintext; keep that behaviour.
        return $plain === false ? false : rtrim($plain, "\0");
    }
}

/* ------------------------------------------------------------------------- *
 * Other removed PHP 5 functions
 * ------------------------------------------------------------------------- */
if (!function_exists('ereg')) {
    function ereg($pattern, $string)
    {
        $pattern = str_replace('/', '\\/', (string) $pattern);

        return @preg_match('/' . $pattern . '/', (string) $string) === 1;
    }
}

if (!function_exists('eregi')) {
    function eregi($pattern, $string)
    {
        $pattern = str_replace('/', '\\/', (string) $pattern);

        return @preg_match('/' . $pattern . '/i', (string) $string) === 1;
    }
}

if (!function_exists('each')) {
    function each(&$array)
    {
        if (!is_array($array)) {
            return false;
        }
        $key = key($array);
        if ($key === null) {
            return false;
        }
        $value = current($array);
        next($array);

        return array(1 => $value, 'value' => $value, 0 => $key, 'key' => $key);
    }
}

if (!function_exists('get_magic_quotes_gpc')) {
    function get_magic_quotes_gpc()
    {
        return false;
    }
}

if (!function_exists('get_magic_quotes_runtime')) {
    function get_magic_quotes_runtime()
    {
        return false;
    }
}
