<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Category;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Color\Constant\ColorFamily;
use Dsfr\Component\Signage\Category\Constant\CategoryIconPlace;

#[
  AsTwigComponent(
    'FrCategory',
    template: 'Dsfr/Component/Signage/Category/fr-category.html.twig',
  ),
]
final class FrCategory
{
  public ?string $family = ColorFamily::SAPHIR;
  public ?string $icon = null;
  public ?string $iconPlace = CategoryIconPlace::NONE;
  public ?array $classList = null;
}
