<?php







class Model_partenaire extends CI_Model
{



    public function __construct()
    {



        parent::__construct();
    }

    public function getAllActivePartenaires(){
        return $this->db->select('*')->from('partenaires')
                        ->where('active', 1)
                        ->get()->result_array();
    }
    public function createPartenaire($logo){
        $insert_data = array(
            'nom' => $this->input->post('nom'),
            'activite' => $this->input->post('activite'),
            'url' => $this->input->post('url'),
            'logo' => $logo
        );

        $query = $this->db->insert('partenaires', $insert_data);

        if($query){
            return ['success' => true,'message' => "Ajout du partenaire avec succès"];
        }
        else {
            return ['success' => false,'message' => "Erreur lors d'ajout du partenaire"];
        }
    }

    public function updatePartenaireData($id, $data) {
        return $this->db->where('id', $id)->update('partenaires', $data);
        
    }

    public function removePartenaire($subjectId){
        if ($subjectId) {
            $this->db->where('id', $subjectId);
            $result = $this->db->delete('partenaires');
            return ($result === true ? true : false);
        }
    }
    public function validatePartenaire($id, $update_data) {
        $this->db->where('id', $id);
        $status = $this->db->update('partenaires', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }
    }
    public function fetchPartenaireData(){
        return $this->db->select('*')
                        ->from('partenaires')
                        ->get()
                        ->result_array();    
    }
    public function fetchPartenaireDataActive(){
        return $this->db->select('*')
                        ->from('partenaires')
                        ->where('active', true)
                        ->get()
                        ->result_array();    
    }
    public function getPartenaire($id){
        return $this->db->select('*')
                        ->from('partenaires')
                        ->where('id', $id)
                        ->get()
                        ->row_array();    
    }

    public function createProjet($image){
        $insert_data = array(
            'nom' => $this->input->post('nom'),
            'description' => $this->input->post('description'),
            'image' => $image
        );

        $query = $this->db->insert('pjt', $insert_data);

        if($query){
            return ['success' => true,'message' => "Ajout du projet avec succès"];
        }
        else {
            return ['success' => false,'message' => "Erreur lors d'ajout du projet"];
        }
    }

    public function updateProjetData($id, $data) {
        return $this->db->where('id', $id)->update('pjt', $data);
    }

    public function removeProjet($subjectId){
        if ($subjectId) {
            $this->db->where('id', $subjectId);
            $result = $this->db->delete('pjt');
            return ($result === true ? true : false);
        }
    }
   
    public function fetchProjetData(){
        return $this->db->select('*')
                        ->from('pjt')
                        ->get()
                        ->result_array();    
    }
    public function getProjet($id){
        return $this->db->select('*')
                        ->from('pjt')
                        ->where('id', $id)
                        ->get()
                        ->row_array();    
    }

}