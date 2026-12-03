<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Textarea;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrTextareaStory',
    template: 'Dsfr/Component/Input/Textarea/fr-textarea.stories.html.twig',
  ),
]
final class FrTextareaStory
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?string $resize = 'none';
  public ?bool $readonly = false;
  public ?bool $required = null;
  public ?bool $disabled = null;
  public ?bool $invalid = null;
  public ?array $feedbacks = null;
  public ?string $innerHtml = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
}
