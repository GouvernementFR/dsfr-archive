<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeTextarea;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeTextareaStory',
    template: 'Dsfr/Core/Native/NativeTextarea/fr-native-textarea.stories.html.twig',
  ),
]
final class FrNativeTextareaStory
{
  public ?string $resize = null;
  public ?bool $invalid = null;
  public ?bool $disabled = null;
  public ?bool $readonly = null;
}
