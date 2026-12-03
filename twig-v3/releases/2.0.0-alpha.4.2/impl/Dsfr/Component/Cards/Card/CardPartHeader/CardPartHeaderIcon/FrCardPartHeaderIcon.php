<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderIcon;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderIcon',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderIcon/fr-card-part-header-icon.html.twig',
  ),
]
final class FrCardPartHeaderIcon
{
  public string $icon;
  public ?string $styleSize = null;
}
