<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Link\LinkStandard;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLinkStandardStory',
    template: 'Dsfr/Component/Navigation/Link/LinkStandard/fr-link-standard.stories.html.twig',
  ),
]
final class FrLinkStandardStory
{
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
