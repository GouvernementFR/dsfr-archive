<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeLabel;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeLabelStory',
    template: 'Dsfr/Core/Native/NativeLabel/fr-native-label.stories.html.twig',
  ),
]
final class FrNativeLabelStory
{
  public ?string $innerHtml = null;
  public ?string $input = null;
}
