<?php
declare(strict_types=1);

namespace Dsfr\Component\Disclosure\Modal;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrModalStory',
    template: 'Dsfr/Component/Disclosure/Modal/fr-modal.stories.html.twig',
  ),
]
final class FrModalStory
{
  public string $id;
  public string $title;
  public ?string $placement = 'default';
  public ?array $classList = null;
  public ?string $innerHtml = null;
}
