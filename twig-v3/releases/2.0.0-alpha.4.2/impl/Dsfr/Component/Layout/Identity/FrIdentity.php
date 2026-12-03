<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Identity;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Placement\Constant\Axis;
use Dsfr\Core\Fundamental\AspectRatio\Constant\FitRatio;

#[
  AsTwigComponent(
    'FrIdentity',
    template: 'Dsfr/Component/Layout/Identity/fr-identity.html.twig',
  ),
]
final class FrIdentity
{
  public ?string $axis = Axis::INLINE;
  public ?string $href = '/';
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
  public ?string $operatorName = null;
  public ?string $operatorSrc = null;
  public ?int $operatorRatio = FitRatio::RATIO_2;
  public ?string $serviceTitle = null;
  public ?string $serviceDescription = null;
  public ?bool $isFooter = false;
}
