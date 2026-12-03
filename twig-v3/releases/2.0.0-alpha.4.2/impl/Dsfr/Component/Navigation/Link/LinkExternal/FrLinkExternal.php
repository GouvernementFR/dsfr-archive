<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLinkExternal',
    template: 'Dsfr/Component/Navigation/Link/LinkExternal/fr-link-external.html.twig',
  ),
]
final class FrLinkExternal
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
  public ?array $classList = null;
}
