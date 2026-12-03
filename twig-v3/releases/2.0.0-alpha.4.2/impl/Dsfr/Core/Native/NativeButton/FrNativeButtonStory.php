<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeButton;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeButtonStory',
    template: 'Dsfr/Core/Native/NativeButton/fr-native-button.stories.html.twig',
  ),
]
final class FrNativeButtonStory
{
  public ?string $element = null;
  public ?string $type = null;
  public ?bool $disabled = null;
  public ?string $innerHtml = null;
}
