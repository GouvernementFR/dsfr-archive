<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Title;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrTitleStory',
    template: 'Dsfr/Core/Text/Title/fr-title.stories.html.twig',
  ),
]
final class FrTitleStory
{
  public ?int $level = null;
  public ?string $lineHeight = null;
  public ?string $fontWeight = null;
  public ?string $margin = null;
  public ?string $innerHtml = null;
}
