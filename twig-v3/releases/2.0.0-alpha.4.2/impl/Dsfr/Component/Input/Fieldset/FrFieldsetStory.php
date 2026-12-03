<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Fieldset;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFieldsetStory',
    template: 'Dsfr/Component/Input/Fieldset/fr-fieldset.stories.html.twig',
  ),
]
final class FrFieldsetStory
{
  public ?string $legend = null;
  public ?string $id = null;
  public ?string $axis = 'inline';
  public ?string $element = null;
  public ?int $level = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
}
