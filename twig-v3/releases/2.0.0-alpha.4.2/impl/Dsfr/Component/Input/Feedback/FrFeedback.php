<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Feedback;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Fundamental\Color\Constant\ColorIntentSystem;

#[
  AsTwigComponent(
    'FrFeedback',
    template: 'Dsfr/Component/Input/Feedback/fr-feedback.html.twig',
  ),
]
final class FrFeedback
{
  public ?string $intent = ColorIntentSystem::INFO;
}
