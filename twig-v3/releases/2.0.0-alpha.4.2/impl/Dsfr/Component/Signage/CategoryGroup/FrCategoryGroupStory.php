<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\CategoryGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCategoryGroupStory',
    template: 'Dsfr/Component/Signage/CategoryGroup/fr-category-group.stories.html.twig',
  ),
]
final class FrCategoryGroupStory
{
  public ?string $iconPlace = null;
  public ?string $category1Label = null;
  public ?string $category2Label = null;
  public ?string $category3Label = null;
  public ?string $category1Family = null;
  public ?string $category2Family = null;
  public ?string $category3Family = null;
  public ?string $category1Icon = null;
  public ?string $category2Icon = null;
  public ?string $category3Icon = null;
}
