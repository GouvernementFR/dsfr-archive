<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkStandard;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Navigation\Link\Constant\LinkIconPlace;

#[
  AsTwigComponent(
    'FrLinkStandard',
    template: 'Dsfr/Component/Navigation/Link/LinkStandard/fr-link-standard.html.twig',
  ),
]
final class FrLinkStandard
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $icon = null;
  public ?string $iconPlace = LinkIconPlace::NONE;
  public ?array $classList = null;
}
