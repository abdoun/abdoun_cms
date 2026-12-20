<?php error_reporting(0);
session_start();
header("Content-Type: text/html; charset=utf-8");
define('_PHP_DOT_PRO','ebdbf06090f7fcd532551060tfb9a5543');
//set_time_limit(600);
include_once('../init_conf/config.inc.php');
/** 
* @todo Construct modules class 
**/
$modules=inclusion::construct_classes_folder('classes/modules');
/**
* @todo inclusion block class 
**/
inclusion::include_classes_folder('classes/block');        
/**
* @todo clean All request data
**/
///////////////clean::clear_http();
//print($_GET['l']);
clean::clean_http_sub_arrays();
//print($_GET['l']);
//$modules[mysql_db]=new mysql_db();
/**
* @todo get the requested language or default language from db
**/
if(isset($_POST['l']) && $_POST['l']!=''){$l=$_POST['l'];}
elseif(isset($_GET['l']) && $_GET['l']!=''){$l=$_GET['l'];}
elseif(!empty($_COOKIE['abdoun_lang'])){$l=intval($_COOKIE['abdoun_lang']);}
else{$l='';}
if($l!="")
{
    $get_lang=$modules[mysql_db]->get_records_by_key("select * from languages where id=".$l);    
}
else
{
    $get_lang=$modules[mysql_db]->get_records_by_key("select * from languages where `default`=2 limit 1");
    $l=$get_lang['id'][0];
    $_GET['l']=$get_lang['id'][0];
}
// A consent-gated language cookie must feed the blocks just like ?l= does.
$_GET['l']=$l;
/**
* @todo read the template and fill in it
**/
//print(basename(__FILE__));
define('_INDEX_PAGE',basename(__FILE__));
define('_DEFAULT_TEMPLATE','http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'/template/springbre/'.$get_lang['shortcut'][0]);
$html=inclusion::get_include_file('template/springbre/'.$get_lang['shortcut'][0].'/tpl.html');
$html=str_replace('<rss_tag />','rss.php?l='.$l.'',$html);
$html=str_replace('<domain_tag />',$_SERVER['HTTP_HOST'],$html);
require_once("language/".$get_lang['shortcut'][0].".php");
//$html=str_replace('<javascript_tag />','<script type="text/javascript" src="js/scripts/javaScript.js"></script><script type="text/javascript" src="js/scripts/jscript.js"></script><script type="text/javascript" src="js/prototype.js"></script><script type="text/javascript" src="js/scriptaculous.js"></script><script type="text/javascript" src="js/lightview.js"></script><link rel="stylesheet" type="text/css" href="css/lightview.css" /><script src="js/scripts/jquery.js"></script>',$html);
$html=str_replace('<javascript_tag />','<script type="text/javascript" src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/scripts/javaScript.js"></script><script type="text/javascript" src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/scripts/jscript.js"></script><script src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/scripts/jquery.js"></script>',$html);
//$html=str_replace('<script_tag />','<script src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'template/springbre/'.$get_lang['shortcut'][0].'/script.js"></script>',$html);
if($_GET['type']=='image'){$html=str_replace('<javascript_proto />','<script type="text/javascript" src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/prototype.js"></script><script type="text/javascript" src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/scriptaculous.js"></script><script type="text/javascript" src="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'js/lightview.js"></script><link rel="stylesheet" type="text/css" href="http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'css/lightview.css" />',$html);}

$html=str_replace('<shortcut_tag />',$get_lang['shortcut'][0],$html);
//$html=str_replace('<javascript_tag />',js::script(),$html);
$html=str_replace('<header_tag />',header_menu::view($_GET[l]),$html);

$html=str_replace('<footer_tag />',footer_menu::view($_GET[l]),$html);
$html=str_replace('<marquee_tag />',marquee::view($_GET[l]),$html);
$html=str_replace('<cache_tage />',Allconstants::_CACHE,$html);
//define('_TITLE_PAGE',$get_lang['sitename'][0]);
//define('_KEYWORDS',$get_lang['keywords'][0]);
//define('_DESCRIPTION',$get_lang['description'][0]);
$html=str_replace('images','http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'template/springbre/'.$get_lang['shortcut'][0].'/images',$html);
$html=str_replace('style.','http://'.$_SERVER['HTTP_HOST'].substr($_SERVER['SCRIPT_NAME'],0,-strlen(basename(__FILE__))).'template/springbre/'.$get_lang['shortcut'][0].'/style.',$html);
$html=str_replace(array('style.css"','style.responsive.css"'),array('style.css?v=6"','style.responsive.css?v=6"'),$html);
$html=str_replace('<right_tag />',side_menu::view($_GET[l]),$html);
$html=str_replace('<body_tag />',page::view($_GET[l]),$html);
//$html=str_replace('<body_tag />','<script src="http://connect.facebook.net/en_US/all.js#xfbml=1"></script><fb:like-box border_color="#AAAAAA" header="true" href="https://www.facebook.com/RLC.Damas" show_faces="true" stream="true" width="720" height="1000"></fb:like-box>',$html);
$html=uri::get_text_uri($html);
$html=str_replace('<title_tag />',$get_lang['sitename'][0].' - '._TITLE_PAGE,$html);
$html=str_replace('<keywords_tag />',$get_lang['keywords'][0].' - '._KEYWORDS,$html);
$html=str_replace('<description_tag />',$get_lang['description'][0].' - '._DESCRIPTION,$html);
$modules[mysql_db]->close();
$html=str_replace('EQUIV','',$html);
$html=str_replace('refresh','',$html);
// Privacy notice / cookie consent modal. Injected last so the inline CSS/JS
// is not touched by the global "images" and "style." URL rewrites above.
$html=str_replace('<privacy_tag />',privacy::view(),$html);
echo($html);?>