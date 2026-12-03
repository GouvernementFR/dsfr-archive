<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Hint;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrHintStory',
    template: 'Dsfr/Core/Text/Hint/fr-hint.stories.html.twig',
  ),
]
final class FrHintStory
{
  public ?string $innerHtml = null;
}
