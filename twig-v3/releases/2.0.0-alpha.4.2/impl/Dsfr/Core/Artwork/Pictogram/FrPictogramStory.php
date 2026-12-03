<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Pictogram;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrPictogramStory',
    template: 'Dsfr/Core/Artwork/Pictogram/fr-pictogram.stories.html.twig',
  ),
]
final class FrPictogramStory
{
  public ?string $pictogram = 'placeholder';
  public ?int $size = 80;
  public ?string $margin = null;
}
