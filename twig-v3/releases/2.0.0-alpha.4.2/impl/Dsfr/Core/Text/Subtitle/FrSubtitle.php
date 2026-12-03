<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Subtitle;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSubtitle',
    template: 'Dsfr/Core/Text/Subtitle/fr-subtitle.html.twig',
  ),
]
final class FrSubtitle
{
  public ?string $element = null;
  public ?int $level = null;
  public ?string $lineHeight = null;
  public ?string $fontWeight = null;
  public ?string $margin = null;
  public ?array $classList = null;
}
