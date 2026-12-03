<?php
declare(strict_types=1);

namespace Dsfr\Core\Fundamental\Size;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSizeStory',
    template: 'Dsfr/Core/Fundamental/Size/fr-size.stories.html.twig',
  ),
]
final class FrSizeStory
{
  public ?string $size = null;
}
