<?php
declare(strict_types=1);

namespace Dsfr\Component\Layout\Footer\FooterPartLegal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrFooterPartLegal',
    template: 'Dsfr/Component/Layout/Footer/FooterPartLegal/fr-footer-part-legal.html.twig',
  ),
]
final class FrFooterPartLegal
{
  public ?bool $manageCookie = false;
  public ?bool $displayParameters = false;
}
