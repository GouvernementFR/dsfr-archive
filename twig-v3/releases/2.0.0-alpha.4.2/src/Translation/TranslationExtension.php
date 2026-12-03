<?php

declare(strict_types=1);

namespace Dsfr\Twig\Translation;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Standalone `trans` filter reading the DSFR translation catalogues.
 *
 * Kept outside Extension/ on purpose: Symfony applications already provide `trans`
 * through their translator and load translations/dsfr.*.yaml themselves.
 */
final class TranslationExtension extends AbstractExtension
{
    private string $directory;

    /** @var array<string, array<string, string>> */
    private array $catalogues = [];

    public function __construct(
        private readonly string $locale = 'fr',
        private readonly string $fallbackLocale = 'fr',
        ?string $directory = null,
    ) {
        $this->directory = $directory ?? dirname(__DIR__, 2) . '/translations';
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('trans', [$this, 'trans']),
        ];
    }

    public function trans(
        string|\Stringable|null $message,
        array $parameters = [],
        ?string $domain = null,
        ?string $locale = null,
    ): string {
        $id = (string) $message;
        $domain ??= 'messages';

        $translated = $this->catalogue($domain, $locale ?? $this->locale)[$id]
            ?? $this->catalogue($domain, $this->fallbackLocale)[$id]
            ?? $id;

        return strtr($translated, $parameters);
    }

    /**
     * @return array<string, string>
     */
    private function catalogue(string $domain, string $locale): array
    {
        $key = $domain . '.' . $locale;

        return $this->catalogues[$key] ??= YamlCatalogueLoader::load(
            sprintf('%s/%s.%s.yaml', $this->directory, $domain, $locale)
        );
    }
}
