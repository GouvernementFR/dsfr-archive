<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeList;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeListStory',
    template: 'Dsfr/Core/Native/NativeList/fr-native-list.stories.html.twig',
  ),
]
final class FrNativeListStory
{
  public ?string $element = null;
}
