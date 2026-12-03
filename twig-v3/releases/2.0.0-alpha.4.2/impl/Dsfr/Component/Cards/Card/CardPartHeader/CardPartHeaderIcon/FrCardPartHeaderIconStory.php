<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartHeader\CardPartHeaderIcon;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartHeaderIconStory',
    template: 'Dsfr/Component/Cards/Card/CardPartHeader/CardPartHeaderIcon/fr-card-part-header-icon.stories.html.twig',
  ),
]
final class FrCardPartHeaderIconStory
{
  public string $icon;
  public ?string $styleSize = null;
}
