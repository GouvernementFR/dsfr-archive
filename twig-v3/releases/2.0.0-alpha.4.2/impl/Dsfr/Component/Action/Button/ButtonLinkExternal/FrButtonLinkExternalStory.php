<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonLinkExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonLinkExternalStory',
    template: 'Dsfr/Component/Action/Button/ButtonLinkExternal/fr-button-link-external.stories.html.twig',
  ),
]
final class FrButtonLinkExternalStory
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
  public ?string $innerHtml = null;
}
