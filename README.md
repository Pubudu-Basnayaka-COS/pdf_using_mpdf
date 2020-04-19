Introduction
------------
* Use this module to convert any HTML to PDF using the mPDF PHP Library.
* HTML <form> is supported -- use this to create editable PDF files.


Requirements
------------
* mPDF(>=7.0.0). Use composer to install the mPDF library
 ```
  composer require 'mpdf/mpdf:^8.0'
 ```
* When the module is installed, mPDF library may not get installed automatically via `composer`


Configuration
-------------
* Settings can be configured in the following places: **admin/config/user-interface/mpdf**
* This is where all the module-specific configuration options can be set
* Set permissions for what roles can generate PDF


API
---
* To generate PDF programmatically from anywhere in your project, use the following:
 ```
   /** @var \Drupal\pdf_using_mpdf\ConvertToPdfInterface $pdf */
   $pdf = \Drupal::service('pdf_using_mpdf.conversion');
   $pdf->convert($html);
 ```

* The Service needs only one parameter, $html >> this is the
  rendered HTML for a content
* By default, this module gives you a tab on node view that enables you to generate PDF
  right away on one-click
* TODO: Create a hook to extend/overwrite mPDF settings per PDF file, as desired

