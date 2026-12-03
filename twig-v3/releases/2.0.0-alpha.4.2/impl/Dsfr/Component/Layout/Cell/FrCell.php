<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Cell;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrCell',
    template: 'Dsfr/Component/Layout/Cell/fr-cell.html.twig',
  ),
]
final class FrCell
{
  public ?string $axis = Axis::INLINE;
  public ?int $rowspan = null;
  public ?int $colspan = null;
}
