<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Container;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrContainerStory',
    template: 'Dsfr/Component/Layout/Container/fr-container.stories.html.twig',
  ),
]
final class FrContainerStory
{
  public ?string $extent = 'full';
  public ?bool $flush = false;
}
