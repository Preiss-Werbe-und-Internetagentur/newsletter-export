<?php

/*
 * Newsletter export – CSV export button for newsletter recipients.
 *
 * @author    John Brand, http://www.brandbrilliance.co.za
 * @author    Lionel Maccaud
 * @license   LGPL-3.0-or-later
 */

// Global operation "CSV export" next to the core "CSV import" button.
// Appending (instead of array_insert, which no longer exists in Contao 5)
// works with both the 5.3 and the 5.7 global operations structure.
$GLOBALS['TL_DCA']['tl_newsletter_recipients']['list']['global_operations']['export'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_newsletter_recipients']['export'],
    'href' => 'key=export',
    'icon' => 'theme_export.svg',
    'class' => 'header_newsletter_export',
    // The response is a file download, so Turbo must not intercept the click
    'attributes' => 'data-turbo="false"',
    'prefetch' => false,
];
