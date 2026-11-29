<?php
if(!defined('_PHP_DOT_PRO') || _PHP_DOT_PRO!='ebdbf06090f7fcd532551060tfb9a5543'){exit;}
class validate
{
    static function verify($field_name,$type,$error="")

    {
    	switch ($type)
    	{ 
    	case "empty":
    	if(empty($field_name) || preg_match('/^ +/',$field_name))
    		{
    		    if(!empty($error) && !preg_match('/^ +/',$error)){print($error."<br /><a href='javascript:history.go(-1);'>للخلف</a>");}
    			return false;
    		}
    		else
    		{
    		  	return true;
    		}
        	break;
    	case "string":
    		if(is_string($field_name))
    		{
    		    if(!empty($error) && !preg_match('/^ +/',$error)){print($error."<br /><a href='javascript:history.go(-1);'>للخلف</a>");}
    			return false;
    		}
    		else
    		{
    		  	return true;
    		}
        	break;
    	case "digit":
    	if(is_numeric($field_name))
    		{
    		    if(!empty($error) && !preg_match('/^ +/',$error)){print($error."<br /><a href='javascript:history.go(-1);'>للخلف</a>");}
    			return false;
    		}
    		else
    		{
    		  	return true;
    		}
        	break;
    	case "email":
    	if (!preg_match('/^[^@]{1,64}@[^@]{1,255}$/', $field_name))
    	{
    	if(!empty($error) && !preg_match('/^ +/',$error)){print($error."<br /><a href='javascript:history.go(-1);'>للخلف</a>");}
    	return false;}
    	else
    	{
    	  return true;
    	}
    	    break;    
    default:
    		return true;
    	}
    }
}?>