<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Brand;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrBrand',
    template: 'Dsfr/Core/Artwork/Brand/fr-brand.html.twig',
  ),
]
final class FrBrand
{
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
  public ?bool $compact = false;
}
