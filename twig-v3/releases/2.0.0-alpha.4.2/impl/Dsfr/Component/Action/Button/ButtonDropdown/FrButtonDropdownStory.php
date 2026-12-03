<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonDropdown;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonDropdownStory',
    template: 'Dsfr/Component/Action/Button/ButtonDropdown/fr-button-dropdown.stories.html.twig',
  ),
]
final class FrButtonDropdownStory
{
  public ?bool $disabled = false;
  public ?string $type = 'button';
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $popovertarget = null;
  public ?string $variant = null;
  public ?string $iconPlace = null;
  public ?string $innerHtml = null;
}
