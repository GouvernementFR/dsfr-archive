<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\RadioGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrRadioGroup',
    template: 'Dsfr/Component/Input/RadioGroup/fr-radio-group.html.twig',
  ),
]
final class FrRadioGroup
{
  public string $id;
  public ?string $axis = Axis::INLINE;
  public ?string $label = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
}
