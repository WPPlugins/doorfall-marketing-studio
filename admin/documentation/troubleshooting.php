<?php
defined('ABSPATH') || exit;
return array(
 'title' => 'Troubleshooting',
 'description' => 'Troubleshooting',
 'keywords' => '',
 'content' => <<<'HTML'
<h2>Campaign not appearing</h2><p>Check that the module is enabled, the campaign is published, and its display settings match the page. Clear any page cache and check in a private browser window. Announcement bars require a theme that calls wp_body_open().</p><h2>Countdown expired</h2><p>Check the end date, site time zone and expiration setting.</p><h2>Need help?</h2><p>Use the plugin support forum on WordPress.org.</p>
HTML
);
