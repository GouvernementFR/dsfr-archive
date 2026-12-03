<?php
declare(strict_types=1);

namespace Dsfr\Core\Fundamental\Size;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSize',
    template: 'Dsfr/Core/Fundamental/Size/fr-size.html.twig',
  ),
]
final class FrSize
{
  public ?string $size = null;
}
