<?php
declare(strict_types=1);

namespace Dsfr\Core\Text\Title;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrTitle',
    template: 'Dsfr/Core/Text/Title/fr-title.html.twig',
  ),
]
final class FrTitle
{
  public ?int $level = null;
  public ?string $lineHeight = null;
  public ?string $fontWeight = null;
  public ?string $margin = null;
}
