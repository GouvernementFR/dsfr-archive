<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Illustration;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrIllustrationStory',
    template: 'Dsfr/Core/Artwork/Illustration/fr-illustration.stories.html.twig',
  ),
]
final class FrIllustrationStory
{
  public string $src;
  public ?int $width = null;
}
