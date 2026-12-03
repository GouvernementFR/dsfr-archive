<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead\CardPartLeadInternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLeadInternalStory',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/CardPartLeadInternal/fr-card-part-lead-internal.stories.html.twig',
  ),
]
final class FrCardPartLeadInternalStory
{
  public ?bool $isCurrent = false;
  public string $title;
  public ?string $titleElement = null;
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $innerDescription = null;
}
