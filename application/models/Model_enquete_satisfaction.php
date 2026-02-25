<?php


class Model_enquete_satisfaction extends CI_Model
{
    function __construct()
    {
       parent::__construct();

    }
    public function createEnqueteSatisfaction($insertedData){
        return $this->db->insert('enquetes_satisfaction_4c',$insertedData);
    }
    public function fetchEnquetesSatisfaction(){
        return $this->db->select('*')->from('enquetes_satisfaction_4c')->get()->result_array();
    }
    public function getDetailsEnquete($id){
        $enquete =  $this->db->select('e.*,etab.nom as etablissement')->from('enquetes_satisfaction_4c e')->join('etablissements etab','e.etablissement_id=etab.id')->where('e.id',$id)->get()->row_array();
        return [
            'enquete'=>$enquete,
        ];
    }
}