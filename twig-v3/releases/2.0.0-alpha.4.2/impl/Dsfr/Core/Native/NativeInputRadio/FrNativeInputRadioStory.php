<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeInputRadio;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeInputRadioStory',
    template: 'Dsfr/Core/Native/NativeInputRadio/fr-native-input-radio.stories.html.twig',
  ),
]
final class FrNativeInputRadioStory
{
  public ?bool $invalid = null;
  public ?bool $disabled = null;
}
