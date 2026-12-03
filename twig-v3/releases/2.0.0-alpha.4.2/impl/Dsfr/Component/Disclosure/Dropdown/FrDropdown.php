<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Dropdown;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDropdown',
    template: 'Dsfr/Component/Disclosure/Dropdown/fr-dropdown.html.twig',
  ),
]
final class FrDropdown
{
  public string $id;
  public string $label;
  public ?string $variant = null;
  public ?string $iconPlace = null;
  public mixed $attrs = null;
}
