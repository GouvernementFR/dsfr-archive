<?php
declare(strict_types=1);

namespace Dsfr\Component\Cards\CardDownload;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrCardDownload',
    template: 'Dsfr/Component/Cards/CardDownload/fr-card-download.html.twig',
  ),
]
final class FrCardDownload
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
}
