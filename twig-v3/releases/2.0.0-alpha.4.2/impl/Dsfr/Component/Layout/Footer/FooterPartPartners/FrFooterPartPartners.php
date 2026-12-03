<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartPartners;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\AspectRatio\Constant\FitRatio;

#[
  AsTwigComponent(
    'FrFooterPartPartners',
    template: 'Dsfr/Component/Layout/Footer/FooterPartPartners/fr-footer-part-partners.html.twig',
  ),
]
final class FrFooterPartPartners
{
  public ?string $mainSrc = null;
  public ?string $mainAlt = null;
  public ?string $mainHref = null;
  public ?int $mainRatio = FitRatio::RATIO_2;
}
