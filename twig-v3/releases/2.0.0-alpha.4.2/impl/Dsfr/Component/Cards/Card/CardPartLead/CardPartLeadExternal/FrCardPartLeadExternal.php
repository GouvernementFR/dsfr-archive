<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead\CardPartLeadExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLeadExternal',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/CardPartLeadExternal/fr-card-part-lead-external.html.twig',
  ),
]
final class FrCardPartLeadExternal
{
  public string $title;
  public ?string $titleElement = null;
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
}
