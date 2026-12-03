<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\LinkGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Navigation\Link\Constant\LinkIconPlace;

#[
  AsTwigComponent(
    'FrLinkGroup',
    template: 'Dsfr/Component/Navigation/LinkGroup/fr-link-group.html.twig',
  ),
]
final class FrLinkGroup
{
  public ?string $axis = null;
  public ?int $gap = null;
  public ?string $iconPlace = LinkIconPlace::NONE;
  public ?bool $isList = false;
  public ?string $margin = null;
}
