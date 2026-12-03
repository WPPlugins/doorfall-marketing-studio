<?php
defined('ABSPATH') || exit;

return array(
    'title' => 'Campaign Builder',
    'category' => 'getting-started',
    'description' => 'Create, customize, publish and manage marketing campaigns.',
    'keywords' => 'builder campaign editor draft publish update unpublish preview settings design validation status',
    'content' => <<<'HTML'

<h2>Using Campaign Builder</h2>

<p>Campaign Builder is the central workspace for creating
and editing your marketing campaigns.</p>

<p>Opening Campaign Builder without selecting an existing
campaign opens a new campaign editor. To edit a saved
campaign, select it from All Campaigns.</p>

<h2>Campaign Name</h2>

<p>Enter a descriptive internal name so you can identify
the campaign when managing multiple promotions.</p>

<p>Examples:</p>

<ul>
    <li>Christmas Weekend Promotion</li>
    <li>New Customer Discount</li>
</ul>

<h2>Campaign Type</h2>

<p>Select the marketing module that matches your objective.
Available campaign types depend on the modules enabled
in Marketing Studio.</p>



<h2>Campaign Settings</h2>

<table>
    <thead>
        <tr><th>Field</th><th>Description</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Campaign Name</td>
            <td>Identifies the campaign in administration.</td>
        </tr>
        <tr>
            <td>Headline</td>
            <td>The main visitor-facing message.</td>
        </tr>
        <tr>
            <td>Description</td>
            <td>Additional information about the promotion.</td>
        </tr>
        <tr>
            <td>Button Text</td>
            <td>The call-to-action label, where applicable.</td>
        </tr>
        <tr>
            <td>Button URL</td>
            <td>The destination opened when a visitor clicks the button.</td>
        </tr>
    </tbody>
</table>

<p>Additional settings appear depending on the selected
campaign type. Consult the individual module article
for detailed configuration instructions.</p>

<h2>Design Settings</h2>

<p>Customize the appearance of your campaign using the
available design controls. Depending on the campaign
type, these may include:</p>

<ul>
    <li>Background color.</li>
    <li>Text color.</li>
    <li>Button background and text colors.</li>
    <li>Module-specific themes and visual effects.</li>
    <li>Module-specific layout and appearance settings.</li>
</ul>

<h2>Live Campaign Preview</h2>

<p>The preview allows you to review the campaign appearance
while editing its settings.</p>

<p>Interactive previews help demonstrate game animations
and visual results without issuing real prizes.</p>

<div class="dfms-doc-note dfms-doc-info">
    <strong>Preview and public website</strong>
    <p>The preview is a design aid. The final appearance
    can vary depending on the available screen width,
    your WordPress theme and website environment.</p>
</div>

<h2>Campaign Check</h2>

<p>Campaign Check identifies missing or invalid settings
that must be corrected before publishing.</p>

<table>
    <thead>
        <tr><th>Status</th><th>Meaning</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Ready to publish</td>
            <td>The current draft has passed the available checks.</td>
        </tr>
        <tr>
            <td>Published</td>
            <td>The campaign is published and its current settings pass validation.</td>
        </tr>
        <tr>
            <td>Settings to complete</td>
            <td>One or more settings require attention.</td>
        </tr>
    </tbody>
</table>

<h2>Saving and Publishing</h2>

<h3>Save Draft</h3>

<p>Save your campaign configuration without making
the campaign publicly available.</p>

<h3>Publish</h3>

<p>Validate and publish the campaign. Its public
availability depends on the module, display settings,
schedule and other applicable requirements.</p>

<h3>Update</h3>

<p>Save changes to an existing published campaign.
Review the updated campaign on your public website.</p>

<h3>Unpublish</h3>

<p>Remove a campaign from public availability without
deleting its saved configuration.</p>

<h2>Managing Existing Campaigns</h2>

<p>Use All Campaigns to locate and open saved campaigns.</p>



<p>To launch a separate promotion with independent
participation records, create a new campaign.</p>

<h2>Recommended Publishing Checklist</h2>

<ul>
    <li>Campaign name, headline and description are correct.</li>
    <li>Destination URLs are valid.</li>
    <li>Display location and frequency are appropriate.</li>
    <li>Design is readable on desktop and mobile.</li>
    <li>Campaign dates and website timezone are correct.</li>
    <li>Prize and discount settings are correct, where applicable.</li>
    <li>Email delivery works, where required.</li>
    <li>Campaign Check reports no outstanding warnings.</li>
</ul>

HTML
);
