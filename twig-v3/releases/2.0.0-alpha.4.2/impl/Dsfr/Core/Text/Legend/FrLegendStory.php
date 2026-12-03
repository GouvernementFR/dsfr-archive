<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Legend;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLegendStory',
    template: 'Dsfr/Core/Text/Legend/fr-legend.stories.html.twig',
  ),
]
final class FrLegendStory
{
  public ?string $element = null;
  public ?string $hint = null;
  public ?int $level = null;
  public ?string $innerHtml = null;
}
