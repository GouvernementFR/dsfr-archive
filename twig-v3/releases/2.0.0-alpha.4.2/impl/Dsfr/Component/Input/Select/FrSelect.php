<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Select;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSelect',
    template: 'Dsfr/Component/Input/Select/fr-select.html.twig',
  ),
]
final class FrSelect
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?bool $required = null;
  public ?bool $disabled = null;
  public ?bool $invalid = null;
  public ?array $options = null;
  public ?array $feedbacks = null;
}
