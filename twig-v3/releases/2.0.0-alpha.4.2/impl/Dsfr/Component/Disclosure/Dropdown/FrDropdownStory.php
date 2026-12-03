<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Dropdown;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDropdownStory',
    template: 'Dsfr/Component/Disclosure/Dropdown/fr-dropdown.stories.html.twig',
  ),
]
final class FrDropdownStory
{
  public string $id;
  public string $label;
  public ?string $variant = null;
  public ?string $iconPlace = null;
  public ?string $innerHtml = null;
  public ?bool $right = null;
}
