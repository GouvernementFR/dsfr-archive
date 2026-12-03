<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\SkipLink;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSkipLinkStory',
    template: 'Dsfr/Component/Navigation/SkipLink/fr-skip-link.stories.html.twig',
  ),
]
final class FrSkipLinkStory
{
  public ?array $links = null;
}
