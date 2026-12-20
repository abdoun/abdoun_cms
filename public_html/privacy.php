<?php
/**
 * Legacy URL for the privacy notice.
 *
 * The full notice is now a database-driven CMS page (content id 14806), so this
 * file only redirects old links and bookmarks to that canonical URL. Keep the
 * target in sync with privacy::url() in classes/block/privacy/privacy.php.
 */
$base = substr($_SERVER['SCRIPT_NAME'], 0, -strlen(basename(__FILE__)));
header('Location: ' . $base . '1/14806/body/content/0/Privacy_Notice/', true, 302);
exit;
