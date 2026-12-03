<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartIdentity;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartIdentityStory',
    template: 'Dsfr/Component/Layout/Footer/FooterPartIdentity/fr-footer-part-identity.stories.html.twig',
  ),
]
final class FrFooterPartIdentityStory
{
  public ?string $href = '/';
  public ?string $operatorName = null;
  public ?string $operatorSrc = null;
  public ?int $operatorRatio = 2;
  public ?string $desc = null;
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
}
