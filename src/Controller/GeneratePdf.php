<?php

namespace Drupal\pdf_using_mpdf\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\Entity\Node;
use Drupal\pdf_using_mpdf\Conversion\ConvertToPdf;
use Symfony\Component\DependencyInjection\ContainerInterface;

class GeneratePdf extends ControllerBase {

  /**
   * @var EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * @var ConvertToPdf
   */
  private $convertToPdf;

  /**
   * Inject ConvertToPdf service.
   */
  public function __construct(ConvertToPdf $convert, EntityTypeManagerInterface $entityTypeManager) {
    $this->convertToPdf = $convert;
    $this->entityTypeManager = $entityTypeManager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('pdf_using_mpdf.conversion'),
      $container->get('entity_type.manager')
    );
  }

  /**
   * @param Node $node
   * @return array
   */
  public function generate($node = NULL) {
    $output = '';

    if ($node) {
      $node_view = $this->entityTypeManager->getViewBuilder('node')->view($node);
      $renderedNode = render($node_view);
      $output = $this->convertToPdf->convert($renderedNode);
    }

    return $output;
  }

}
