<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardStory',
    template: 'Dsfr/Component/Cards/Card/fr-card.stories.html.twig',
  ),
]
final class FrCardStory
{
  public ?string $axis = 'block';
  public ?string $variant = 'outline';
  public ?array $classList = null;
  public ?string $headerKind = null;
  public ?string $iconName = null;
  public ?string $iconStyleSize = null;
  public ?string $pictogramName = null;
  public ?string $imgSrc = null;
  public ?string $leadKind = null;
  public ?string $title = null;
  public ?string $titleElement = null;
  public ?string $innerDescription = null;
  public ?string $href = null;
  public ?string $rel = null;
  public ?bool $hasStart = null;
  public ?bool $hasEnd = null;
  public ?bool $hasEndAvatar = null;
  public ?bool $hasEndMetadata = null;
  public ?bool $hasEndDownload = null;
  public ?string $footerContentKind = null;
}
