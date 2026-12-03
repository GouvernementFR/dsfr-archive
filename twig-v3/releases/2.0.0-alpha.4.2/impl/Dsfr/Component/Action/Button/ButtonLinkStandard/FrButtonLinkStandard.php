<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkStandard;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Action\Button\Constant\ButtonIconPlace;

#[
  AsTwigComponent(
    'FrButtonLinkStandard',
    template: 'Dsfr/Component/Action/Button/ButtonLinkStandard/fr-button-link-standard.html.twig',
  ),
]
final class FrButtonLinkStandard
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $icon = null;
  public ?string $iconPlace = ButtonIconPlace::NONE;
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
}
