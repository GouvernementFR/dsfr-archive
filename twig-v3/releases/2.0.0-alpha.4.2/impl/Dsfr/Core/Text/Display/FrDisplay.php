<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Display;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Text\Display\Constant\DisplayElement;

#[
  AsTwigComponent(
    'FrDisplay',
    template: 'Dsfr/Core/Text/Display/fr-display.html.twig',
  ),
]
final class FrDisplay
{
  public ?string $element = DisplayElement::P;
  public ?int $level = null;
  public ?string $margin = null;
}
