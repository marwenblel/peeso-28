<?php







class Model_pages extends CI_Model
{
    public function __construct()
    {
        $this->load->library('qrcodehelper');
        parent::__construct();
    }


    public function getPageQrCode($page){

        $qrCode = new Qrcodehelper();
        return  $qrCode->getImage($page);
    }
    
}