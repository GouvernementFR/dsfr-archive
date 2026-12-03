<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonAppearance;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonAppearanceStory',
    template: 'Dsfr/Component/Action/Button/ButtonAppearance/fr-button-appearance.stories.html.twig',
  ),
]
final class FrButtonAppearanceStory
{
  public ?bool $disabled = false;
  public ?string $type = 'button';
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $margin = null;
}
