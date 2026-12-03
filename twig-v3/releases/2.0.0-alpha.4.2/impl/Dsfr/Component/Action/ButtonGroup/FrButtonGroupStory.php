<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\ButtonGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonGroupStory',
    template: 'Dsfr/Component/Action/ButtonGroup/fr-button-group.stories.html.twig',
  ),
]
final class FrButtonGroupStory
{
  public ?string $align = null;
  public ?string $axis = null;
  public ?bool $equisized = false;
  public ?string $size = null;
  public ?string $margin = null;
  public ?int $gap = null;
  public ?string $ariaLabel = null;
  public ?string $ariaLabelledby = null;
  public ?string $buttonType = null;
  public ?string $button1Label = null;
  public ?string $button1Variant = null;
  public ?string $button1Icon = null;
  public ?string $button1IconPlace = null;
  public ?string $button2Label = null;
  public ?string $button2Variant = null;
  public ?string $button2Icon = null;
  public ?string $button2IconPlace = null;
  public ?string $button3Label = null;
  public ?string $button3Variant = null;
  public ?string $button3Icon = null;
  public ?string $button3IconPlace = null;
}
