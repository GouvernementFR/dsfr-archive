<?php
declare(strict_types=1);

namespace Dsfr\Component\Editorial\Avatar;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAvatarStory',
    template: 'Dsfr/Component/Editorial/Avatar/fr-avatar.stories.html.twig',
  ),
]
final class FrAvatarStory
{
  public string $src;
  public string $title;
  public ?string $description = null;
}
