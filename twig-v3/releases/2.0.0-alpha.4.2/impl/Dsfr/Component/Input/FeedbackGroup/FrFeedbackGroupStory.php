<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\FeedbackGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFeedbackGroupStory',
    template: 'Dsfr/Component/Input/FeedbackGroup/fr-feedback-group.stories.html.twig',
  ),
]
final class FrFeedbackGroupStory
{
  public ?string $margin = null;
  public ?string $feedback1Intent = null;
  public ?string $feedback1Html = null;
  public ?string $feedback2Intent = null;
  public ?string $feedback2Html = null;
  public ?string $feedback3Intent = null;
  public ?string $feedback3Html = null;
}
