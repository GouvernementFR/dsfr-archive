<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeHeading;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeHeadingStory',
    template: 'Dsfr/Core/Native/NativeHeading/fr-native-heading.stories.html.twig',
  ),
]
final class FrNativeHeadingStory
{
  public ?string $margin = null;
  public ?string $textH1 = null;
  public ?string $textH2 = null;
  public ?string $textH3 = null;
  public ?string $textH4 = null;
  public ?string $textH5 = null;
  public ?string $textH6 = null;
}
