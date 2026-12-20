<?php
error_reporting(0);
session_start();
header('Content-Type: text/html; charset=utf-8');
define('_PHP_DOT_PRO','ebdbf06090f7fcd532551060tfb9a5543');
define('_INDEX_PAGE',basename(__FILE__));
include_once('../init_conf/config.inc.php');
/**
 * Standalone privacy policy page. Linked from the footer of every public page.
 * Language follows the explicit ?l= / POST value, then the consent-gated
 * abdoun_lang cookie, then the database default.
 */
$modules = inclusion::construct_classes_folder('classes/modules');

if(isset($_POST['l']) && $_POST['l'] !== '')
{
    $l = $_POST['l'];
}
elseif(isset($_GET['l']) && $_GET['l'] !== '')
{
    $l = $_GET['l'];
}
elseif(!empty($_COOKIE['abdoun_lang']))
{
    $l = $_COOKIE['abdoun_lang'];
}
else
{
    $l = '';
}

if($l !== '')
{
    $get_lang = $modules[mysql_db]->get_records_by_key('select * from languages where id=' . intval($l));
}
else
{
    $get_lang = $modules[mysql_db]->get_records_by_key("select * from languages where `default`=2 limit 1");
}

$shortcut = (!empty($get_lang['shortcut'][0]) && is_file('language/' . $get_lang['shortcut'][0] . '.php'))
    ? $get_lang['shortcut'][0]
    : 'en';
$l = !empty($get_lang['id'][0]) ? $get_lang['id'][0] : $l;
require_once('language/' . $shortcut . '.php');

$rtl = (defined('_DIR') && _DIR == 'rtl');
$dir = $rtl ? 'rtl' : 'ltr';
$home_url = 'index.php?l=' . rawurlencode($l);

function p_esc($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$sections = array(
    array(_PRIVACY_S1_T, _PRIVACY_S1_B),
    array(_PRIVACY_S2_T, _PRIVACY_S2_B),
    array(_PRIVACY_S3_T, _PRIVACY_S3_B),
    array(_PRIVACY_S4_T, _PRIVACY_S4_B),
    array(_PRIVACY_S5_T, _PRIVACY_S5_B),
    array(_PRIVACY_S6_T, _PRIVACY_S6_B),
    array(_PRIVACY_S7_T, _PRIVACY_S7_B),
    array(_PRIVACY_S8_T, _PRIVACY_S8_B),
);

$sections_html = '';
foreach($sections as $section)
{
    $sections_html .= '<section class="ab-policy-section"><h2>' . p_esc($section[0]) . '</h2>'
                    . '<p>' . p_esc($section[1]) . '</p></section>';
}

$withdraw_js = '<script type="text/javascript">' . "\n"
             . 'function abWithdrawConsent() {' . "\n"
             . '  var expired = "; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; SameSite=Lax";' . "\n"
             . '  document.cookie = "abdoun_lang=" + expired;' . "\n"
             . '  document.cookie = "abdoun_privacy=" + expired;' . "\n"
             . '  window.location.href = ' . json_encode($home_url) . ';' . "\n"
             . '}' . "\n"
             . '</script>' . "\n";

?><!DOCTYPE html>
<html lang="<?php echo p_esc($shortcut); ?>" dir="<?php echo $dir; ?>">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo p_esc(_PRIVACY_TITLE); ?></title>
<style type="text/css">
body{margin:0;padding:0;background:#f2f2f2;color:#222;font-family:Arial,Tahoma,sans-serif;font-size:15px;line-height:1.7;}
.ab-policy{max-width:860px;margin:28px auto;background:#fff;padding:26px 32px;border-radius:5px;box-shadow:0 4px 18px rgba(0,0,0,0.12);}
.ab-policy h1{margin:0 0 4px;font-size:26px;}
.ab-policy .ab-policy-updated{margin:0 0 12px;color:#777;font-size:13px;}
.ab-policy .ab-policy-note{margin:0 0 18px;padding:12px 14px;background:#fff6e5;border-<?php echo $rtl ? 'right' : 'left'; ?>:4px solid #d98600;border-radius:3px;color:#6b4b12;}
.ab-policy .ab-policy-warning{margin:0 0 22px;padding:12px 14px;background:#fdeaea;border-<?php echo $rtl ? 'right' : 'left'; ?>:4px solid #b00020;border-radius:3px;}
.ab-policy .ab-policy-warning strong{display:block;margin-bottom:4px;}
.ab-policy-section{margin:0 0 20px;}
.ab-policy-section h2{margin:0 0 6px;font-size:18px;color:#1d2b2a;}
.ab-policy-section p{margin:0;}
.ab-policy-links{margin-top:26px;padding-top:16px;border-top:1px solid #ddd;}
.ab-policy-links a,.ab-policy-links button{display:inline-block;margin:0 12px 8px 0;padding:0;border:0;background:none;color:#1d6f8a;font:inherit;font-weight:bold;text-decoration:underline;cursor:pointer;}
</style>
</head>
<body>
<main class="ab-policy">
    <h1><?php echo p_esc(_PRIVACY_TITLE); ?></h1>
    <p class="ab-policy-updated"><?php echo p_esc(_PRIVACY_UPDATED); ?></p>
    <p class="ab-policy-note"><?php echo p_esc(_PRIVACY_PLACEHOLDER_NOTE); ?></p>
    <div class="ab-policy-warning">
        <strong><?php echo p_esc(_PRIVACY_WARNING_TITLE); ?></strong>
        <?php echo p_esc(_PRIVACY_WARNING); ?>
    </div>
    <?php echo $sections_html; ?>
    <div class="ab-policy-links">
        <a href="<?php echo p_esc($home_url); ?>"><?php echo p_esc(_PRIVACY_HOME); ?></a>
        <a href="<?php echo p_esc(_IMPRINT_URL); ?>" target="_blank" rel="noopener noreferrer"><?php echo p_esc(_FOOTER_IMPRINT); ?></a>
        <button type="button" onclick="abWithdrawConsent()"><?php echo p_esc(_PRIVACY_WITHDRAW); ?></button>
    </div>
</main>
<?php echo $withdraw_js; ?>
</body>
</html>
<?php $modules[mysql_db]->close(); ?>
