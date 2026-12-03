<?php
declare(strict_types=1);

namespace Dsfr\Component\Preferences\Appearance;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAppearance',
    template: 'Dsfr/Component/Preferences/Appearance/fr-appearance.html.twig',
  ),
]
final class FrAppearance {}
