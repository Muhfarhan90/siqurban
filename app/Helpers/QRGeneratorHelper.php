<?php 

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRGeneratorHelper {

    protected $code;

    public function __construct($string)
    {
        return $this->code = $string;
    }

    public function generate()
    {
        return QrCode::generate($this->code);
    }
}
?>