<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeParagraph;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeParagraphStory',
    template: 'Dsfr/Core/Native/NativeParagraph/fr-native-paragraph.stories.html.twig',
  ),
]
final class FrNativeParagraphStory
{
  public ?string $innerHtml = null;
}
