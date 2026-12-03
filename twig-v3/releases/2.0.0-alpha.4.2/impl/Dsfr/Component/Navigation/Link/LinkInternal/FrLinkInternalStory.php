<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLinkInternalStory',
    template: 'Dsfr/Component/Navigation/Link/LinkInternal/fr-link-internal.stories.html.twig',
  ),
]
final class FrLinkInternalStory
{
  public ?bool $isCurrent = false;
  public ?bool $disabled = false;
  public ?string $href = null;
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
