<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Grid;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrGrid',
    template: 'Dsfr/Component/Layout/Grid/fr-grid.html.twig',
  ),
]
final class FrGrid
{
  public ?int $gap = null;
  public ?int $breadth = null;
}
