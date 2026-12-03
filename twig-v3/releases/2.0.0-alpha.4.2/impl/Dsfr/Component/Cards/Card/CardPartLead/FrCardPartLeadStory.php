<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLeadStory',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/fr-card-part-lead.stories.html.twig',
  ),
]
final class FrCardPartLeadStory
{
  public string $title;
  public ?string $titleElement = null;
  public ?string $innerDescription = null;
}
