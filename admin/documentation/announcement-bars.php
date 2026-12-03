<?php
defined('ABSPATH') || exit;

return array(
    'title' => 'Announcement Bars',
    'category' => 'free-modules',
    'description' => 'Display promotional announcements across your website.',
    'keywords' => 'announcement bar banner notification top bottom dismiss close shipping promotion',
    'content' => <<<'HTML'

<h2>Announcement Bars</h2>

<p>Announcement Bars display important messages in a
horizontal banner without opening a popup window.</p>

<p>They are suitable for shipping announcements,
seasonal promotions, store updates and links to
important information.</p>

<h2>Creating an Announcement Bar</h2>

<ol>
    <li>Enable Announcement Bars from the dashboard.</li>
    <li>Open Campaign Builder.</li>
    <li>Select Announcement Bars.</li>
    <li>Enter the campaign name, headline and description.</li>
    <li>Configure an optional call-to-action button.</li>
    <li>Choose the position and display settings.</li>
    <li>Customize the colors.</li>
    <li>Review Campaign Check and publish the campaign.</li>
</ol>

<h2>Bar Content</h2>

<p>The headline and description contain your main
announcement. A call-to-action button is optional.</p>

<div class="dfms-doc-note dfms-doc-info">
    <strong>Optional button</strong>
    <p>To include a button, provide both button text
    and a valid HTTP or HTTPS URL. Leave both fields
    empty for an announcement without a button.</p>
</div>

<h2>Bar Position</h2>

<table>
    <thead>
        <tr><th>Position</th><th>Description</th></tr>
    </thead>
    <tbody>
        <tr><td>Top</td><td>Displays the announcement at the top of the website.</td></tr>
        <tr><td>Bottom</td><td>Displays the announcement in the bottom position.</td></tr>
    </tbody>
</table>

<h2>Website Location</h2>

<table>
    <tbody>
        <tr><th>Entire website</th><td>Displays the bar across eligible website pages.</td></tr>
        <tr><th>Homepage only</th><td>Restricts display to the website homepage.</td></tr>
    </tbody>
</table>

<h2>Close Button and Dismissal</h2>

<p>Enable the close button if visitors should be allowed
to dismiss the announcement.</p>

<table>
    <thead>
        <tr><th>Dismissal setting</th><th>Behavior</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Session</td>
            <td>Remembers dismissal during the browser session.</td>
        </tr>
        <tr>
            <td>Next page</td>
            <td>Allows the announcement to appear again on the next eligible page load.</td>
        </tr>
    </tbody>
</table>

<p>Disable the close button when the announcement
should remain visible.</p>

<h2>Design Settings</h2>

<ul>
    <li>Background color controls the banner background.</li>
    <li>Text color controls the announcement text.</li>
    <li>Button background controls the call-to-action button.</li>
    <li>Button text color controls the button label.</li>
</ul>

<p>Keep announcement text concise so the banner
remains readable on smaller screens.</p>

<h2>Example Campaign: Free Shipping</h2>

<table>
    <tbody>
        <tr><th>Campaign name</th><td>Free Shipping Weekend</td></tr>
        <tr><th>Headline</th><td>Free Shipping This Weekend!</td></tr>
        <tr><th>Description</th><td>Available on eligible orders.</td></tr>
        <tr><th>Button text</th><td>Shop Now</td></tr>
        <tr><th>Button URL</th><td>Enter your actual shop URL.</td></tr>
        <tr><th>Position</th><td>Top</td></tr>
        <tr><th>Location</th><td>Entire website</td></tr>
        <tr><th>Close button</th><td>Enabled</td></tr>
    </tbody>
</table>

<div class="dfms-doc-note dfms-doc-warning">
    <strong>Promotional conditions</strong>
    <p>An Announcement Bar communicates an offer.
    It does not configure shipping methods, product
    prices or WooCommerce discounts automatically.</p>
</div>

<h2>Troubleshooting</h2>

<h3>The announcement is not visible</h3>

<ul>
    <li>Check that the module is enabled.</li>
    <li>Check that the campaign is published.</li>
    <li>Verify the selected website location.</li>
    <li>Check whether the bar was previously dismissed.</li>
    <li>Try a private browser window.</li>
    <li>Clear relevant website caches.</li>
    <li>Verify that your theme supports wp_body_open().</li>
</ul>

<h3>The announcement overlaps website content</h3>

<p>Check the selected position and inspect the website
on desktop and mobile. Theme-specific fixed headers
or other notification plugins can affect positioning.</p>

<h2>Related Documentation</h2>

<p>Campaign Builder, Countdown Timers and Troubleshooting.</p>

HTML
);
