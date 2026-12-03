<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Signal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSignalStory',
    template: 'Dsfr/Component/Signage/Signal/fr-signal.stories.html.twig',
  ),
]
final class FrSignalStory
{
  public ?string $intent = 'info';
  public ?string $title = null;
  public ?string $titleElement = 'p';
  public ?bool $toast = false;
  public ?string $margin = null;
  public ?string $innerHtml = null;
}
