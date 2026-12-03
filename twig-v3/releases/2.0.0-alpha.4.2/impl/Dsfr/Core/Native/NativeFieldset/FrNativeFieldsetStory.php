<?php
declare(strict_types=1);

namespace Dsfr\Core\Native\NativeFieldset;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrNativeFieldsetStory',
    template: 'Dsfr/Core/Native/NativeFieldset/fr-native-fieldset.stories.html.twig',
  ),
]
final class FrNativeFieldsetStory {}
