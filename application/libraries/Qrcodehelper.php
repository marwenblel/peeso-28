<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');  
 
require_once 'qr-code/vendor/autoload.php';

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeHelper
{
  private $qrcode;
  private $options;
 public function __construct()
 {
   
 } 
 public function getImage($data){
    $qrCodeOptions = new QROptions([
      'version'      => 5,          // QR code version (size)
      'eccLevel'     => QRCode::ECC_L, // Error correction level
      'outputType'   => QRCode::OUTPUT_IMAGE_PNG, // Output format
      'scale'        => 2,          // Scale factor
  ]);
    $this->qrcode = new QRCode($qrCodeOptions); 
    return $this->qrcode->render($data);
 }
 
}

?>