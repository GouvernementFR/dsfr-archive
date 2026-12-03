<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Icon;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrIcon',
    template: 'Dsfr/Core/Artwork/Icon/fr-icon.html.twig',
  ),
]
final class FrIcon
{
  public string $icon;
  public ?string $fontWeight = null;
  public ?string $styleSize = null;
  public ?string $margin = null;
}
