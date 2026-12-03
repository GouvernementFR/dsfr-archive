<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Label;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLabelStory',
    template: 'Dsfr/Core/Text/Label/fr-label.stories.html.twig',
  ),
]
final class FrLabelStory
{
  public ?string $hint = null;
  public ?string $innerHtml = null;
}
