<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonDropdown;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeButton\Constant\ButtonType;

#[
  AsTwigComponent(
    'FrButtonDropdown',
    template: 'Dsfr/Component/Action/Button/ButtonDropdown/fr-button-dropdown.html.twig',
  ),
]
final class FrButtonDropdown
{
  public ?bool $disabled = false;
  public ?string $type = ButtonType::BUTTON;
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $popovertarget = null;
  public ?string $variant = null;
  public ?string $iconPlace = null;
  public mixed $attrs = null;
}
