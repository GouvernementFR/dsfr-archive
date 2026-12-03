<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterStory',
    template: 'Dsfr/Component/Layout/Footer/fr-footer.stories.html.twig',
  ),
]
final class FrFooterStory
{
  public ?string $extent = 'full';
  public ?string $identityHref = '/';
  public ?string $identityOperatorName = null;
  public ?string $identityOperatorSrc = null;
  public ?int $identityOperatorRatio = 2;
  public ?string $identityDesc = null;
  public ?string $identityIssuer = null;
  public ?string $identityIssuerLabel = null;
  public ?bool $hasFat = null;
  public ?bool $hasPartners = null;
  public ?bool $hasLegal = null;
}
