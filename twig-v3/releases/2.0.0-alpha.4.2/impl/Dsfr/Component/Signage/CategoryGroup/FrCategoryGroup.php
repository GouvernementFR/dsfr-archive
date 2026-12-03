<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\CategoryGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCategoryGroup',
    template: 'Dsfr/Component/Signage/CategoryGroup/fr-category-group.html.twig',
  ),
]
final class FrCategoryGroup
{
  public ?string $iconPlace = null;
}
