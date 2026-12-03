<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartFat;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartFatStory',
    template: 'Dsfr/Component/Layout/Footer/FooterPartFat/fr-footer-part-fat.stories.html.twig',
  ),
]
final class FrFooterPartFatStory
{
  public ?string $innerHtml = null;
  public mixed $children = null;
}
