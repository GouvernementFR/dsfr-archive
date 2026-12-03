<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartMetadata;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartMetadata',
    template: 'Dsfr/Component/Cards/Card/CardPartMetadata/fr-card-part-metadata.html.twig',
  ),
]
final class FrCardPartMetadata
{
  public ?string $iconName = null;
}
