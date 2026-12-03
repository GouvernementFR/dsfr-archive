<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Feedback;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFeedbackStory',
    template: 'Dsfr/Component/Input/Feedback/fr-feedback.stories.html.twig',
  ),
]
final class FrFeedbackStory
{
  public ?string $intent = 'info';
  public ?string $innerHtml = null;
}
