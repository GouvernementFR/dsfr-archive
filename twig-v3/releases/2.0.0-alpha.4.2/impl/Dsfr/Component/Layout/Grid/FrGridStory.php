<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Grid;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrGridStory',
    template: 'Dsfr/Component/Layout/Grid/fr-grid.stories.html.twig',
  ),
]
final class FrGridStory
{
  public ?int $gap = null;
  public ?int $breadth = null;
  public ?string $axis = null;
  public ?int $rowspan = null;
  public ?int $colspan = null;
}
