<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Layout\Container\Constant\ContainerExtent;
use Dsfr\Core\Fundamental\AspectRatio\Constant\FitRatio;

#[
  AsTwigComponent(
    'FrFooter',
    template: 'Dsfr/Component/Layout/Footer/fr-footer.html.twig',
  ),
]
final class FrFooter
{
  public ?string $extent = ContainerExtent::FULL;
  public ?string $identityHref = '/';
  public ?string $identityOperatorName = null;
  public ?string $identityOperatorSrc = null;
  public ?int $identityOperatorRatio = FitRatio::RATIO_2;
  public ?string $identityDesc = null;
  public ?string $identityIssuer = null;
  public ?string $identityIssuerLabel = null;
}
