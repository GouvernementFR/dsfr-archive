<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Category\CategoryLink;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCategoryLinkStory',
    template: 'Dsfr/Component/Signage/Category/CategoryLink/fr-category-link.stories.html.twig',
  ),
]
final class FrCategoryLinkStory
{
  public ?string $family = 'saphir';
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?string $href = null;
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
