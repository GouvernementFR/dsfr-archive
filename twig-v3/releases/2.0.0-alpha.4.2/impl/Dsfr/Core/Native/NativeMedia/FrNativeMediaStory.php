<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeMedia;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeMediaStory',
    template: 'Dsfr/Core/Native/NativeMedia/fr-native-media.stories.html.twig',
  ),
]
final class FrNativeMediaStory
{
  public ?string $element = null;
  public ?string $src = null;
  public ?string $alt = null;
  public ?string $aspectRatio = null;
}
