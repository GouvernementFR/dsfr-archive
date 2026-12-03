<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\Card\CardPartMetadataGroup;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardPartMetadataGroupStory',
    template: 'Dsfr/Component/Cards/Card/CardPartMetadataGroup/fr-card-part-metadata-group.stories.html.twig',
  ),
]
final class FrCardPartMetadataGroupStory
{
  public ?string $axis = 'block';
  public ?string $metadata1IconName = null;
  public ?string $metadata1InnerHtml = null;
  public ?string $metadata2IconName = null;
  public ?string $metadata2InnerHtml = null;
}
