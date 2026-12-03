<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartFatList;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartFatListStory',
    template: 'Dsfr/Component/Layout/Footer/FooterPartFatList/fr-footer-part-fat-list.stories.html.twig',
  ),
]
final class FrFooterPartFatListStory
{
  public string $title;
  public ?string $href = null;
  public ?string $titleElement = null;
  public ?string $innerHtml = null;
}
