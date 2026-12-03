<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Breadcrumb;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrBreadcrumb',
    template: 'Dsfr/Component/Navigation/Breadcrumb/fr-breadcrumb.html.twig',
  ),
]
final class FrBreadcrumb
{
  public ?string $homeLabel = null;
  public ?string $homeHref = '/';
  public ?bool $isHome = false;
  public ?string $currentLabel = null;
  public ?array $segments = null;
}
