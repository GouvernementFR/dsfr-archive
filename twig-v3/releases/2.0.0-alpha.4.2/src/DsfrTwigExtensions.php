<?php

declare(strict_types=1);

namespace Dsfr\Twig;

use Dsfr\Twig\Config\DsfrConfig;
use Dsfr\Twig\Extension\DsfrConfigExtension;
use Dsfr\Twig\Extension\HtmlForwardAttrsExtension;
use Dsfr\Twig\Extension\HtmlPickAttrsExtension;
use Dsfr\Twig\Extension\SlotListExtension;
use Dsfr\Twig\Translation\TranslationExtension;
use Twig\Environment;
use Twig\Extension\ExtensionInterface;

/**
 * Registers DSFR Twig helpers required by generated component templates.
 *
 * Consumers still need twig/html-extra for html_attr.
 */
final class DsfrTwigExtensions
{
    /**
     * @return list<ExtensionInterface>
     */
    public static function all(?DsfrConfig $config = null): array
    {
        $config ??= new DsfrConfig();

        return [
            new HtmlForwardAttrsExtension(),
            new HtmlPickAttrsExtension(),
            new DsfrConfigExtension($config),
            new SlotListExtension(),
            new TranslationExtension($config->getLanguage()),
        ];
    }

    public static function register(Environment $twig, ?DsfrConfig $config = null): void
    {
        foreach (self::all($config) as $extension) {
            $twig->addExtension($extension);
        }
    }
}
