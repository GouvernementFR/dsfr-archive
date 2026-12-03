<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartFat;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartFat',
    template: 'Dsfr/Component/Layout/Footer/FooterPartFat/fr-footer-part-fat.html.twig',
  ),
]
final class FrFooterPartFat {}
