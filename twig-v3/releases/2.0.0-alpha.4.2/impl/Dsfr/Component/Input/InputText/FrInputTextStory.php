<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\InputText;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrInputTextStory',
    template: 'Dsfr/Component/Input/InputText/fr-input-text.stories.html.twig',
  ),
]
final class FrInputTextStory
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?string $value = null;
  public ?string $type = 'text';
  public ?string $icon = null;
  public ?bool $disabled = null;
  public ?bool $readonly = null;
  public ?bool $required = null;
  public ?bool $invalid = null;
  public ?array $feedbacks = null;
  public ?string $innerHtml = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
}
