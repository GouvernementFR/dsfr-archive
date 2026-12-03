<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Accordion;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAccordion',
    template: 'Dsfr/Component/Disclosure/Accordion/fr-accordion.html.twig',
  ),
]
final class FrAccordion
{
  public ?int $level = null;
  public ?string $margin = null;
}
