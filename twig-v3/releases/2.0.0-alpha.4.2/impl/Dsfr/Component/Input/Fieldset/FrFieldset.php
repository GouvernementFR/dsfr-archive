<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Fieldset;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;

#[
  AsTwigComponent(
    'FrFieldset',
    template: 'Dsfr/Component/Input/Fieldset/fr-fieldset.html.twig',
  ),
]
final class FrFieldset
{
  public ?string $legend = null;
  public ?string $id = null;
  public ?string $axis = Axis::INLINE;
  public ?string $element = null;
  public ?int $level = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
}
