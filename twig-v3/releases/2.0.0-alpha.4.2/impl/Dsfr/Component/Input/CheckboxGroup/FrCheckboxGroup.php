<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\CheckboxGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrCheckboxGroup',
    template: 'Dsfr/Component/Input/CheckboxGroup/fr-checkbox-group.html.twig',
  ),
]
final class FrCheckboxGroup
{
  public ?string $id = null;
  public ?string $axis = Axis::INLINE;
  public ?string $label = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
}
