<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\CardNav;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Cards\Card\CardPartLead\Constant\CardTitleElement;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;
use Dsfr\Component\Cards\Card\Constant\CardVariant;

#[
  AsTwigComponent(
    'FrCardNav',
    template: 'Dsfr/Component/Navigation/CardNav/fr-card-nav.html.twig',
  ),
]
final class FrCardNav
{
  public string $title;
  public ?string $titleElement = CardTitleElement::P;
  public string $href;
  public ?string $axis = Axis::BLOCK;
  public ?string $variant = CardVariant::OUTLINE;
  public ?string $pictogram = null;
  public ?string $icon = null;
}
