<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead\CardPartLeadInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLeadInternal',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/CardPartLeadInternal/fr-card-part-lead-internal.html.twig',
  ),
]
final class FrCardPartLeadInternal
{
  public ?bool $isCurrent = false;
  public string $title;
  public ?string $titleElement = null;
  public ?string $href = null;
  public ?bool $disabled = false;
}
