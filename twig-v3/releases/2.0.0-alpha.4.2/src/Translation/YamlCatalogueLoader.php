<?php

declare(strict_types=1);

namespace Dsfr\Twig\Translation;

/**
 * Reads the flat catalogues written by weave-twig-v3 (scripts/generate-dsfr-translations.js).
 *
 * Only supports that format: one `'key': 'value'` pair per entry, single-quoted,
 * `''` as the quote escape, line breaks folded as in YAML flow scalars.
 */
final class YamlCatalogueLoader
{
    private const ENTRY = "/'((?:[^']|'')*)'[ \\t]*:[ \\t]*'((?:[^']|'')*)'/u";

    /**
     * @return array<string, string>
     */
    public static function load(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }

        $content = file_get_contents($path);
        if ($content === false || preg_match_all(self::ENTRY, $content, $matches, PREG_SET_ORDER) === false) {
            return [];
        }

        $catalogue = [];
        foreach ($matches as [, $key, $value]) {
            $catalogue[self::unquote($key)] = self::unquote($value);
        }

        return $catalogue;
    }

    private static function unquote(string $scalar): string
    {
        $scalar = str_replace("\r\n", "\n", $scalar);
        $folded = preg_replace_callback(
            '/[ \t]*(?:\n[ \t]*)+/',
            static function (array $match): string {
                $breaks = substr_count($match[0], "\n");

                return $breaks === 1 ? ' ' : str_repeat("\n", $breaks - 1);
            },
            $scalar
        );

        return str_replace("''", "'", $folded ?? $scalar);
    }
}
