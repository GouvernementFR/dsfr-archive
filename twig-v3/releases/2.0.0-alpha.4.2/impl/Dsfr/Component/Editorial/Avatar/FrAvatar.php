<?php
declare(strict_types=1);

namespace Dsfr\Component\Editorial\Avatar;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAvatar',
    template: 'Dsfr/Component/Editorial/Avatar/fr-avatar.html.twig',
  ),
]
final class FrAvatar
{
  public string $src;
  public string $title;
  public ?string $description = null;
}
