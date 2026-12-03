<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartPartners;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartPartnersStory',
    template: 'Dsfr/Component/Layout/Footer/FooterPartPartners/fr-footer-part-partners.stories.html.twig',
  ),
]
final class FrFooterPartPartnersStory
{
  public ?string $mainSrc = null;
  public ?string $mainAlt = null;
  public ?string $mainHref = null;
  public ?int $mainRatio = 2;
  public ?string $innerHtml = null;
}
