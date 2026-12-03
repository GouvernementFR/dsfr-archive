<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Dialog;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDialogStory',
    template: 'Dsfr/Component/Disclosure/Dialog/fr-dialog.stories.html.twig',
  ),
]
final class FrDialogStory
{
  public string $id;
  public string $title;
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
