<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Legend;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLegend',
    template: 'Dsfr/Core/Text/Legend/fr-legend.html.twig',
  ),
]
final class FrLegend
{
  public ?string $element = null;
  public ?string $hint = null;
  public mixed $attrs = null;
}
