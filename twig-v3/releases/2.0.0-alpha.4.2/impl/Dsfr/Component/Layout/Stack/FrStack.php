<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Stack;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrStack',
    template: 'Dsfr/Component/Layout/Stack/fr-stack.html.twig',
  ),
]
final class FrStack
{
  public ?string $axis = Axis::INLINE;
  public ?int $gap = null;
  public ?string $variant = 'default';
}
