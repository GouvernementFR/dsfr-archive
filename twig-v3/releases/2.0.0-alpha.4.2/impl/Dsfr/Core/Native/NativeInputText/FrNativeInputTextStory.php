<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeInputText;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeInputTextStory',
    template: 'Dsfr/Core/Native/NativeInputText/fr-native-input-text.stories.html.twig',
  ),
]
final class FrNativeInputTextStory
{
  public ?string $type = null;
  public ?bool $invalid = null;
  public ?bool $disabled = null;
  public ?bool $readonly = null;
}
