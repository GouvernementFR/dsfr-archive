<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeButton\Constant\ButtonType;
use Dsfr\Component\Action\Button\Constant\ButtonIconPlace;

#[
  AsTwigComponent(
    'FrButton',
    template: 'Dsfr/Component/Action/Button/fr-button.html.twig',
  ),
]
final class FrButton
{
  public ?bool $disabled = false;
  public ?string $type = ButtonType::BUTTON;
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?bool $autofocus = null;
  public ?string $icon = null;
  public ?string $iconPlace = ButtonIconPlace::NONE;
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
  public ?array $classList = null;
}
