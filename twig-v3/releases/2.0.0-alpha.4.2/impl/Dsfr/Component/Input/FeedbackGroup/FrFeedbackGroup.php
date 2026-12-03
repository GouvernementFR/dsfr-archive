<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\FeedbackGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFeedbackGroup',
    template: 'Dsfr/Component/Input/FeedbackGroup/fr-feedback-group.html.twig',
  ),
]
final class FrFeedbackGroup
{
  public ?string $margin = null;
  public mixed $attrs = null;
}
