<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Brand;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrBrandStory',
    template: 'Dsfr/Core/Artwork/Brand/fr-brand.stories.html.twig',
  ),
]
final class FrBrandStory
{
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
  public ?bool $compact = false;
}
