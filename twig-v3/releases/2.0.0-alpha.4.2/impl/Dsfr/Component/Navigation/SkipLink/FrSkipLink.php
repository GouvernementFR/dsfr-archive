<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\SkipLink;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSkipLink',
    template: 'Dsfr/Component/Navigation/SkipLink/fr-skip-link.html.twig',
  ),
]
final class FrSkipLink
{
  public ?array $links = null;
}
