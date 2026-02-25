<?php

class Model_emploi_stage extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function createOffre($file_name)
    {
        $insert_data = array(
            'titre' => $this->input->post('titre', true),
            'entreprise' => $this->input->post('entreprise', true),
            'adresse' => $this->input->post('adresse', true),
            'description' => $this->input->post('description', true),
            'date_publication' => date('Y-m-d'),
            'type' => $this->input->post('type', true),
            'mobilite' => $this->input->post('mobilite', true),
            'salon_id' => $this->input->post('salon_id', true),
            'carriere_id' => $this->input->post('carriere_id', true),
            'url' => $this->input->post('url', true),
            'file_offre' => $file_name
        );

        $query = $this->db->insert('stage_emploi', $insert_data);

        if ($query) {
            return ['success' => true, 'message' => "Ajout de l'offre avec succès"];
        } else {
            return ['success' => false, 'message' => "Erreur lors d'ajout de l'offre"];
        }
    }
    public function postuler()
    {
        $nom = $this->input->post('nom');
        $prenom = $this->input->post('prenom');
        $tel = $this->input->post('tel');
        $email = $this->input->post('email');
        $offre_id = $this->input->post('offre_id');

        // Insert candidate
        $insert_data = [
            'nom'      => $nom,
            'prenom'   => $prenom,
            'tel'      => $tel,
            'email'    => $email,
            'cv'       => 'see emploi_cv_files table',
            'offre_id' => $offre_id,
        ];

        $pst = $this->db->insert('postuler', $insert_data);

        if ($pst) {

            $inserted_id = $this->db->insert_id();

            // Upload CV(s)
            if (!empty($_FILES['cv']['name'][0])) {

                $config['upload_path'] = './assets/assets/cv/';
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size'] = 2048;

                $this->load->library('upload');

                foreach ($_FILES['cv']['name'] as $key => $name) {

                    // Remap file for CI upload
                    $_FILES['file']['name'] = $_FILES['cv']['name'][$key];
                    $_FILES['file']['type'] = $_FILES['cv']['type'][$key];
                    $_FILES['file']['tmp_name'] = $_FILES['cv']['tmp_name'][$key];
                    $_FILES['file']['error'] = $_FILES['cv']['error'][$key];
                    $_FILES['file']['size'] = $_FILES['cv']['size'][$key];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $fileData = $this->upload->data();
                        $cvName = $fileData['file_name'];

                        // Insert file record
                        $this->addEmploiStageFile([
                            'offre_id'    => $offre_id,
                            'poster_id'   => $inserted_id,
                            'file_name'   => $cvName,
                            'uploaded_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }
        }

        return $pst;
    }


    public function addEmploiStageFile($data)
    {
        return $this->db->insert('emploi_cv_files', $data);
    }
    public function dejaPostule($email, $offre_id)
    {
        $this->db->where('email', $email);
        $this->db->where('offre_id', $offre_id);
        $query = $this->db->get('postuler'); // Remplace par ta table réelle
        return $query->num_rows() > 0;
    }

    public function createOffreDept($file_name)
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $insert_data = array(
            'titre' => $this->input->post('titre', true),
            'entreprise' => $this->input->post('entreprise', true),
            'adresse' => $this->input->post('adresse', true),
            'description' => $this->input->post('description', true),
            'date_publication' => date('Y-m-d'),
            'type' => $this->input->post('type', true),
            'etab_id' => $dept_id,
            'mobilite' => $this->input->post('mobilite', true),
            'salon_id' => $this->input->post('salon_id', true),
            'carriere_id' => $this->input->post('carriere_id', true),
            'url' => $this->input->post('url', true),
            'file_offre' => $file_name
        );

        $query = $this->db->insert('stage_emploi', $insert_data);

        if ($query) {
            return ['success' => true, 'message' => "Ajout de l'offre avec succès"];
        } else {
            return ['success' => false, 'message' => "Erreur lors d'ajout de l'offre"];
        }
    }

    public function createOffreStr($file_name)
    {
        $str_id = $this->session->userdata()['logged']['structure_appuie_id'];
        $insert_data = array(
            'titre' => $this->input->post('titre', true),
            'entreprise' => $this->input->post('entreprise', true),
            'adresse' => $this->input->post('adresse', true),
            'description' => $this->input->post('description', true),
            'date_publication' => date('Y-m-d'),
            'type' => $this->input->post('type', true),
            'structure_appuie_id' => $str_id,
            'mobilite' => $this->input->post('mobilite', true),
            'salon_id' => $this->input->post('salon_id', true),
            'carriere_id' => $this->input->post('carriere_id', true),
            'url' => $this->input->post('url', true),
            'file_offre' => $file_name
        );

        $query = $this->db->insert('stage_emploi', $insert_data);

        if ($query) {
            return ['success' => true, 'message' => "Ajout de l'offre avec succès"];
        } else {
            return ['success' => false, 'message' => "Erreur lors d'ajout de l'offre"];
        }
    }
    public function fetchOffreData($offer_type = null)
    {
        $this->db->select('se.*, jc.titre AS journee_titre, s.titre AS salon_titre')
            ->from('stage_emploi se')
            ->join('journee_carriere jc', 'se.carriere_id = jc.id', 'left')
            ->join('salon_emploi s', 'se.salon_id = s.id', 'left');

        if (!empty($offer_type)) {
            $this->db->where('se.type', $offer_type);
        }

        $query = $this->db->get();

        return $query->result_array();
    }
    public function fetchCandidatureData($offre_id)
    {
        $this->db->select('p.*')
            ->from('postuler p')
            ->where('p.offre_id', $offre_id);


        $query = $this->db->get();

        return $query->result_array();
    }

    public function fetchOffreDataStr($offer_type, $str_id)
    {
        $this->db->select('*')->from('stage_emploi');
        $this->db->where('structure_appuie_id', $str_id);

        if (!empty($offer_type)) {
            $this->db->where('type', $offer_type);
        }

        $query = $this->db->get();

        return $query->result_array();
    }

    public function getAllOffres()
    {
        $this->db->from('stage_emploi');

        $this->db->group_start()
            ->where('carriere_id IS NULL', null, false)
            ->or_where('carriere_id', 0)
            ->group_end();

        $this->db->group_start()
            ->where('salon_id IS NULL', null, false)
            ->or_where('salon_id', 0)
            ->group_end();

        $this->db->order_by('id', 'DESC');

        return $this->db->get()->result_array();
    }

    public function getAllOffresDept($etab_id)
    {
        $this->db->select('*')->from('stage_emploi')
            ->where('etab_id', $etab_id)
            ->where('carriere_id IS NULL', null, false)
            ->where('salon_id IS NULL', null, false);
        // if (!empty($offer_type)) {
        //     $this->db->where('type', $offer_type);
        // }

        $query = $this->db->get();

        return $query->result_array();
    }

    public function getMobiliteOffres()
    {
        $this->db->select('*')->from('stage_emploi')->where('mobilite', true);

        $query = $this->db->get();

        return $query->result_array();
    }


    public function getOffre($id)
    {
        return $this->db
            ->select('se.*, jc.titre AS journee_titre, s.titre AS salon_titre')
            ->from('stage_emploi se')
            ->join('journee_carriere jc', 'se.carriere_id = jc.id', 'left')
            ->join('salon_emploi s', 'se.salon_id = s.id', 'left')
            ->where('se.id', $id) // <-- important : préciser l’alias
            ->get()
            ->row_array();
    }

    public function getOffreFiles($poster_id, $offer_id)
    {
        return $this->db
            ->select('*')
            ->from('emploi_cv_files')
            ->where([
                'poster_id' => $poster_id,
                'offre_id' => $offer_id
            ]) // <-- important : préciser l’alias
            ->get()
            ->result_array();
    }

    public function getOffreFront($id)
    {
        return $this->db->select('se.*, sa.nom, sa.email, sa.phone')
            ->from('stage_emploi se')
            ->join('structures_appuies sa', 'se.structure_appuie_id = sa.id', 'left')
            ->where('se.id', $id)
            ->get()
            ->row_array();
    }

    public function updateOffreData($id)
    {

        $validator = array('success' => false, 'message' => array());

        $this->form_validation->set_rules('edit_titre', 'titre', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s@_.]+$/u]');

        if ($this->form_validation->run() === true) {

            $update_data_offre = array(
                'titre' => $this->input->post('edit_titre'),
                'entreprise' => $this->input->post('edit_entreprise'),
                'adresse' => $this->input->post('edit_adresse'),
                'description' => $this->input->post('edit_description'),
                'date_publication' => date('Y-m-d'),
                'type' => $this->input->post('edit_type'),
                'mobilite' => $this->input->post('edit_mobilite')
            );
            $this->db->where('id', $id);
            $status_offre = $this->db->update('stage_emploi', $update_data_offre);

            if ($status_offre) {
                $validator['success'] = true;
                return true;
            } else {
                $validator['message'] = 'Échec de la mise à jour de l\'offre.';
                return false;
            }
        } else {
            $validator['message'] = validation_errors();
            return false;
        }
    }
    public function removeOffre($subjectId)
    {
        if ($subjectId) {
            $this->db->where('id', $subjectId);
            $result = $this->db->delete('stage_emploi');
            return ($result === true ? true : false);
        }
    }
    public function fetchOffreDataDept($offer_type, $dept_id)
    {
        // Select all columns from the 'stage_emploi' table
        $this->db->select('*')->from('stage_emploi');

        // Add a condition for the 'dept_id' field (mandatory filter)
        $this->db->where('etab_id', $dept_id);

        // Add a condition for the 'type' field if $offer_type is provided
        if (!empty($offer_type)) {
            $this->db->where('type', $offer_type);
        }

        // Execute the query
        $query = $this->db->get();

        // Return the result as an array
        return $query->result_array();
    }
}
