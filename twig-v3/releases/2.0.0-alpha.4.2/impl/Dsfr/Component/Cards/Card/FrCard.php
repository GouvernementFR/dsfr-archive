<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;
use Dsfr\Component\Cards\Card\Constant\CardVariant;

#[
  AsTwigComponent(
    'FrCard',
    template: 'Dsfr/Component/Cards/Card/fr-card.html.twig',
  ),
]
final class FrCard
{
  public ?string $axis = Axis::BLOCK;
  public ?string $variant = CardVariant::OUTLINE;
  public ?array $classList = null;
}
