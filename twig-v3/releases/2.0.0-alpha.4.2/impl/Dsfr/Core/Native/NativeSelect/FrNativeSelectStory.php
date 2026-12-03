<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeSelect;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeSelectStory',
    template: 'Dsfr/Core/Native/NativeSelect/fr-native-select.stories.html.twig',
  ),
]
final class FrNativeSelectStory
{
  public ?bool $invalid = null;
  public ?bool $disabled = null;
}
