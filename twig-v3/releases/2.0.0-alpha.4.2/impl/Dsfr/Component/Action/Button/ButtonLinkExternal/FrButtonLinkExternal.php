<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonLinkExternal',
    template: 'Dsfr/Component/Action/Button/ButtonLinkExternal/fr-button-link-external.html.twig',
  ),
]
final class FrButtonLinkExternal
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
}
