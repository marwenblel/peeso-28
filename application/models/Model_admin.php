<?php


class Model_admin extends CI_Model
{
    function __construct()
    {
       parent::__construct();

    }

    

    public function updateProfile($userId = null)
	{
		if ($userId) {
			$update_data = array(
				'username' => $this->input->post('username'),
			);

			$this->db->where('id', $userId);
			$status = $this->db->update('users', $update_data);
			
			if ($status) {
				return array('success' => true, 'message' => 'Modifié avec succès');
			} else {
				return array('success' => false, 'message' => 'Erreur lors de la mise à jour du profil.');
			}
			
		}

		return array('success' => false, 'message' => 'ID utilisateur non valide.');
	}



    public function changePhoto($userId, $photoFileName)
	{
		if ($userId) {
			$update_data = array(
				'photo' => $photoFileName
			);

			$this->db->where('id', $userId);
			$status = $this->db->update('users', $update_data);

			if ($status) {
				return array('success' => true, 'message' => 'Modifié avec succès');
			} else {
				return array('success' => false, 'message' => 'Erreur lors de la mise à jour du profil.');
			}
		} else {
			return array('success' => false, 'message' => 'ID utilisateur non valide.');
		}
	}

    public function changePassword($user_id = null)
	{
		if ($user_id) {
			$new_hashed_Password = password_hash($this->input->post('newPassword'), PASSWORD_BCRYPT);
	
            // Mettre à jour le mot de passe 
            $update_data = array(
                'password' => $new_hashed_Password
            );
            $this->db->where('id', $user_id);
            $status = $this->db->update('users', $update_data);

            return ($status == true);	
		}
		return false;
		
	}

    public function getPassword($user_id)
	{
		if ($user_id) {
			$this->db->select('password');
			$this->db->where('id', $user_id);
			$query = $this->db->get('users');

			if ($query->num_rows() == 1) {
				return $query->row()->password;
			}
		}

		return false;
	}

    public function getStoredPassword($userId)
	{
		// Remplacez "users" par le nom de votre table d'utilisateurs si nécessaire
		$query = $this->db->select('password')->where('id', $userId)->get('users');
		if ($query->num_rows() > 0) {
			$row = $query->row();
			return $row->password;
		} else {
			return false; // Gérer le cas où l'utilisateur n'est pas trouvé
		}
	}
	public function getAdminInfo($id = 2){
		return $this->db->select('*')->where('id', $id)->get('users')->row_array();
	}
	public  function getEtudiantWithEstablishment($etudiantId){
        return $this->db->select('e.*,etab.nom as etablissement')->from('etudiants e')
                                     ->join('etablissements etab','e.etablissement_id=etab.id', 'left')   

                                      ->where('e.id',$etudiantId)->get()->row_array();

    }
	public function getStudentByUserId($userId){
		return $this->db->select('e.*')
						->from('users u')
						->join('etudiants e','u.etudiant_id=e.id')
						->where('u.id',$userId)
						->get()
						->row_array()
						;
	}	
	public function getUserCreationRequestsForStructureAppuie(){
		return $this->db->select('s.*,u.id as user_id')
						->from('structures_appuies s')
						->join('users u','s.id=u.structure_appuie_id')
						->where('u.compte_incube',false)
						->get()
						->result_array();
	}
	public function validateUser($userId){
		return $this->db->where('id',$userId)
						->update('users',[
							'compte_incube'=>true
						]);
	}
	public function getStructureapuieByUserId($userId){
		return $this->db->select('e.*')
						->from('users u')
						->join('structures_appuies e','u.structure_appuie_id=e.id')
						->where('u.id',$userId)
						->get()
						->row_array()
						;
	}

	public function createStructureAppuie($stucture){
	    // Validate if at least one domaine is selected
      
        // Insert into 'enseignant' table
        $query = $this->db->insert('structures_appuies', $stucture);

        if ($query) {
            // Get inserted 'enseignant' ID
            $insert_id = $this->db->insert_id();
            
           $type_user = 'structure_appuie';
           
            // Insert data into 'users' table
            $insert_data_users = array(
                'username' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'type' => $type_user,
                'structure_appuie_id' => $insert_id, // Insert the 'enseignant' ID here
                'compte_incube'=>true

            );
            
            $query_users = $this->db->insert('users', $insert_data_users);

            // Check if the 'users' insertion was successful
			return ['success' => true, 'message' => 'Insertion réussie'];
        } else {
            return ['success' => false, 'message' => 'Erreur lors de l\'insertion de l\'enseignant'];
        }
    	

	}
	public function fetchStructureAppuieData(){
		return $this->db->select('e.*')
						->from('users u')
						->join('structures_appuies e','u.structure_appuie_id=e.id')
						
						->get()
						->result_array()
						;
	}
	public function prepareUpdateStuctureAppuie($id){
		$structureAppuie = $this->db->select('s.*,u.username,u.password')->from('structures_appuies s')
												->join('users u','s.id=u.structure_appuie_id')
												 ->where('s.id',$id)->get()->row_array();
		
		return [
			'structure'=>$structureAppuie
		];

	}
	public function updateStructure($structureId, $updateData, $updateUser)
	{
		$this->db->trans_start();
	
		$this->db->where('id', $structureId)->update('structures_appuies', $updateData);
	
		$this->db->where('structure_appuie_id', $structureId)->update('users', $updateUser);
	
		$this->db->trans_complete();
	
		return $this->db->trans_status();
	}
	
	public function deleteStructureAppuie($id) {
		$this->db->trans_start(); // Begin transaction
	
		$this->db->where('id', $id)->delete('structures_appuies');
		$this->db->where('structure_appuie_id', $id)->delete('users');
	
		$this->db->trans_complete(); // Complete transaction
	
		// Check if transaction was successful
		return $this->db->trans_status();
	}

	public function getStructureById($id){
		$id_str = $this->getStrId($id);
		return $this->db->select('*')->from('structures_appuies')->where('id',$id_str['structure_appuie_id'])->get()->row_array();
	}
	public function getStrId($id){
		return $this->db->select('structure_appuie_id')->from('users')->where('id',$id)->get()->row_array();
	}

}