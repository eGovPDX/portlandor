<?php

namespace Drupal\portland\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Ensures that the body content only contains a single unordered list.
 * E.g. for enforcing a key points or take action field to be a single unordered list.
 */
#[Constraint(
  id: 'SingleUnorderedListBodyContent',
  label: new TranslatableMarkup('Body content in a single unordered list', [], ['context' => 'Validation']),
  type: ['text_long'],
)]
class SingleUnorderedListBodyContentConstraint extends SymfonyConstraint
{
  /**
   * Violation messages.
   */
  public string $bulletedListMessage = 'All content must be within a single-level bulleted list. Make sure there are no empty lines, embeds, or text outside of the list.';
  public string $formattingMessage = 'Formatting such as bold, italic, or line breaks are not allowed.';
}
