<?php

declare(strict_types=1);

namespace Dsfr\Twig\Extension;

use Dsfr\Twig\Config\DsfrConfig;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Provides useDSFRConfig(), the Twig counterpart of the JavaScript frameworks helper.
 */
final class DsfrConfigExtension extends AbstractExtension
{
    private DsfrConfig $config;

    public function __construct(?DsfrConfig $config = null)
    {
        $this->config = $config ?? new DsfrConfig();
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('useDSFRConfig', [$this, 'useDSFRConfig']),
        ];
    }

    public function useDSFRConfig(): array
    {
        return [
            'config' => $this->config->getConfig(),
        ];
    }
}
