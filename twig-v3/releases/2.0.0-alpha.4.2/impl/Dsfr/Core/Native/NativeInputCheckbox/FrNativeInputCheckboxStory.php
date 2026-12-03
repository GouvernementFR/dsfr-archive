<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeInputCheckbox;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeInputCheckboxStory',
    template: 'Dsfr/Core/Native/NativeInputCheckbox/fr-native-input-checkbox.stories.html.twig',
  ),
]
final class FrNativeInputCheckboxStory
{
  public ?bool $indeterminate = null;
  public ?bool $invalid = null;
  public ?bool $disabled = null;
}
