<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLinkExternalStory',
    template: 'Dsfr/Component/Navigation/Link/LinkExternal/fr-link-external.stories.html.twig',
  ),
]
final class FrLinkExternalStory
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
