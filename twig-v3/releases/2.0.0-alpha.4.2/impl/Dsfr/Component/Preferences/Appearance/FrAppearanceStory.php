<?php
declare(strict_types=1);

namespace Dsfr\Component\Preferences\Appearance;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAppearanceStory',
    template: 'Dsfr/Component/Preferences/Appearance/fr-appearance.stories.html.twig',
  ),
]
final class FrAppearanceStory {}
