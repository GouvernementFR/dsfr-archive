<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartMetadata;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartMetadataStory',
    template: 'Dsfr/Component/Cards/Card/CardPartMetadata/fr-card-part-metadata.stories.html.twig',
  ),
]
final class FrCardPartMetadataStory
{
  public ?string $iconName = null;
  public ?string $innerHtml = null;
}
