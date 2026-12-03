<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\RadioGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrRadioGroupStory',
    template: 'Dsfr/Component/Input/RadioGroup/fr-radio-group.stories.html.twig',
  ),
]
final class FrRadioGroupStory
{
  public string $id;
  public ?string $axis = 'inline';
  public ?string $label = null;
  public ?string $hint = null;
  public ?array $feedbacks = null;
  public ?string $name = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
  public ?string $radio1Id = null;
  public ?string $radio1Label = null;
  public ?string $radio1Value = null;
  public ?string $radio2Id = null;
  public ?string $radio2Label = null;
  public ?string $radio2Value = null;
}
