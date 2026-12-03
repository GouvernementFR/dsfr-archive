<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Dialog;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDialog',
    template: 'Dsfr/Component/Disclosure/Dialog/fr-dialog.html.twig',
  ),
]
final class FrDialog
{
  public string $id;
  public string $title;
  public ?array $classList = null;
  public mixed $attrs = null;
}
