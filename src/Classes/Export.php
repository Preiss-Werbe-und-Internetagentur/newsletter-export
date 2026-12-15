<?php

namespace PWI\ContaoNewsletterExportBundle\Classes;

use Contao\BackendUser;
use Contao\Config;
use Contao\CoreBundle\Exception\ResponseException;
use Contao\Database;
use Contao\Input;
use Contao\System;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Export
{

    public function run(): void
    {

        $arrExport = [];
        $strId = Input::get('id') ?: '';
        $arrValues = [];

        if ($strId) {
            $arrValues[] = $strId;
        }

        System::loadLanguageFile('tl_newsletter_recipients');

        $objRecipients = Database::getInstance()->prepare('SELECT * FROM tl_newsletter_recipients' . (!empty($arrValues) ? ' WHERE pid=?' : ''))->execute(...$arrValues);

        while ($objRecipients->next()) {

            $arrData = [];

            foreach ($objRecipients->row() as $strField => $strValue) {

                if (\in_array($strField, ['id', 'pid', 'tstamp'])) {
                    continue;
                }

                if ($strField == 'addedOn' && \is_numeric($strValue)) {
                    $strValue = \date(Config::get('datimFormat'), $strValue);
                }

                $strLabel = $GLOBALS['TL_LANG']['tl_newsletter_recipients'][$strField][0] ?? $strField;
                $arrData[$strLabel] = $strValue;
            }

            $arrExport[] = $arrData;
        }

        $objSpreadsheet = new Spreadsheet();
        $objSpreadsheet->getProperties()
            ->setTitle('Newsletter-Export')
            ->setCreator('Contao CMS')
            ->setLastModifiedBy((string) BackendUser::getInstance()->email);

        $objSheet = $objSpreadsheet->getActiveSheet();

        $numRows = 1;
        $arrFields = \array_keys(($arrExport[0] ?? []));

        foreach ($arrFields as $numCols => $strField) {
            $objSheet->setCellValueExplicit([$numCols + 1, $numRows], (string) $strField, DataType::TYPE_STRING);
        }

        $numRows++;
        foreach ($arrExport as $arrMember) {
            $numCols = 1;
            foreach ($arrMember as $strValue) {
                $objSheet->setCellValueExplicit([$numCols, $numRows], (string) $strValue, DataType::TYPE_STRING);
                $numCols++;
            }
            $numRows++;
        }

        $objCsv = new Csv($objSpreadsheet);
        $objCsv->setDelimiter(';');
        $objCsv->setEnclosure('"');
        $objCsv->setUseBOM(true);

        $strFilename = 'export-' . \date('Y_m_d_Hi') . '-' . \uniqid() . '.csv';

        $objResponse = new StreamedResponse(static function () use ($objCsv): void {
            $objCsv->save('php://output');
        });
        $objResponse->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $objResponse->headers->set('Content-Disposition', HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $strFilename));
        $objResponse->headers->set('Cache-Control', 'max-age=0');

        throw new ResponseException($objResponse);
    }
}