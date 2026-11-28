-- Fix the RSS "link" content record (id 323).
-- The old relative target "rss.php?l=1" resolved back into the pretty URL
-- /1/323/link/content/0/RSS/rss.php?l=1 and caused an endless redirect loop.
-- A leading slash makes it resolve from the site root on every page.
UPDATE `content`
SET `body` = '/rss.php?l=1'
WHERE `id` = 323 AND `type` = 'link';
