<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Category;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCategoryStory',
    template: 'Dsfr/Component/Signage/Category/fr-category.stories.html.twig',
  ),
]
final class FrCategoryStory
{
  public ?string $family = 'saphir';
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
