<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonLinkInternalStory',
    template: 'Dsfr/Component/Action/Button/ButtonLinkInternal/fr-button-link-internal.stories.html.twig',
  ),
]
final class FrButtonLinkInternalStory
{
  public ?bool $isCurrent = false;
  public ?bool $disabled = false;
  public ?string $href = null;
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
  public ?string $innerHtml = null;
}
