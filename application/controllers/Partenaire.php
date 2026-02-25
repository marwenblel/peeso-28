<?php







class Partenaire extends CI_Controller
{



    public function __construct()
    {

        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_partenaire');
        $this->load->database();
        $this->load->library('session');

    }
    

    public function createPartenaire()
    {
        $soumissionFile = $_FILES['logo_partenaire'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);
        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9\'\- ]+$/]'
            ),
        );
    
    
    
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');
    
        if ($this->form_validation->run() === true) {
            if ($this->upload->do_upload('logo_partenaire')) {
                $logo = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }
            
            $attendance = $this->model_partenaire->createPartenaire($logo);
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout partenaire avec succès.';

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

    public function updatePartenaireData($id)
    {
        $logo = $this->input->post('existing_logo'); // Default to the existing logo

        // Check if a new file is uploaded
        if (!empty($_FILES['edit_logo']['name'])) {
            $config = [
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 240000
            ];
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('edit_logo')) {
                $logo = $this->upload->data('file_name');
            } else {
                echo json_encode(['success' => false, 'messages' => $this->upload->display_errors()]);
                return;
            }
        }

        $data = [
            'nom' => $this->input->post('editnom'),
            'activite' => $this->input->post('editactivite'),
            'url' => $this->input->post('editurl'),
            'logo' => $logo
        ];

        $update = $this->model_partenaire->updatePartenaireData($id, $data);

        echo json_encode(['success' => $update, 'messages' => $update ? 'Modification réussie' : 'Erreur lors de la modification']);
    }

    public function removePartenaire($moduleId = null)
    {
        if ($moduleId) {
            $remove = $this->model_partenaire->removePartenaire($moduleId);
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

    public function getPartenaire($id)
    {
        $result = $this->model_partenaire->getPartenaire($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function validatePartenaire($id)
    {
            $update_data = array(
                'active' => $this->input->post('active')
            );
            $update_result = $this->model_partenaire->validatePartenaire($id, $update_data);
            if ($update_result === true) {
                $validator['success'] = true;
                $validator['messages'] = "Modifiée avec succès";
            } else {
                $validator['messages'] = "Erreur lors de la mise à jour";
            }
        // Renvoyez la réponse JSON
        header('Content-Type: application/json');
        echo json_encode($validator);
    }
    public function fetchPartenaireData()
    {
        $moduleData = $this->model_partenaire->fetchPartenaireData();
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {
            $button = "<!-- Single button -->";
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

                if ($value['active'] == 1) {
                    $button .= '
                        <button type="button" class="btn btn-sm btn-warning  m-1" data-target="#validateSubjectModal" onclick="validateSubject(' . $value['id'] . ',0)" data-toggle="modal">
                            Désactiver
                        </button>';
                } else {
                    $button .= '
                        <button type="button" class="btn btn-sm btn-success  m-1" data-target="#validateSubjectModal" onclick="validateSubject(' . $value['id'] . ',1)" data-toggle="modal">
                            Activer
                        </button>';
                }
            $isActive = '';
            if($value['active'] == 1){
                $isActive = '<span class=" btn btn-success">Activé</span>';
            } 
            else {
                $isActive = '<span class=" btn btn-danger">Désactivé</span>';
            }

            $result['data'][$key] = array(
                // $value['id'],
                $value['nom'],
                $isActive,
                $button
            );
            
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }


    public function createProjet()
    {
        $soumissionFile = $_FILES['image'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);
        $validator = array('success' => false, 'messages' => array());

        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9\'\- ]+$/]'
            ),
        );
    
    
    
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');
    
        if ($this->form_validation->run() === true) {
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }
            
            $attendance = $this->model_partenaire->createProjet($image);
            if ($attendance == true) {
                $validator['success'] = true;
                $validator['messages'] = 'Ajout partenaire avec succès.';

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

    public function updateProjetData($id)
    {
        $image = $this->input->post('existing_image'); // Default to the existing logo

        // Check if a new file is uploaded
        if (!empty($_FILES['edit_image']['name'])) {
            $config = [
                'upload_path'   => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size'      => 240000
            ];
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('edit_image')) {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name']; // Update the image with the new file name
            } else {
                echo json_encode(['success' => false, 'messages' => $this->upload->display_errors()]);
                return;
            }
        }

        $data = [
            'nom'         => $this->input->post('editnom'),
            'description' => $this->input->post('editdescription'),
            'image'       => $image
        ];

        $update = $this->model_partenaire->updateProjetData($id, $data);

        echo json_encode(['success' => $update, 'messages' => $update ? 'Modification réussie' : 'Erreur lors de la modification']);
    }


    public function removeProjet($moduleId = null)
    {
        if ($moduleId) {
            $remove = $this->model_partenaire->removeProjet($moduleId);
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

    public function getProjet($id)
    {
        $result = $this->model_partenaire->getProjet($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchProjetData()
    {
        $moduleData = $this->model_partenaire->fetchProjetData();
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {
            $button = "<!-- Single button -->";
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
                // $value['id'],
                $value['nom'],
                $button
            );
            
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }


}