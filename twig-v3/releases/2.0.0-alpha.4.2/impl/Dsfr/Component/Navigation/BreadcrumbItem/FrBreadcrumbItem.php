<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\BreadcrumbItem;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrBreadcrumbItem',
    template: 'Dsfr/Component/Navigation/BreadcrumbItem/fr-breadcrumb-item.html.twig',
  ),
]
final class FrBreadcrumbItem
{
  public ?string $label = null;
  public ?string $pathname = null;
}
