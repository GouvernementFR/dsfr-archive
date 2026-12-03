<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Radio;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrRadio',
    template: 'Dsfr/Component/Input/Radio/fr-radio.html.twig',
  ),
]
final class FrRadio
{
  public string $id;
  public ?string $name = null;
  public ?string $value = null;
  public ?string $label = null;
  public ?string $hint = null;
  public ?bool $checked = null;
  public ?bool $disabled = null;
  public ?bool $required = null;
  public ?bool $invalid = false;
}
