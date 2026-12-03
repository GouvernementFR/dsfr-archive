<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartFatList;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartFatList',
    template: 'Dsfr/Component/Layout/Footer/FooterPartFatList/fr-footer-part-fat-list.html.twig',
  ),
]
final class FrFooterPartFatList
{
  public string $title;
  public ?string $href = null;
  public ?string $titleElement = null;
}
