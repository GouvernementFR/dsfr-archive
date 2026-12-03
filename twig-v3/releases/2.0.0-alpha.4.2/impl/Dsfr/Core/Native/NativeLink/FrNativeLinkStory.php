<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeLink;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeLinkStory',
    template: 'Dsfr/Core/Native/NativeLink/fr-native-link.stories.html.twig',
  ),
]
final class FrNativeLinkStory
{
  public ?string $href = null;
  public ?string $rel = null;
  public ?string $target = null;
  public ?string $innerHtml = null;
}
