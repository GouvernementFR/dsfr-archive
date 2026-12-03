<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\CardNav;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardNavStory',
    template: 'Dsfr/Component/Navigation/CardNav/fr-card-nav.stories.html.twig',
  ),
]
final class FrCardNavStory
{
  public string $title;
  public ?string $titleElement = 'p';
  public string $href;
  public ?string $axis = 'block';
  public ?string $variant = 'outline';
  public ?string $pictogram = null;
  public ?string $icon = null;
  public ?string $innerDescription = null;
}
