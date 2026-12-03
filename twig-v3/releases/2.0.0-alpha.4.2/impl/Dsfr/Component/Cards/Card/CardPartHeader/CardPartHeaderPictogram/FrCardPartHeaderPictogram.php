<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderPictogram;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderPictogram',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderPictogram/fr-card-part-header-pictogram.html.twig',
  ),
]
final class FrCardPartHeaderPictogram
{
  public string $pictogram;
}
