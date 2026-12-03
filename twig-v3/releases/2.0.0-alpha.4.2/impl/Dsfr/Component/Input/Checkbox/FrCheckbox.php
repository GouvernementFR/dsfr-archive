<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Checkbox;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCheckbox',
    template: 'Dsfr/Component/Input/Checkbox/fr-checkbox.html.twig',
  ),
]
final class FrCheckbox
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?string $value = null;
  public ?bool $checked = null;
  public ?bool $required = null;
  public ?bool $disabled = null;
  public ?bool $indeterminate = null;
  public ?bool $invalid = null;
  public ?array $feedbacks = null;
}
