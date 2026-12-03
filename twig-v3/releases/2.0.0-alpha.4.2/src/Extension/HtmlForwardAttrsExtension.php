<?php

declare(strict_types=1);

namespace Dsfr\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Prepares forwarded attr maps for html_attr.
 *
 * Non-HTML boolean attributes (e.g. data-fr-*) become the strings "true" / "false".
 */
final class HtmlForwardAttrsExtension extends AbstractExtension
{
    private const BOOLEAN_ATTRIBUTES = [
        'allowfullscreen',
        'async',
        'autofocus',
        'autoplay',
        'checked',
        'controls',
        'default',
        'defer',
        'disabled',
        'formnovalidate',
        'hidden',
        'inert',
        'ismap',
        'itemscope',
        'loop',
        'multiple',
        'muted',
        'nomodule',
        'novalidate',
        'open',
        'playsinline',
        'readonly',
        'required',
        'reversed',
        'selected',
    ];

    public function getFunctions(): array
    {
        return [
            new TwigFunction('html_forward_attrs', [$this, 'htmlForwardAttrs']),
        ];
    }

    public function htmlForwardAttrs(mixed $attrs): array
    {
        if (!is_iterable($attrs)) {
            return [];
        }

        $forwarded = [];

        foreach ($attrs as $name => $value) {
            if (is_string($name) && is_bool($value) && !in_array(strtolower($name), self::BOOLEAN_ATTRIBUTES, true)) {
                $value = $value ? 'true' : 'false';
            }

            $forwarded[$name] = $value;
        }

        return $forwarded;
    }
}
