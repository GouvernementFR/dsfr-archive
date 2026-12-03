<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Accordion;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrAccordionStory',
    template: 'Dsfr/Component/Disclosure/Accordion/fr-accordion.stories.html.twig',
  ),
]
final class FrAccordionStory
{
  public ?int $level = null;
  public ?string $margin = null;
  public ?string $titleElement = null;
  public ?string $title1 = null;
  public ?bool $open1 = null;
  public ?string $content1 = null;
  public ?string $title2 = null;
  public ?bool $open2 = null;
  public ?string $content2 = null;
  public ?string $title3 = null;
  public ?bool $open3 = null;
  public ?string $content3 = null;
}
