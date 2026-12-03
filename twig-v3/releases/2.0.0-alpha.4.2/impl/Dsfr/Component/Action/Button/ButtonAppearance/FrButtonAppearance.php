<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonAppearance;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeButton\Constant\ButtonType;

#[
  AsTwigComponent(
    'FrButtonAppearance',
    template: 'Dsfr/Component/Action/Button/ButtonAppearance/fr-button-appearance.html.twig',
  ),
]
final class FrButtonAppearance
{
  public ?bool $disabled = false;
  public ?string $type = ButtonType::BUTTON;
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $margin = null;
}
