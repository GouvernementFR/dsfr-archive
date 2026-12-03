<?php
declare(strict_types=1);

namespace Dsfr\Component\Media\Visual;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrVisualStory',
    template: 'Dsfr/Component/Media/Visual/fr-visual.stories.html.twig',
  ),
]
final class FrVisualStory
{
  public string $src;
  public ?string $alt = null;
  public ?bool $isAi = false;
  public ?string $aspectRatio = null;
  public ?string $transcriptionId = null;
  public ?bool $hasTranscription = false;
  public ?string $margin = null;
  public ?string $text = null;
}
