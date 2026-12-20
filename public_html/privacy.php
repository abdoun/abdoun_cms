<?php
/**
 * Legacy URL for the privacy notice.
 *
 * The full notice lives in database-driven CMS pages (content id 14806 for
 * English, 14805 for Arabic), so this file only redirects old links/bookmarks
 * to the canonical URL for the requested language. Keep the target map in
 * privacy::url() in classes/block/privacy/privacy.php.
 */
define('_PHP_DOT_PRO', 'ebdbf06090f7fcd532551060tfb9a5543');
define('_INDEX_PAGE', basename(__FILE__));
require_once(dirname(__FILE__) . '/classes/block/privacy/privacy.php');

$l = '';
if(isset($_GET['l']) && $_GET['l'] !== '')
{
    $l = $_GET['l'];
}
elseif(isset($_POST['l']) && $_POST['l'] !== '')
{
    $l = $_POST['l'];
}

header('Location: ' . privacy::url($l), true, 302);
exit;
