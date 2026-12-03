<?php
defined('ABSPATH') || exit;

return array(
    'title' => 'Countdown Timers',
    'category' => 'free-modules',
    'description' => 'Create promotional banners with a live countdown and expiration behavior.',
    'keywords' => 'countdown timer deadline expiration expiry urgency time date days hours minutes seconds sale banner',
    'content' => <<<'HTML'

<h2>Countdown Timers</h2>

<p>The Countdown Timers module displays a promotional
banner with a live countdown toward a configured
deadline.</p>

<p>Use countdown campaigns for product launches,
limited-time offers, seasonal promotions and
upcoming events.</p>

<h2>Creating a Countdown Timer</h2>

<ol>
    <li>Enable Countdown Timers from the dashboard.</li>
    <li>Open Campaign Builder.</li>
    <li>Select Countdown Timers.</li>
    <li>Enter the campaign name, headline and description.</li>
    <li>Configure an optional call-to-action button.</li>
    <li>Choose the Countdown End Date.</li>
    <li>Select the expiration behavior.</li>
    <li>Customize the banner colors.</li>
    <li>Review the Live Campaign Preview.</li>
    <li>Publish the campaign.</li>
</ol>

<h2>Countdown End Date</h2>

<p>Choose the exact date and time when the countdown
should reach zero.</p>

<p>The configured date uses the WordPress website
timezone, which can be reviewed under WordPress
Settings &rarr; General.</p>

<div class="dfms-doc-note dfms-doc-info">
    <strong>Website timezone</strong>
    <p>Verify your WordPress timezone before publishing
    a time-sensitive promotion. The countdown targets
    the same deadline for visitors in different timezones.</p>
</div>

<h2>Countdown Display</h2>

<p>The public banner displays four countdown units:</p>

<ul>
    <li>Days</li>
    <li>Hours</li>
    <li>Minutes</li>
    <li>Seconds</li>
</ul>

<p>The countdown updates automatically every second
while the campaign is active.</p>

<p>On desktop, the banner uses a horizontal layout.
On smaller screens, the content adapts to the
available width while retaining the countdown units.</p>

<h2>When Countdown Expires</h2>

<table>
    <thead>
        <tr><th>Option</th><th>Behavior</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Hide Campaign</td>
            <td>Removes the countdown banner when the deadline is reached.</td>
        </tr>
        <tr>
            <td>Show Expired Message</td>
            <td>Replaces the active countdown content with the configured expiration message.</td>
        </tr>
        <tr>
            <td>Keep Countdown Visible</td>
            <td>Retains the banner with all countdown units at zero.</td>
        </tr>
    </tbody>
</table>

<h3>Expired Message</h3>

<p>Enter the message visitors should see when the
Show Expired Message option is selected.</p>

<p>Example: This offer has ended.</p>

<p>The expiration message supports up to 200 characters.</p>

<h2>Automatic Expiration</h2>

<p>The banner changes to its configured expiration
behavior when the deadline is reached, without
requiring a page refresh.</p>

<p>Countdown expiration does not automatically change
the saved campaign status from Published to Draft.</p>

<div class="dfms-doc-note dfms-doc-warning">
    <strong>Countdowns and actual offers</strong>
    <p>A countdown communicates a promotional deadline.
    It does not automatically expire WooCommerce coupons,
    change product prices or end external promotions.
    Configure those deadlines separately.</p>
</div>

<h2>Example Campaign: Weekend Sale</h2>

<table>
    <tbody>
        <tr><th>Campaign name</th><td>Weekend Sale Countdown</td></tr>
        <tr><th>Headline</th><td>Weekend Sale Ends Soon!</td></tr>
        <tr><th>Description</th><td>Explore our limited-time offers.</td></tr>
        <tr><th>Button text</th><td>Shop Now</td></tr>
        <tr><th>Button URL</th><td>Enter your actual shop URL.</td></tr>
        <tr><th>End date</th><td>Choose the actual closing date and time.</td></tr>
        <tr><th>Expiration behavior</th><td>Hide Campaign</td></tr>
    </tbody>
</table>

<h2>Troubleshooting</h2>

<h3>The countdown does not appear</h3>

<ul>
    <li>Confirm Countdown Timers is enabled.</li>
    <li>Confirm the campaign is published.</li>
    <li>Check the configured deadline.</li>
    <li>Check the selected expiration behavior.</li>
    <li>Clear relevant website caches.</li>
    <li>Verify your theme supports wp_body_open().</li>
</ul>

<h3>The countdown shows the wrong remaining time</h3>

<p>Verify the WordPress timezone, the configured
deadline and the visitor device clock.</p>

<h3>The countdown has reached zero but remains visible</h3>

<p>Check whether Keep Countdown Visible is selected.
Choose Hide Campaign if the banner should disappear
after the deadline.</p>

<h2>Related Documentation</h2>

<p>Campaign Builder, Announcement Bars,
WooCommerce Coupons and Troubleshooting.</p>

HTML
);
