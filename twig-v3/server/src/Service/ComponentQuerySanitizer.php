<?php

declare(strict_types=1);

namespace App\Service;

final class ComponentQuerySanitizer
{
    public function sanitize(array $args): array
    {
        // Decode JSON-encoded arrays/objects sent as URL query param strings by Storybook
        array_walk($args, function (&$v) {
            if (is_string($v) && ((str_starts_with($v, '[') && str_ends_with($v, ']')) || (str_starts_with($v, '{') && str_ends_with($v, '}')))) {
                $decoded = json_decode($v, true);
                if ($decoded !== null && json_last_error() === JSON_ERROR_NONE) {
                    $v = $decoded;
                }
            }
        });

        array_walk_recursive($args, function (&$v) {
            if (!is_string($v)) {
                return;
            }

            $lower = strtolower($v);
            if ($lower === 'true' || $lower === 'false') {
                $v = $lower === 'true';

                return;
            }

            if (preg_match('/^-?\d+$/', $v) === 1) {
                $v = (int) $v;
            }
        });

        return $args;
    }
}
