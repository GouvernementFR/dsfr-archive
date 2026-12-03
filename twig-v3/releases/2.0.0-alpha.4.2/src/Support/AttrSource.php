<?php

declare(strict_types=1);

namespace Dsfr\Twig\Support;

use ArrayAccess;

/**
 * Safe key access for iteration items under Twig strict_variables.
 */
final class AttrSource
{
    public static function has(mixed $source, string $name): bool
    {
        if ($name === '') {
            return false;
        }

        if (is_array($source)) {
            return array_key_exists($name, $source);
        }

        if ($source instanceof ArrayAccess) {
            return $source->offsetExists($name);
        }

        if (is_object($source)) {
            return property_exists($source, $name);
        }

        return false;
    }

    public static function get(mixed $source, string $name): mixed
    {
        if (is_array($source)) {
            return $source[$name];
        }

        if ($source instanceof ArrayAccess) {
            return $source[$name];
        }

        return $source->$name;
    }
}
