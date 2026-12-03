<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderImg;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderImg',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderImg/fr-card-part-header-img.html.twig',
  ),
]
final class FrCardPartHeaderImg
{
  public string $src;
}
