<?php
defined('ABSPATH') || exit;

return array(
    'title' => 'Popups',
    'category' => 'free-modules',
    'description' => 'Create promotional popups with customizable display conditions.',
    'keywords' => 'popup modal promotion offer delay exit intent frequency button advertising',
    'content' => <<<'HTML'

<h2>Popups</h2>

<p>The Popups module allows you to display promotional
messages, special offers and important announcements
directly on your website.</p>

<h2>Creating a Popup</h2>

<ol>
    <li>Enable Popups from the Marketing Studio dashboard.</li>
    <li>Open Campaign Builder.</li>
    <li>Select Popups as the campaign type.</li>
    <li>Enter a campaign name, headline and description.</li>
    <li>Enter the button text and destination URL.</li>
    <li>Configure the display settings.</li>
    <li>Customize the campaign design.</li>
    <li>Review Campaign Check and click Publish.</li>
</ol>

<h2>Campaign Content</h2>

<table>
    <thead>
        <tr><th>Field</th><th>Description</th></tr>
    </thead>
    <tbody>
        <tr><td>Campaign Name</td><td>Internal campaign identification.</td></tr>
        <tr><td>Headline</td><td>The main promotional message.</td></tr>
        <tr><td>Description</td><td>Additional information about the offer.</td></tr>
        <tr><td>Button Text</td><td>The visitor-facing call to action.</td></tr>
        <tr><td>Button URL</td><td>A valid HTTP or HTTPS destination.</td></tr>
    </tbody>
</table>

<h2>Popup Triggers</h2>

<table>
    <thead>
        <tr><th>Trigger</th><th>Behavior</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>On Page Load</td>
            <td>Opens when an eligible page loads.</td>
        </tr>
        <tr>
            <td>Time Delay</td>
            <td>Opens after the configured delay of 1–120 seconds.</td>
        </tr>
        <tr>
            <td>Exit Intent</td>
            <td>Attempts to open when desktop visitors move their pointer toward leaving the page.</td>
        </tr>
    </tbody>
</table>

<div class="dfms-doc-note dfms-doc-info">
    <strong>Mobile visitors</strong>
    <p>Exit intent is a desktop-oriented trigger.
    Use page load or time delay when targeting mobile visitors.</p>
</div>

<h2>Display Frequency</h2>

<table>
    <thead>
        <tr><th>Frequency</th><th>Behavior</th></tr>
    </thead>
    <tbody>
        <tr><td>Every page load</td><td>The popup may appear on each eligible page load.</td></tr>
        <tr><td>Once per session</td><td>Limits repeated display during a browser session.</td></tr>
        <tr><td>Once per day</td><td>Limits display to approximately once every 24 hours.</td></tr>
        <tr><td>Once per week</td><td>Limits display to approximately once every seven days.</td></tr>
    </tbody>
</table>

<p>Frequency restrictions depend on browser storage.
Different browsers or cleared browser data may affect
whether a visitor sees the popup again.</p>

<h2>Design Settings</h2>

<p>Customize the background, text, button background
and button text colors. Review the Live Campaign Preview
to ensure sufficient contrast and readability.</p>

<h2>Example Campaign: Welcome Offer</h2>

<table>
    <tbody>
        <tr><th>Campaign name</th><td>New Customer Welcome</td></tr>
        <tr><th>Headline</th><td>Welcome to Our Store!</td></tr>
        <tr><th>Description</th><td>Discover our latest products and special offers.</td></tr>
        <tr><th>Button text</th><td>Explore the Store</td></tr>
        <tr><th>Button URL</th><td>Enter your actual shop URL.</td></tr>
        <tr><th>Trigger</th><td>Time Delay</td></tr>
        <tr><th>Delay</th><td>5 seconds</td></tr>
        <tr><th>Frequency</th><td>Once per session</td></tr>
    </tbody>
</table>

<h2>Troubleshooting</h2>

<h3>The popup does not appear</h3>

<ul>
    <li>Confirm the Popups module is enabled.</li>
    <li>Confirm the campaign is published.</li>
    <li>Check the selected trigger and display frequency.</li>
    <li>Try an eligible page in a private browser window.</li>
    <li>Clear relevant website and page caches.</li>
    <li>Check that your theme supports the standard WordPress footer hook.</li>
    <li>Check for JavaScript errors or plugin conflicts.</li>
</ul>

<h3>The popup appears too frequently</h3>

<p>Change its display frequency to once per session,
once per day or once per week.</p>

<h3>The button does not open the correct page</h3>

<p>Check the destination URL, update the campaign and
verify the link on your public website.</p>

<h2>Related Documentation</h2>

<p>Campaign Builder, WooCommerce Coupons,
Campaign Analytics and Troubleshooting.</p>

HTML
);
