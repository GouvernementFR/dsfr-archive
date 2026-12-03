<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\Textarea;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeTextarea\Constant\TextareaResize;

#[
  AsTwigComponent(
    'FrTextarea',
    template: 'Dsfr/Component/Input/Textarea/fr-textarea.html.twig',
  ),
]
final class FrTextarea
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?string $resize = TextareaResize::NONE;
  public ?bool $readonly = false;
  public ?bool $required = null;
  public ?bool $disabled = null;
  public ?bool $invalid = null;
  public ?array $feedbacks = null;
}
