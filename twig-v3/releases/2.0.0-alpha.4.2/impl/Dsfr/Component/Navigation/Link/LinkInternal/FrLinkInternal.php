<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Navigation\Link\Constant\LinkIconPlace;

#[
  AsTwigComponent(
    'FrLinkInternal',
    template: 'Dsfr/Component/Navigation/Link/LinkInternal/fr-link-internal.html.twig',
  ),
]
final class FrLinkInternal
{
  public ?bool $isCurrent = false;
  public ?bool $disabled = false;
  public ?string $href = null;
  public ?string $icon = null;
  public ?string $iconPlace = LinkIconPlace::NONE;
  public ?array $classList = null;
}
