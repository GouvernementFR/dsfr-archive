<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Category\CategoryLink;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Color\Constant\ColorFamily;
use Dsfr\Component\Signage\Category\Constant\CategoryIconPlace;

#[
  AsTwigComponent(
    'FrCategoryLink',
    template: 'Dsfr/Component/Signage/Category/CategoryLink/fr-category-link.html.twig',
  ),
]
final class FrCategoryLink
{
  public ?string $family = ColorFamily::SAPHIR;
  public ?string $icon = null;
  public ?string $iconPlace = CategoryIconPlace::NONE;
  public ?string $href = null;
  public ?array $classList = null;
}
