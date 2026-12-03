<?php
declare(strict_types=1);

namespace Dsfr\Component\Action\Download;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrDownload',
    template: 'Dsfr/Component/Action/Download/fr-download.html.twig',
  ),
]
final class FrDownload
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
}
