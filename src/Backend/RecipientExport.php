<?php

declare(strict_types=1);

/*
 * Newsletter export – CSV export button for newsletter recipients.
 *
 * @author    John Brand, http://www.brandbrilliance.co.za
 * @author    Lionel Maccaud
 * @author    fritzmg
 * @author    Ingolf Steinhardt <info@e-spin.de>
 * @license   LGPL-3.0-or-later
 */

namespace PreissWa\NewsletterExportBundle\Backend;

use Contao\CoreBundle\Exception\AccessDeniedException;
use Contao\CoreBundle\Exception\ResponseException;
use Contao\DataContainer;
use Contao\NewsletterBundle\Security\ContaoNewsletterPermissions;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

/**
 * Exports the recipients of a newsletter channel as CSV file.
 */
class RecipientExport
{
    private const DELIMITER = ';';

    public function __construct(
        private readonly Connection $connection,
        private readonly Security $security,
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * BE_MOD "key" callback, called by Contao\Backend::getBackendModule().
     */
    public function exportRecipients(DataContainer|null $dc = null): string
    {
        $request = $this->requestStack->getCurrentRequest();

        if ('export' !== $request?->query->get('key')) {
            return '';
        }

        $channelId = (int) $request->query->get('id');

        if ($channelId < 1) {
            throw new AccessDeniedException('Missing newsletter channel ID.');
        }

        if (
            !$this->security->isGranted(ContaoNewsletterPermissions::USER_CAN_ACCESS_MODULE)
            || !$this->security->isGranted(ContaoNewsletterPermissions::USER_CAN_EDIT_CHANNEL, $channelId)
        ) {
            throw new AccessDeniedException(\sprintf('Not enough permissions to export the recipients of newsletter channel ID %d.', $channelId));
        }

        $rows = $this->connection->fetchAllAssociative(
            'SELECT m.firstname, m.lastname, m.gender, r.email, r.active
               FROM tl_newsletter_recipients AS r
               LEFT JOIN tl_member AS m ON m.email = r.email
              WHERE r.pid = ?
              ORDER BY r.email ASC',
            [$channelId],
        );

        $handle = fopen('php://temp', 'r+');

        // UTF-8 BOM, so Excel detects the encoding (umlauts) correctly
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, ['Firstname', 'Lastname', 'Gender', 'E-mail', 'Active'], self::DELIMITER, '"', '\\');

        foreach ($rows as $row) {
            fputcsv($handle, array_map($this->sanitizeCell(...), [
                $row['firstname'],
                $row['lastname'],
                $row['gender'],
                $row['email'],
                $row['active'],
            ]), self::DELIMITER, '"', '\\');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        $filename = 'newsletter_recipients_export_'.$channelId.'_'.date('Y-m-d_Hi').'.csv';

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', $response->headers->makeDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $filename));
        $response->headers->set('Cache-Control', 'no-store, private');

        throw new ResponseException($response);
    }

    /**
     * Prevents CSV/formula injection when the file is opened in a spreadsheet application.
     */
    private function sanitizeCell(mixed $value): string
    {
        $value = (string) $value;

        if ('' !== $value && \in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
