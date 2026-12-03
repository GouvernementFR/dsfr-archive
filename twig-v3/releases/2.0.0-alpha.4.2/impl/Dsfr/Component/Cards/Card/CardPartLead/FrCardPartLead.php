<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLead',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/fr-card-part-lead.html.twig',
  ),
]
final class FrCardPartLead
{
  public string $title;
  public ?string $titleElement = null;
}
