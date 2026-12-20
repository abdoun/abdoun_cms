<?php
if(!defined('_PHP_DOT_PRO') || _PHP_DOT_PRO!='ebdbf06090f7fcd532551060tfb9a5543'){exit;}
/**
 * Password hashing helper for the admin area.
 *
 * New and changed passwords are stored as bcrypt hashes. Hashes created by the
 * legacy MD5 scheme are still accepted so existing installations keep working;
 * they are transparently upgraded to bcrypt on the next successful login or
 * password change.
 *
 * The plaintext password is never written to the database by this helper.
 */
class auth
{
    const ALGO = PASSWORD_BCRYPT;

    /** Hash a plaintext password with bcrypt. */
    public static function hash($plain)
    {
        return password_hash((string)$plain, self::ALGO);
    }

    /** True for a legacy 32-character hexadecimal MD5 hash. */
    public static function is_legacy($stored)
    {
        return is_string($stored) && preg_match('/^[a-f0-9]{32}$/i', $stored) === 1;
    }

    /**
     * Verify a plaintext password against either a bcrypt or a legacy MD5 hash.
     * password_verify() simply returns false for non-bcrypt input, so the MD5
     * fallback is only needed for the legacy format.
     */
    public static function verify($plain, $stored)
    {
        if(!is_string($stored) || $stored === '')
        {
            return false;
        }
        if(password_verify((string)$plain, $stored))
        {
            return true;
        }
        if(self::is_legacy($stored))
        {
            return hash_equals($stored, md5((string)$plain));
        }
        return false;
    }

    /** True when the stored hash should be re-written as bcrypt. */
    public static function needs_upgrade($stored)
    {
        if(self::is_legacy($stored))
        {
            return true;
        }
        return password_needs_rehash((string)$stored, self::ALGO);
    }

    /** Fetch a user record (including the stored hash) by username. */
    public static function account($user)
    {
        if(empty($user))
        {
            return false;
        }
        $result = abdoun_mysql_execute("select id,user,pass,perm,enabled from users where user=? limit 1", array($user));
        if(!$result)
        {
            return false;
        }
        $row = mysql_fetch_assoc($result);
        return is_array($row) ? $row : false;
    }

    /** Replace a stored hash (bcrypt or legacy MD5) with a bcrypt hash. */
    public static function upgrade($user, $plain)
    {
        if(empty($user))
        {
            return false;
        }
        $result = abdoun_mysql_execute("update users set pass=? where user=? limit 1", array(self::hash($plain), $user));
        return (bool)$result;
    }

    /**
     * Authenticate an enabled user. On success a legacy/MD5 hash is upgraded
     * to bcrypt before the session is created.
     */
    public static function login($user, $plain)
    {
        $row = self::account($user);
        if(!$row || $row['enabled'] != 2)
        {
            return false;
        }
        if(!self::verify($plain, $row['pass']))
        {
            return false;
        }
        if(self::needs_upgrade($row['pass']))
        {
            self::upgrade($user, $plain);
        }
        return true;
    }
}
?>
