<?php

declare(strict_types=1);

namespace Dsfr\Twig\Config;

/**
 * DSFR runtime configuration exposed to templates through useDSFRConfig().
 *
 * Mirrors DEFAULT_DSFR_CONFIG from the JavaScript frameworks.
 */
final class DsfrConfig
{
    private array $config;

    public function __construct(
        ?string $theme = null,
        ?string $locale = null,
        ?string $iconPath = null,
        ?string $pictogramPath = null,
    ) {
        $this->config = [
            'theme' => $theme ?? 'light',
            'locale' => $locale ?? 'fr-FR',
            'artwork' => [
                'icon' => [
                    'path' => $iconPath ?? '/icons/',
                ],
                'pictogram' => [
                    'path' => $pictogramPath ?? '/pictograms/',
                ],
            ],
        ];
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function setConfig(array $newConfig): void
    {
        $this->config = array_replace_recursive($this->config, $newConfig);
    }

    /**
     * Reads a value with a dotted path, e.g. getConfigValue('artwork.icon.path').
     */
    public function getConfigValue(string $path, mixed $default = null): mixed
    {
        $value = $this->config;

        foreach (explode('.', $path) as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                return $default;
            }
            $value = $value[$key];
        }

        return $value;
    }

    /**
     * Language part of the locale ("fr-FR" gives "fr"), as used by translation catalogues.
     */
    public function getLanguage(): string
    {
        $locale = (string) $this->getConfigValue('locale', 'fr-FR');

        return strtolower(explode('-', str_replace('_', '-', $locale))[0]) ?: 'fr';
    }
}
