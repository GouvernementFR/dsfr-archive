<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Container;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Layout\Container\Constant\ContainerExtent;

#[
  AsTwigComponent(
    'FrContainer',
    template: 'Dsfr/Component/Layout/Container/fr-container.html.twig',
  ),
]
final class FrContainer
{
  public ?string $extent = ContainerExtent::FULL;
  public ?bool $flush = false;
}
