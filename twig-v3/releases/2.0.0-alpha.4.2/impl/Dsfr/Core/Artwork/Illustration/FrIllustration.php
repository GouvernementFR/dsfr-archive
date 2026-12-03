<?php
declare(strict_types=1);

namespace Dsfr\Core\Artwork\Illustration;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrIllustration',
    template: 'Dsfr/Core/Artwork/Illustration/fr-illustration.html.twig',
  ),
]
final class FrIllustration
{
  public string $src;
  public ?int $width = null;
}
