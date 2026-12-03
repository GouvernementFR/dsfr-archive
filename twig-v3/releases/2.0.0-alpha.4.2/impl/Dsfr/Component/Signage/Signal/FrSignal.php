<?php
declare(strict_types=1);

namespace Dsfr\Component\Signage\Signal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Color\Constant\ColorIntentSystem;
use Dsfr\Component\Signage\Signal\Constant\SignalTitleElement;

#[
  AsTwigComponent(
    'FrSignal',
    template: 'Dsfr/Component/Signage/Signal/fr-signal.html.twig',
  ),
]
final class FrSignal
{
  public ?string $intent = ColorIntentSystem::INFO;
  public ?string $title = null;
  public ?string $titleElement = SignalTitleElement::P;
  public ?bool $toast = false;
  public ?string $margin = null;
}
