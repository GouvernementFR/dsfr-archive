<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkStandard;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonLinkStandardStory',
    template: 'Dsfr/Component/Action/Button/ButtonLinkStandard/fr-button-link-standard.stories.html.twig',
  ),
]
final class FrButtonLinkStandardStory
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
  public ?string $innerHtml = null;
}
