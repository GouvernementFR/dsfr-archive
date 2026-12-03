<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Select;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[
  AsTwigComponent(
    'FrSelectStory',
    template: 'Dsfr/Component/Input/Select/fr-select.stories.html.twig',
  ),
]
final class FrSelectStory
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?bool $required = null;
  public ?bool $disabled = null;
  public ?bool $invalid = null;
  public ?array $options = null;
  public ?array $feedbacks = null;
  public ?string $innerHtml = null;
  public ?string $innerLabel = null;
  public ?string $innerFeedback = null;
}
