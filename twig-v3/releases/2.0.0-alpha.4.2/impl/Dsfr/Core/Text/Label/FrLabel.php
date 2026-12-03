<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Label;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLabel',
    template: 'Dsfr/Core/Text/Label/fr-label.html.twig',
  ),
]
final class FrLabel
{
  public ?string $hint = null;
  public mixed $attrs = null;
}
