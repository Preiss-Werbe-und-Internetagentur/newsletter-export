<?php

declare(strict_types=1);

/*
 * Newsletter export – CSV export button for newsletter recipients.
 *
 * @author    Lionel Maccaud
 * @license   LGPL-3.0-or-later
 */

namespace PreissWa\NewsletterExportBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Contao\NewsletterBundle\ContaoNewsletterBundle;
use PreissWa\NewsletterExportBundle\PreissWaNewsletterExportBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(PreissWaNewsletterExportBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class, ContaoNewsletterBundle::class]),
        ];
    }
}
