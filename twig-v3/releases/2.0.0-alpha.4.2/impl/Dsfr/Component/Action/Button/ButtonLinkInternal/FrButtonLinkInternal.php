<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Action\Button\Constant\ButtonIconPlace;

#[
  AsTwigComponent(
    'FrButtonLinkInternal',
    template: 'Dsfr/Component/Action/Button/ButtonLinkInternal/fr-button-link-internal.html.twig',
  ),
]
final class FrButtonLinkInternal
{
  public ?bool $isCurrent = false;
  public ?bool $disabled = false;
  public ?string $href = null;
  public ?string $icon = null;
  public ?string $iconPlace = ButtonIconPlace::NONE;
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
}
