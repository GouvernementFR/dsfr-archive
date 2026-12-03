<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\CheckboxGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCheckboxGroupStory',
    template: 'Dsfr/Component/Input/CheckboxGroup/fr-checkbox-group.stories.html.twig',
  ),
]
final class FrCheckboxGroupStory
{
  public ?string $id = null;
  public ?string $axis = 'inline';
  public ?string $label = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
  public ?string $checkbox1Id = null;
  public ?string $checkbox1Label = null;
  public ?string $checkbox1Value = null;
  public ?string $checkbox2Id = null;
  public ?string $checkbox2Label = null;
  public ?string $checkbox2Value = null;
}
