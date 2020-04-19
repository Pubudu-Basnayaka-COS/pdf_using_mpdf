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
* When the module is installed, mPDF library is not installed automatically.
  Use the above `composer` command to install the library from the directory containing your `composer.json`


Configuration
-------------
* Settings can be configured in the following places: **admin/config/user-interface/mpdf**
* This is where all the module-specific configuration options can be set
* Set permissions for what roles can generate PDF


API
---
* The PDF generation service needs only one parameter, `$html` is the rendered HTML.
  To generate PDF programmatically from anywhere in your project, use the following:
 ```
   /** @var \Drupal\pdf_using_mpdf\ConvertToPdfInterface $pdf */
   $pdf = \Drupal::service('pdf_using_mpdf.conversion');
   $pdf->convert($html);
 ```
* To alter Node HTML before generating PDF file
```
    function hook_html_for_pdf_alter(&$html) {
        ...
    }
```
* To alter mPDF configuration and settings before generating PDF file
```
    function hook_mpdf_settings_alter(&$settings) {
        ...
    }
```
