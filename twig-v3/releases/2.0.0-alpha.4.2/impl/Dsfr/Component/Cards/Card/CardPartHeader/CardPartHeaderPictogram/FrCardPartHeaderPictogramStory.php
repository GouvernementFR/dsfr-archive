<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderPictogram;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderPictogramStory',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderPictogram/fr-card-part-header-pictogram.stories.html.twig',
  ),
]
final class FrCardPartHeaderPictogramStory
{
  public string $pictogram;
}
