<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Button\ButtonClose;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeButton\Constant\ButtonType;
use Dsfr\Core\Artwork\Icon\Constant\IconPlace;

#[
  AsTwigComponent(
    'FrButtonClose',
    template: 'Dsfr/Component/Action/Button/ButtonClose/fr-button-close.html.twig',
  ),
]
final class FrButtonClose
{
  public ?bool $disabled = false;
  public ?string $type = ButtonType::BUTTON;
  public ?string $command = null;
  public ?string $commandFor = null;
  public ?string $iconPlace = IconPlace::START;
  public ?string $margin = null;
  public ?string $textKey = null;
  public mixed $attrs = null;
}
