<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartMetadataGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrCardPartMetadataGroup',
    template: 'Dsfr/Component/Cards/Card/CardPartMetadataGroup/fr-card-part-metadata-group.html.twig',
  ),
]
final class FrCardPartMetadataGroup
{
  public ?string $axis = Axis::BLOCK;
}
