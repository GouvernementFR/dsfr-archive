<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Accordion\AccordionItem;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAccordionItem',
    template: 'Dsfr/Component/Disclosure/Accordion/AccordionItem/fr-accordion-item.html.twig',
  ),
]
final class FrAccordionItem
{
  public string $id;
  public string $title;
  public ?bool $open = false;
  public ?string $titleElement = null;
}
