<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartIdentity;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\AspectRatio\Constant\FitRatio;

#[
  AsTwigComponent(
    'FrFooterPartIdentity',
    template: 'Dsfr/Component/Layout/Footer/FooterPartIdentity/fr-footer-part-identity.html.twig',
  ),
]
final class FrFooterPartIdentity
{
  public ?string $href = '/';
  public ?string $operatorName = null;
  public ?string $operatorSrc = null;
  public ?int $operatorRatio = FitRatio::RATIO_2;
  public ?string $desc = null;
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
}
