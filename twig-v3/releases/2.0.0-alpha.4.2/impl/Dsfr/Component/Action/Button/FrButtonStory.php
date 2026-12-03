<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonStory',
    template: 'Dsfr/Component/Action/Button/fr-button.stories.html.twig',
  ),
]
final class FrButtonStory
{
  public ?bool $disabled = false;
  public ?string $type = 'button';
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?bool $autofocus = null;
  public ?string $icon = null;
  public ?string $iconPlace = 'none';
  public ?string $margin = null;
  public ?string $variant = null;
  public ?string $intent = null;
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
