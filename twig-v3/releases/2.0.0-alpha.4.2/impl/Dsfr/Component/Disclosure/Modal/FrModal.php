<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Modal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Component\Disclosure\Modal\Constant\ModalPlacement;

#[
  AsTwigComponent(
    'FrModal',
    template: 'Dsfr/Component/Disclosure/Modal/fr-modal.html.twig',
  ),
]
final class FrModal
{
  public string $id;
  public string $title;
  public ?string $placement = ModalPlacement::DEFAULT;
  public ?array $classList = null;
  public mixed $attrs = null;
}
