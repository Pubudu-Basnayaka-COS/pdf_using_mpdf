<?php

namespace Drupal\pdf_using_mpdf\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\node\Entity\Node;
use Drupal\pdf_using_mpdf\Conversion\ConvertToPdf;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;

class GeneratePdf extends ControllerBase {

  /**
   * @var EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * @var ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * @var ConvertToPdf
   */
  protected $convertToPdf;

  /**
   * Inject ConvertToPdf service.
   */
  public function __construct(ConvertToPdf $convert, EntityTypeManagerInterface $entityTypeManager, ModuleHandlerInterface $moduleHandler) {
    $this->convertToPdf = $convert;
    $this->entityTypeManager = $entityTypeManager;
    $this->moduleHandler = $moduleHandler;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('pdf_using_mpdf.conversion'),
      $container->get('entity_type.manager'),
      $container->get('module_handler')
    );
  }

  /**
   * @param Node $node
   * @return array
   */
  public function generate($node = NULL) {
    $output = '';

    if ($node->id()) {
      $view = $this->entityTypeManager->getViewBuilder('node')->view($node);
      $renderedNode = render($view)->__toString();

      // Let other modules alter HTML for PDF generation of current node
      $this->moduleHandler->alter('html_for_pdf', $renderedNode);

      // Let other modules alter and overwrite mPDF settings
      $settings = $this->convertToPdf->getConfig();
      $this->moduleHandler->alter('mpdf_settings', $settings);

      $output = $this->convertToPdf->convert($renderedNode);
    }

    return $output;
  }

}
