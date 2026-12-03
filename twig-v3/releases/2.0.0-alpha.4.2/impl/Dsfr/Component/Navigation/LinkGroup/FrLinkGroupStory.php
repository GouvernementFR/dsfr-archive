<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\LinkGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrLinkGroupStory',
    template: 'Dsfr/Component/Navigation/LinkGroup/fr-link-group.stories.html.twig',
  ),
]
final class FrLinkGroupStory
{
  public ?string $axis = null;
  public ?int $gap = null;
  public ?string $iconPlace = 'none';
  public ?bool $isList = false;
  public ?string $margin = null;
  public ?string $linkKind = null;
  public ?string $link1Label = null;
  public ?string $link1Href = null;
  public ?string $link1Icon = null;
  public ?string $link2Label = null;
  public ?string $link2Href = null;
  public ?string $link2Icon = null;
  public ?string $link3Label = null;
  public ?string $link3Href = null;
  public ?string $link3Icon = null;
}
