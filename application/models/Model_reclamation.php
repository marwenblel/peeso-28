<?php







class Model_reclamation extends CI_Model
{



    public function __construct()
    {
        parent::__construct();
    }
    public function createReclamation($reclamation){
        return $this->db->insert('reclamations',$reclamation);
    }
    public function getAllReclamations(){
        return $this->db->select('*')->from('reclamations')->get()->result_array();


    }
}