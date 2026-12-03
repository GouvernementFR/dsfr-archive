<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Subtitle;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSubtitleStory',
    template: 'Dsfr/Core/Text/Subtitle/fr-subtitle.stories.html.twig',
  ),
]
final class FrSubtitleStory
{
  public ?string $element = null;
  public ?int $level = null;
  public ?string $lineHeight = null;
  public ?string $fontWeight = null;
  public ?string $margin = null;
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
