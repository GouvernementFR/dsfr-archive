<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\SkipLink\SkipLinkItem;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSkipLinkItem',
    template: 'Dsfr/Component/Navigation/SkipLink/SkipLinkItem/fr-skip-link-item.html.twig',
  ),
]
final class FrSkipLinkItem
{
  public ?string $id = null;
  public ?string $href = null;
}
