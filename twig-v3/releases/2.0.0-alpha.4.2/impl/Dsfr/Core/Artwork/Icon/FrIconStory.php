<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Icon;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrIconStory',
    template: 'Dsfr/Core/Artwork/Icon/fr-icon.stories.html.twig',
  ),
]
final class FrIconStory
{
  public string $icon;
  public ?string $fontWeight = null;
  public ?string $styleSize = null;
  public ?string $margin = null;
}
