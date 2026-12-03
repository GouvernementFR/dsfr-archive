<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartLegal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartLegalStory',
    template: 'Dsfr/Component/Layout/Footer/FooterPartLegal/fr-footer-part-legal.stories.html.twig',
  ),
]
final class FrFooterPartLegalStory
{
  public ?bool $manageCookie = false;
  public ?bool $displayParameters = false;
  public ?string $innerHtml = null;
}
