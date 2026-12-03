<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Download;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDownloadStory',
    template: 'Dsfr/Component/Action/Download/fr-download.stories.html.twig',
  ),
]
final class FrDownloadStory
{
  public ?string $download = null;
  public ?string $rel = null;
  public ?string $langCode = null;
  public string $id;
  public string $title;
  public string $extension;
  public string $fileSize;
  public ?string $lang = null;
  public ?string $href = null;
  public ?bool $hasIcon = false;
  public ?string $innerDescription = null;
}
