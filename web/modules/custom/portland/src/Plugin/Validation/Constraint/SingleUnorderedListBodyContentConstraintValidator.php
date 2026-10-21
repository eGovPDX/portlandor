<?php

namespace Drupal\portland\Plugin\Validation\Constraint;

use Dom\HTMLDocument;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the SingleUnorderedListBodyContent constraint.
 */
class SingleUnorderedListBodyContentConstraintValidator extends ConstraintValidator {
  private function addViolation(int $delta, Constraint $constraint): void {
    $this->context->buildViolation($constraint->message)
      ->atPath((string) $delta)
      ->addViolation();
  }

  /**
   * {@inheritdoc}
   */
  public function validate($field, Constraint $constraint): void {
    if (!isset($field)) return;

    /** @var \Drupal\Core\Field\FieldItemListInterface $field */
    foreach ($field as $delta => $item) {
      /** @var \Drupal\Core\Field\FieldItemInterface $item */
      $text = $item->value;
      if (empty($text)) continue;

      $dom = HTMLDocument::createFromString($text, LIBXML_NOERROR);
      // check for more than one ul tag at the root level
      if ($dom->querySelectorAll('body > ul')->length > 1) {
        $this->addViolation($delta, $constraint);
        return;
      }

      // check for any non-ul tags at the root level
      if ($dom->querySelectorAll('body > :not(ul)')->length !== 0) {
        $this->addViolation($delta, $constraint);
        return;
      }

      // check for any nested ul tags
      if ($dom->querySelectorAll('ul ul')->length > 0) {
        $this->addViolation($delta, $constraint);
        return;
      }

      // check for any nested ol tags
      if ($dom->querySelectorAll('ul ol')->length > 0) {
        $this->addViolation($delta, $constraint);
        return;
      }
    }
  }
}
