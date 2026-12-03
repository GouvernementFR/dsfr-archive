<?php
declare(strict_types=1);

namespace Dsfr\Component\Input\InputText;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Dsfr\Core\Native\NativeInputText\Constant\InputTextType;

#[
  AsTwigComponent(
    'FrInputText',
    template: 'Dsfr/Component/Input/InputText/fr-input-text.html.twig',
  ),
]
final class FrInputText
{
  public string $id;
  public ?string $label = null;
  public ?string $hint = null;
  public ?string $name = null;
  public ?string $value = null;
  public ?string $type = InputTextType::TEXT;
  public ?string $icon = null;
  public ?bool $disabled = null;
  public ?bool $readonly = null;
  public ?bool $required = null;
  public ?bool $invalid = null;
  public ?array $feedbacks = null;
}
