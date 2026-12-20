<?php
if(!defined('_PHP_DOT_PRO') || _PHP_DOT_PRO!='ebdbf06090f7fcd532551060tfb9a5543'){exit;}
class perm
{
    /**
     * Verify the session credentials against the stored hash. Supports both
     * bcrypt and legacy MD5 hashes without storing the password hash in SQL.
     */
    private static function authenticated_account()
    {
        if(empty($_SESSION['user']) || empty($_SESSION['pass']))
        {
            return false;
        }
        $account = auth::account($_SESSION['user']);
        if(!$account || !auth::verify($_SESSION['pass'], $account['pass']))
        {
            return false;
        }
        return $account;
    }
    static function check_login($perm=array('manager'))

    {
        $account = self::authenticated_account();
        return ($account && in_array($account['perm'], $perm));
    }
    function check_session($perm=array('manager'))
    {
        $account = self::authenticated_account();
        if(!$account || !in_array($account['perm'],$perm))
        {
            goto_('index.php?abdoun=login','عذراً عليك تسجيل الدخول');
            exit();
        }
    }
    static function get_id_user()

    {
        $account = self::authenticated_account();
        return ($account && $account['id']!=='') ? $account['id'] : false;
    }
    static function get_name_user($id)

    {
        $re=mysql_fetch_array(mysql_query("select user from users where id='$id'"));
        if($re['user']=='')
        {
            return false;
        }    
        else
        {
            return $re['user'];
        }    
    }
    static function get_perm_user($id)

    {
        if($id===false)
        {
            return false;
        }
        $re=mysql_fetch_array(mysql_query("select perm from users where id='$id'"));
        if($re['perm']=='')
        {
            return false;
        }    
        else
        {
            return $re['perm'];
        }
        return false;
    }
    function get_user($id)
    {
        $res=mysql_fetch_array(mysql_query("select user from uers where id=$id"));
        return $res[user];
    }
    function alert($msg)
    {
    	if($msg!="")
    	 {
    	 	?><script type="text/javascript"><?php
    		print("alert('".$msg."');");
    		?></script><?php
    	 }
    }
}?>