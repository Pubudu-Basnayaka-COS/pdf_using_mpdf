<?php

namespace Drupal\pdf_using_mpdf;

use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\node\Entity\NodeType;

/**
 * Generate permissions dynamically for various content types
 *
 * @package Drupal\pdf_using_mpdf
 */
class GeneratePermissions {

  use StringTranslationTrait;

  /**
   * Returns node permissions
   */
  public function generatePermissions() {
    $permissions = [];

    foreach (NodeType::loadMultiple() as $type) {
      $perm = [
        'generate ' . $type->id() . ' pdf' => [
          'title' => $this->t('%type_name: Generate PDF using mPDF', ['%type_name' => $type->label()]),
        ],
      ];

      $permissions += $perm;
    }

    return $permissions;
  }

}
