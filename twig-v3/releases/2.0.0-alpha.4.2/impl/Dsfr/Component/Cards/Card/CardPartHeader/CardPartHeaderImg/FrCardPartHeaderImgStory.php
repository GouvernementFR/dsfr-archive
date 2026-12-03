<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderImg;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderImgStory',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderImg/fr-card-part-header-img.stories.html.twig',
  ),
]
final class FrCardPartHeaderImgStory
{
  public string $src;
  public ?string $imgSrc = null;
}
