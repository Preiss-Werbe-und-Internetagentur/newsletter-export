<?php

/*
 * Newsletter export – CSV export button for newsletter recipients.
 *
 * @author    John Brand, http://www.brandbrilliance.co.za
 * @author    Lionel Maccaud
 * @license   LGPL-3.0-or-later
 */

use PreissWa\NewsletterExportBundle\Backend\RecipientExport;

// Back end module callback: ?do=newsletter&table=tl_newsletter_recipients&id=…&key=export
$GLOBALS['BE_MOD']['content']['newsletter']['export'] = [RecipientExport::class, 'exportRecipients'];
