<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Identity;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrIdentityStory',
    template: 'Dsfr/Component/Layout/Identity/fr-identity.stories.html.twig',
  ),
]
final class FrIdentityStory
{
  public ?string $axis = 'inline';
  public ?string $href = '/';
  public ?string $issuer = null;
  public ?string $issuerLabel = null;
  public ?string $operatorName = null;
  public ?string $operatorSrc = null;
  public ?int $operatorRatio = 2;
  public ?string $serviceTitle = null;
  public ?string $serviceDescription = null;
  public ?bool $isFooter = false;
}
