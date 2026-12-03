<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartLead\CardPartLeadExternal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartLeadExternalStory',
    template: 'Dsfr/Component/Cards/Card/CardPartLead/CardPartLeadExternal/fr-card-part-lead-external.stories.html.twig',
  ),
]
final class FrCardPartLeadExternalStory
{
  public string $title;
  public ?string $titleElement = null;
  public ?string $href = null;
  public ?bool $disabled = false;
  public ?string $rel = null;
  public ?string $innerDescription = null;
}
