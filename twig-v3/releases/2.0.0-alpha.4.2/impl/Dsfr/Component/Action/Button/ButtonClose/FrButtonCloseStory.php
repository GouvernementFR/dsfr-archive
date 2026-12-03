<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonClose;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrButtonCloseStory',
    template: 'Dsfr/Component/Action/Button/ButtonClose/fr-button-close.stories.html.twig',
  ),
]
final class FrButtonCloseStory
{
  public ?bool $disabled = false;
  public ?string $type = 'button';
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $iconPlace = 'start';
  public ?string $margin = null;
  public ?string $textKey = null;
}
