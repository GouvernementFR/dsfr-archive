<?php
declare(strict_types=1);

namespace Dsfr\Utility\Colors\Section;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSection',
    template: 'Dsfr/Utility/Colors/Section/fr-section.html.twig',
  ),
]
final class FrSection
{
  public ?string $id = null;
  public ?string $emphasis = null;
  public ?string $family = null;
  public ?string $margin = null;
  public ?bool $gradient = false;
  public ?array $classList = null;
  public mixed $attrs = null;
}
