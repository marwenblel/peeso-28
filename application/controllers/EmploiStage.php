<?php
class EmploiStage extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_emploi_stage');
        $this->load->database();
        $this->load->library('session');
        $this->load->model('model_admin');
        $this->load->model('Model_news');
    }

    public function createOffre()
    {

        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'titre',
                'label' => 'titre',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9\'\- ]+$/]'
            ),
        );



        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');

        if ($this->form_validation->run() === true) {

            // Handle file upload
            $file_name = '';
            if (!empty($_FILES['file_offre']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE; // Encrypt filename for security

                $this->load->library('upload', $config);

                // if ($this->upload->do_upload('file_offre')) {
                    $upload_data = $this->upload->data();
                    $file_name = $upload_data['file_name'];
                // } else {
                //     $validator['success'] = false;
                //     $validator['messages'] = $this->upload->display_errors('', '');
                //     header('Content-Type: application/json; charset=utf-8');
                //     echo json_encode($validator);
                //     return;
                // }
            }

            $attendance = $this->model_emploi_stage->createOffre($file_name);
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout offre avec succès.';
            } else {
                $validator['success'] = false;
                $validator['messages'] = 'Erreur lors de l\'ajout';
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['messages'][$key] = form_error($key);
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    /*    public function postuler()
    {
       
        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'nom',
                'rules' => 'required',

            )
        );
    
    
    
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');
    
        if ($this->form_validation->run() === true) {
          
            $attendance = $this->model_emploi_stage->postuler();
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout avec succès.';

            } else {
                $validator['success'] = false;
                $validator['messages'] = 'Erreur lors de l\'ajout postuler 2 ';
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['messages'][$key] = form_error($key);
            }
        }

       
         ob_clean(); 
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($validator);
    exit; //
    }*/
    public function postuler()
    {
        $validator = array('success' => false, 'messages' => array());

        // Validation du formulaire
        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required',
            ),
            array(
                'field' => 'prenom',
                'label' => 'Prénom',
                'rules' => 'required',
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'required|valid_email',
            ),
            array(
                'field' => 'tel',
                'label' => 'Téléphone',
                'rules' => 'required',
            ),
            array(
                'field' => 'offre_id',
                'label' => 'Offre',
                'rules' => 'required|integer',
            )
        );

        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');

        if ($this->form_validation->run() === true) {

            // Vérifier si le candidat a déjà postulé
            $email = $this->input->post('email');
            $offre_id = $this->input->post('offre_id');

            if ($this->model_emploi_stage->dejaPostule($email, $offre_id)) {
                $validator['success'] = false;
                $validator['messages'] = 'Vous avez déjà postulé à cette offre.';
            } else {
                // Créer la candidature
                $attendance = $this->model_emploi_stage->postuler();
                if ($attendance) {
                    $validator['success'] = true;
                    $validator['messages'] = 'Candidature envoyée avec succès.';
                } else {
                    $validator['success'] = false;
                    $validator['messages'] = 'Erreur lors de l\'ajout de la candidature.';
                }
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['messages'][$key] = form_error($key);
            }
        }

        // Renvoyer JSON propre
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
        exit;
    }


    public function createOffreDept()
    {

        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'titre',
                'label' => 'titre',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9\'\- ]+$/]'
            ),
        );



        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');

        if ($this->form_validation->run() === true) {

            // Handle file upload
            $file_name = '';
            if (!empty($_FILES['file_offre']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE; // Encrypt filename for security

                $this->load->library('upload', $config);

                // if ($this->upload->do_upload('file_offre')) {
                    $upload_data = $this->upload->data();
                    $file_name = $upload_data['file_name'];
                // } else {
                //     $validator['success'] = false;
                //     $validator['messages'] = $this->upload->display_errors('', '');
                //     header('Content-Type: application/json; charset=utf-8');
                //     echo json_encode($validator);
                //     return;
                // }
            }

            $attendance = $this->model_emploi_stage->createOffreDept($file_name);
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout offre avec succès.';
            } else {
                $validator['success'] = false;
                $validator['messages'] = 'Erreur lors de l\'ajout';
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['messages'][$key] = form_error($key);
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }

    public function createOffreStr()
    {

        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'titre',
                'label' => 'titre',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9\'\- ]+$/]'
            ),
        );



        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');

        if ($this->form_validation->run() === true) {

            // Handle file upload
            $file_name = '';
            if (!empty($_FILES['file_offre']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE; // Encrypt filename for security

                $this->load->library('upload', $config);

                // if ($this->upload->do_upload('file_offre')) {
                    $upload_data = $this->upload->data();
                    $file_name = $upload_data['file_name'];
                // } else {
                //     $validator['success'] = false;
                //     $validator['messages'] = $this->upload->display_errors('', '');
                //     header('Content-Type: application/json; charset=utf-8');
                //     echo json_encode($validator);
                //     return;
                // }
            }

            $attendance = $this->model_emploi_stage->createOffreStr($file_name);
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout offre avec succès.';
            } else {
                $validator['success'] = false;
                $validator['messages'] = 'Erreur lors de l\'ajout';
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['messages'][$key] = form_error($key);
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    public function fetchOffreData()
    {
        $offer_type = $this->input->get('offre_type'); // Correct parameter key


        $moduleData = $this->model_emploi_stage->fetchOffreData($offer_type);
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {
            $button = '
                <div class="actions d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-primary action-button "style="margin-right:2px;" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal">
                        <i class="icofont-eye" style="font-size:12px;"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-warning action-button"style="margin-right:2px;" data-toggle="modal" data-target="#updateSubjectModal" onclick="updateSubject(' . $value['id'] . ')">
                        <i class="icofont-edit" style="font-size:12px;"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger action-button" style="margin-right:2px;"data-toggle="modal" data-target="#removeSubjectModal" onclick="removeSubject(' . $value['id'] . ')">
                        <i class="icofont-trash" style="font-size:12px;"></i>
                    </button>
                       <a href="candidature?id_offre=' . $value['id'] . '" class="btn btn-sm btn-info action-button">
        <i class="icofont-list" style="font-size:12px;"></i>
    </a>

                </div>
            ';

            $result['data'][$key] = array(
                $value['id'],
                $value['titre'],
                $value['entreprise'],
                $value['adresse'],
                $value['date_publication'],
                !empty($value['salon_titre'])
                    ? 'Salon : ' . htmlspecialchars($value['salon_titre'])
                    : (!empty($value['journee_titre'])
                        ? 'Journée Carrière : ' . htmlspecialchars($value['journee_titre'])
                        : ''),


                $button
            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchCandidatureData()
    {
        $id_offre = $this->input->get('id_offre'); // Correct parameter key


        $moduleData = $this->model_emploi_stage->fetchCandidatureData($id_offre);
        $result = array('data' => array());



        foreach ($moduleData as $key => $value) {

            $cvButton = '';
            // if (!empty($value['cv'])) {
            // $cvButton = '<a href="' . base_url('assets/assets/cv/' . $value['cv']) . '" target="_blank" class="btn  btn-info ">
            //     <i class="icofont-file-pdf" ></i> 
            //  </a>';

            $cvButton = '<button type="button" class="btn btn-sm btn-primary action-button m-1" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ',' . $id_offre . ')" data-toggle="modal">
                        <i class="icofont-file-pdf"></i>
                    </button>';
            // } else {
            //     $cvButton = '<span class="text-muted">N/A</span>';
            // }
            $result['data'][$key] = array(
                $value['id'],
                $value['nom'],
                $value['prenom'],
                $value['email'],
                $value['tel'],
                $cvButton
            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchOffreDataStr()
    {
        $offer_type = $this->input->get('offre_type'); // Correct parameter key
        $str_id = $this->session->userdata()['logged']['structure_appuie_id'];

        $moduleData = $this->model_emploi_stage->fetchOffreDataStr($offer_type, $str_id);
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {
            $button = '
                <div class="actions d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-primary action-button m-1" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal">
                        <i class="icofont-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-warning action-button m-1" data-toggle="modal" data-target="#updateSubjectModal" onclick="updateSubject(' . $value['id'] . ')">
                        <i class="icofont-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger action-button m-1" data-toggle="modal" data-target="#removeSubjectModal" onclick="removeSubject(' . $value['id'] . ')">
                        <i class="icofont-trash"></i>
                    </button>
                </div>
            ';

            $result['data'][$key] = array(
                $value['id'],
                $value['titre'],
                $value['entreprise'],
                $value['adresse'],
                $value['date_publication'],
                !empty($value['salon_titre'])
                    ? 'Salon : ' . htmlspecialchars($value['salon_titre'])
                    : (!empty($value['journee_titre'])
                        ? 'Journée Carrière : ' . htmlspecialchars($value['journee_titre'])
                        : ''),


                $button
            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchOffreDataDept()
    {
        $offer_type = $this->input->get('offre_type'); // Correct parameter key
        $dept_id = $this->session->userdata()['logged']['etab_id']; // Ensure 'dept_id' is set in session
        //echo json_encode($this->session->userdata);

        $moduleData = $this->model_emploi_stage->fetchOffreDataDept($offer_type, $dept_id);
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {
            $button = '
                <div class="actions d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-primary action-button m-1" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal">
                        <i class="icofont-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-warning action-button m-1" data-toggle="modal" data-target="#updateSubjectModal" onclick="updateSubject(' . $value['id'] . ')">
                        <i class="icofont-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger action-button m-1" data-toggle="modal" data-target="#removeSubjectModal" onclick="removeSubject(' . $value['id'] . ')">
                        <i class="icofont-trash"></i>
                    </button>
                </div>
            ';

            $result['data'][$key] = array(
                $value['id'],
                $value['titre'],
                $value['entreprise'],
                $value['adresse'],
                $value['date_publication'],
                !empty($value['salon_titre'])
                    ? 'Salon : ' . htmlspecialchars($value['salon_titre'])
                    : (!empty($value['journee_titre'])
                        ? 'Journée Carrière : ' . htmlspecialchars($value['journee_titre'])
                        : ''),


                $button
            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }


    public function getOffre($id)
    {
        $result = $this->model_emploi_stage->getOffre($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function getOffreFiles($poster_id, $offer_id)
    {
        $result = $this->model_emploi_stage->getOffreFiles($poster_id, $offer_id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function getOffreFront($id)
    {
        $result = $this->model_emploi_stage->getOffreFront($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function updateOffreData($moduleId = null)
    {
        if ($moduleId) {
            $update = $this->model_emploi_stage->updateOffreData($moduleId);
            if ($update === true) {
                $validator['success'] = true;
                $validator['messages'] = "Modifé avec succès";
            } else {
                $validator['success'] = false;
                $validator['messages'] = "Erreur lors de la modification des informations";
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    public function removeOffre($moduleId = null)
    {
        if ($moduleId) {
            $remove = $this->model_emploi_stage->removeOffre($moduleId);
            if ($remove === true) {
                $validator['success'] = true;
                $validator['messages'] = "Supprimé avec succès";
            } else {
                $validator['success'] = false;
                $validator['messages'] = "Erreur lors de la suppression";
            }

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($validator);
        }
    }
}
