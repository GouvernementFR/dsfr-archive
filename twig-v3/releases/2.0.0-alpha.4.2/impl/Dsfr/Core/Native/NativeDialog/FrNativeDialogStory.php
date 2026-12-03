<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeDialog;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeDialogStory',
    template: 'Dsfr/Core/Native/NativeDialog/fr-native-dialog.stories.html.twig',
  ),
]
final class FrNativeDialogStory
{
  public ?string $id = null;
  public ?string $closedBy = null;
}
