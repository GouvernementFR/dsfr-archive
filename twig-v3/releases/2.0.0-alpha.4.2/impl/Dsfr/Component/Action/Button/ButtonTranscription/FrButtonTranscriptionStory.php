<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonTranscription;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonTranscriptionStory',
    template: 'Dsfr/Component/Action/Button/ButtonTranscription/fr-button-transcription.stories.html.twig',
  ),
]
final class FrButtonTranscriptionStory
{
  public ?bool $disabled = false;
  public ?string $type = 'button';
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $ariaControls = null;
  public ?string $margin = null;
}
