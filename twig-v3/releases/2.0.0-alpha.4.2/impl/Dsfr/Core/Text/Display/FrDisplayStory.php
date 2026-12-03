<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Display;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDisplayStory',
    template: 'Dsfr/Core/Text/Display/fr-display.stories.html.twig',
  ),
]
final class FrDisplayStory
{
  public ?string $element = 'p';
  public ?int $level = null;
  public ?string $margin = null;
  public ?string $innerHtml = null;
}
