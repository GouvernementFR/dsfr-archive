<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\CardDownload;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardDownloadStory',
    template: 'Dsfr/Component/Cards/CardDownload/fr-card-download.stories.html.twig',
  ),
]
final class FrCardDownloadStory
{
  public string $id;
  public ?string $href = null;
  public string $title;
  public ?string $download = null;
  public string $extension;
  public string $fileSize;
  public ?string $lang = null;
  public ?string $langCode = null;
  public ?bool $hasIcon = false;
  public ?string $variant = null;
  public ?string $innerDescription = null;
}
