<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Paragraph;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrParagraphStory',
    template: 'Dsfr/Core/Text/Paragraph/fr-paragraph.stories.html.twig',
  ),
]
final class FrParagraphStory
{
  public ?int $level = null;
  public ?bool $lead = false;
  public ?string $lineHeight = null;
  public ?string $fontWeight = null;
  public ?string $margin = null;
  public ?string $innerHtml = null;
}
