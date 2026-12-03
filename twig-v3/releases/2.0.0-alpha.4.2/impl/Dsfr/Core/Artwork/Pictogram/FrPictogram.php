<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Pictogram;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Artwork\Pictogram\Constant\PictogramName;

#[
  AsTwigComponent(
    'FrPictogram',
    template: 'Dsfr/Core/Artwork/Pictogram/fr-pictogram.html.twig',
  ),
]
final class FrPictogram
{
  public ?string $pictogram = PictogramName::PLACEHOLDER;
  public ?int $size = 80;
  public ?string $margin = null;
}
