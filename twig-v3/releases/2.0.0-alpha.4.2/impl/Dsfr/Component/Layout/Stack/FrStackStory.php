<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Stack;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrStackStory',
    template: 'Dsfr/Component/Layout/Stack/fr-stack.stories.html.twig',
  ),
]
final class FrStackStory
{
  public ?string $axis = 'inline';
  public ?int $gap = null;
  public ?string $variant = 'default';
}
