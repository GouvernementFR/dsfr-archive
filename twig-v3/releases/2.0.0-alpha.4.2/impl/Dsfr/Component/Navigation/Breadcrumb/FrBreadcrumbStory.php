<?php
declare(strict_types=1);

namespace Dsfr\Component\Navigation\Breadcrumb;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrBreadcrumbStory',
    template: 'Dsfr/Component/Navigation/Breadcrumb/fr-breadcrumb.stories.html.twig',
  ),
]
final class FrBreadcrumbStory
{
  public ?string $homeLabel = null;
  public ?string $homeHref = '/';
  public ?bool $isHome = false;
  public ?string $currentLabel = null;
  public ?array $segments = null;
  public ?string $innerHtml = null;
}
