<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonTranscription;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeButton\Constant\ButtonType;

#[
  AsTwigComponent(
    'FrButtonTranscription',
    template: 'Dsfr/Component/Action/Button/ButtonTranscription/fr-button-transcription.html.twig',
  ),
]
final class FrButtonTranscription
{
  public ?bool $disabled = false;
  public ?string $type = ButtonType::BUTTON;
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $ariaControls = null;
  public ?string $margin = null;
}
