<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\ButtonGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonGroup',
    template: 'Dsfr/Component/Action/ButtonGroup/fr-button-group.html.twig',
  ),
]
final class FrButtonGroup
{
  public ?string $align = null;
  public ?string $axis = null;
  public ?bool $equisized = false;
  public ?string $size = null;
  public ?string $margin = null;
  public ?int $gap = null;
  public ?string $ariaLabel = null;
  public ?string $ariaLabelledby = null;
}
