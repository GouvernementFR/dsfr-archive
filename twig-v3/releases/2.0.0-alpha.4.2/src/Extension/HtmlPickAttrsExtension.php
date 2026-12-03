<?php

declare(strict_types=1);

namespace Dsfr\Twig\Extension;

use Dsfr\Twig\Support\AttrSource;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Safe attr/value picks from iteration items for html_attr and component prop binds.
 *
 * Twig evaluates hash values before calling html_attr, so missing item keys must be
 * read in PHP to avoid strict_variables errors.
 */
final class HtmlPickAttrsExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('html_pick_attr', [$this, 'htmlPickAttr']),
            new TwigFunction('html_pick_value', [$this, 'htmlPickValue']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function htmlPickAttr(mixed $source, string $name): array
    {
        if (!AttrSource::has($source, $name)) {
            return [];
        }

        return [$name => AttrSource::get($source, $name)];
    }

    public function htmlPickValue(mixed $source, string $name): mixed
    {
        if (!AttrSource::has($source, $name)) {
            return null;
        }

        return AttrSource::get($source, $name);
    }
}
