<?php







class Formation extends CI_Controller
{



    public function __construct()
    {

        parent::__construct();
        $this->load->library('email');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_formation');
        $this->load->database();
        $this->load->library('session');
    }
    private function getIdEtudiant()
    {
        return $this->session->userdata()['logged']['etudiant_id'];
    }
    public function getIdEnseignant()
    {
        return $this->session->userdata()['logged']['enseignant_id'];
    }
    public function createFormation()
    {

        $validator = array('success' => false, 'messages' => array());
        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required',
            ),
            array(
                'field' => 'date_debut',
                'label' => 'Date Début',
                'rules' => 'required',
            ),
            array(
                'field' => 'date_fin',
                'label' => 'Date Fin',
                'rules' => 'required',
            ),

            array(
                'field' => 'referent_id',
                'label' => 'Référent',
                'rules' => 'required',
            ),
        );
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $inserted_data = [
            'nom'            => $this->input->post('nom', true),
            'date_debut'     => $this->input->post('date_debut', true),
            'date_fin'       => $this->input->post('date_fin', true),
            'referent_id'    => $this->input->post('referent_id', true),
            'paid'           => $this->input->post('paid', true),
            'type_formation' => $this->input->post('type_formation', true),
            'description'    => $this->input->post('description', true),
            'langue'         => $this->input->post('langue', true),
            'certif'         => $this->input->post('certif', true)
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            $programfile = $_FILES['program_file'];
            $documentfile = $_FILES['document_file'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            if ($programfile && isset($_FILES['program_file']['name']) && $_FILES['program_file']['name']) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword'];
                $file_type = $_FILES['program_file']['type'];
                if (in_array($file_type, $allowed_types)) {
                    $path = './assets/assets/images/' . $_FILES['program_file']['name'];
                    move_uploaded_file($_FILES['program_file']['tmp_name'], $path);
                    $inserted_data['program_file'] = $_FILES['program_file']['name'];
                } else {
                    echo json_encode(['success' => false, 'message' => 'Format de fichier non autorisé pour le programme.']);
                    exit;
                }
            }
            if ($documentfile && isset($_FILES['document_file']['name']) && $_FILES['document_file']['name']) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword'];
                $file_type = $_FILES['document_file']['type'];
                if (in_array($file_type, $allowed_types)) {
                    $path = './assets/assets/images/' . $_FILES['document_file']['name'];
                    move_uploaded_file($_FILES['document_file']['tmp_name'], $path);
                    $inserted_data['document_file'] = $_FILES['document_file']['name'];
                } else {
                    echo json_encode(['success' => false, 'message' => 'Format de fichier non autorisé pour le document.']);
                    exit;
                }
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_formation->createFormation($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Formation Est Crée avec succes'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Echec De l\'insertion veuillez Réessayer'
                ]);
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['message'] = form_error($key);
            }
        }
    }
    public function createFormationEtab()
    {

        $validator = array('success' => false, 'messages' => array());
        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required',
            ),
            array(
                'field' => 'date_debut',
                'label' => 'Date Début',
                'rules' => 'required',
            ),
            array(
                'field' => 'date_fin',
                'label' => 'Date Fin',
                'rules' => 'required',
            ),

            array(
                'field' => 'referent_id',
                'label' => 'Référent',
                'rules' => 'required',
            ),
        );
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $inserted_data = [
            'nom'            => $this->input->post('nom', true),
            'date_debut'     => $this->input->post('date_debut', true),
            'date_fin'       => $this->input->post('date_fin', true),
            'referent_id'    => $this->input->post('referent_id', true),
            'etab_id'        => $dept_id,
            'paid'           => $this->input->post('paid', true),
            'type_formation' => $this->input->post('type_formation', true),
            'description'    => $this->input->post('description', true),
            'langue'         => $this->input->post('langue', true),
            'certif'         => $this->input->post('certif', true)
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_formation->createFormation($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Formation Est Crée avec succes'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Echec De l\'insertion veuillez Réessayer'
                ]);
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['message'] = form_error($key);
            }
        }
    }

    public function updateFormation($id)
    {

        $validator = array('success' => false, 'messages' => array());
        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required'
            ),
            array(
                'field' => 'date_debut',
                'label' => 'Date Début',
                'rules' => 'required'
            ),
            array(
                'field' => 'date_fin',
                'label' => 'Date Fin',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $updated_data = [
            'nom'            => $this->input->post('nom', true),
            'date_debut'     => $this->input->post('date_debut', true),
            'date_fin'       => $this->input->post('date_fin', true),
            'description'    => $this->input->post('description', true),
            'paid'           => $this->input->post('paid', true),
            'type_formation' => $this->input->post('type_formation', true),
            'langue'         => $this->input->post('langue', true),
            'certif'         => $this->input->post('certif', true),
        ];
        if ($this->form_validation->run()) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $updated_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $created = $this->model_formation->updateFormation($id, $updated_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Formation Est Crée avec succes'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Echec De l\'insertion veuillez Réessayer'
                ]);
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['message'] = form_error($key);
            }
            echo json_encode($validator);
        }
    }
    public function fetchFormationData()
    {
        $moduleData = $this->model_formation->fetchFormationData();
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {


            $actionButtons = '    
                    <div class="dashboard__button__group">
                        <a href="' . base_url('update_formation') . '?formation_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                        
                    </div>
                        ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';
            $deleteButton = '<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteFormationModal" onclick="removeFormation(' . $value['id'] . ')"><i class="icofont-trash"></i>
                           </button>';

            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('detail_formation') . '?formation_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';

            $result['data'][$key] = array(
                $value['nom'],
                $value['date_debut'],
                $value['formateur'],
                $detailsButton,
                $actionButtons,
                $deleteButton
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchFormationDataDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id']; // Ensure 'dept_id' is set in session

        $moduleData = $this->model_formation->fetchFormationDataDept($dept_id);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {


            $actionButtons = '    
           <div class="dashboard__button__group">
                    <a href="' . base_url('update_formation_etab') . '?formation_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                        </div>

                        ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';


            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('detail_formation') . '?formation_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';



            $result['data'][$key] = array(
                $value['nom'],
                $value['date_debut'],
                $value['formateur'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }


    public function inviteStudents($formationId, $inviteType = "indiv")
    {
        $invited = $this->model_formation->inviteStudents($formationId, $inviteType);

        if ($invited) {
            $mailSent = $this->sendEmailInvitation($formationId);
            if ($mailSent) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Un Invitation est Envoyé Aux Etudiants Concernés'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Echec De l\'opération veuillez Réessayer'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De l\'opération veuillez Réessayer'
            ]);
        }
    }
    private function sendEmailInvitation($formationId)
    {
        $students = $this->input->post('students');
        $studentsIds = array();
        foreach ($students as $s) {
            $studentsIds[] = $s;
        }
        $mails = $this->model_formation->getStudentsEmails($studentsIds);
        $formation = $this->model_formation->getFormationById($formationId);
        $this->load->library('email');
        // Send email invitation
        $this->email->set_mailtype('html');
        $this->email->from('votre@email.com', 'PEESO');
        $this->email->to($mails);
        $this->email->subject('Invitation A La Formation');
        $this->email->message(
            "<p>Bonjour,
            <br>Vous etes invité à la formation " . $formation['nom'] . "</br>
            
             <br><br>Cordialement,<br>4CUSo</p>"
        );

        return $this->email->send();
    }
    public function getUpdateFormationForm($id)
    {
        $info = $this->model_formation->getFormation($id);
        if (!$info) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_formation/update_formation', [
                'info' => $info
            ]);
        }
    }
    public function getUpdateFormationFormDept($id)
    {
        $info = $this->model_formation->getFormation($id);
        if (!$info) {
            show_404();
            return;
        } else {
            $this->load->view('departement/gestion_formation/update_formation', [
                'info' => $info
            ]);
        }
    }
    public function getUpdateInvitationForm($id)
    {
        $formation = $this->model_formation->getFormationById($id);
        $students = $this->model_formation->getIninvitedStudents($id);
        if (!$formation) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_formation/invite_students_admin', [
                'info' => [
                    'students' => $students,
                    'formation' => $formation
                ]
            ]);
        }
    }


    public function getGroupInvitationForm($id)
    {
        $formation = $this->model_formation->getFormationById($id);
        $students = $this->model_formation->getIninvitedStudents($id);
        if (!$formation) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_formation/groupe_invitation_admin', [
                'info' => [
                    'students' => $students,
                    'formation' => $formation
                ]
            ]);
        }
    }
    public function getFormationsStudent()
    {

        $formations = $this->model_formation->getFormationStudent($_POST, $this->getIdEtudiant());
        $this->load->view('student/formations', [
            'info' => $formations
        ]);
    }
    public function createDemandeFormation($formationId)
    {
        $created = $this->model_formation->createDemandeFormation([
            'formation_id' => $formationId,
            'etudiant_id' => $this->getIdEtudiant()
        ]);
        if ($created) {
            $this->sendMailToAdministration($this->getIdEtudiant(), 'Inscription à une Formation', $formationId);
            echo json_encode([
                'success' => true,
                'message' => 'Demande est Envoyé Avec Succés'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De l\'opération veuillez Réessayer'
            ]);
        }
    }
    public function fetchNotAcceptedDemandesFormation()
    {

        $moduleData = $this->model_formation->fetchNotAcceptedDemandesFormation();
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {

            $actionButtons = '    
           <div class="dashboard__button__group">
                    <button onclick="acceptDemande(' . $value['demande_id'] . ')"  class="dashboard__small__btn__2">
                        <i class="icofont-check"></i>
                        inviter
                    </button>

             </div>

            ';
            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('profile_etudiant') . '?etudiant_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';



            $result['data'][$key] = array(
                $value['nom'] . ' ' . $value['prenom'],
                $value['formation_name'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchNotAcceptedDemandesFormationDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id']; // Ensure 'dept_id' is set in session
        //echo json_encode($this->session->userdata);

        $moduleData = $this->model_formation->fetchNotAcceptedDemandesFormationDept($dept_id);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {

            $actionButtons = '    
           <div class="dashboard__button__group">
                    <button onclick="acceptDemande(' . $value['demande_id'] . ')"  class="dashboard__small__btn__2">
                        <i class="icofont-check"></i>
                        inviter
                    </button>

             </div>

            ';
            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('profile_etudiant') . '?etudiant_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';



            $result['data'][$key] = array(
                $value['nom'] . ' ' . $value['prenom'],
                $value['formation_name'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function getDemandesForReferents()
    {

        $refrentId = $this->getIdEnseignant();
        $moduleData = $this->model_formation->getDemandeForReferent($refrentId);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {
            if ($value['accepted']) {
                $detailsButton = '<span class="dashboard__td dashboard__td--running">Accepté</span> ';
            } else {
                $detailsButton = '<span class="dashboard__td dashboard__td--over">En Attente</span> 
                                                           ';
            }

            $result['data'][$key] = array(
                $value['formation_name'],
                $value['nom'] . ' ' . $value['prenom'],


                $detailsButton
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function getStudentDemandes()
    {
        $studentId = $this->getIdEtudiant();
        $moduleData = $this->model_formation->getDemandeByStudent($studentId);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {
            if ($value['accepted']) {
                $detailsButton = '<span class="dashboard__td dashboard__td--running">Accepté</span> ';
            } else {
                $detailsButton = '<span class="dashboard__td dashboard__td--over">En Attente</span> 
                                                           ';
            }

            $result['data'][$key] = array(
                $value['nom'],

                $detailsButton
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function acceptDemand($demandeId)
    {
        $accepted =     $this->model_formation->acceptDemande($demandeId);
        $demande = $this->model_formation->getDemandeFormationById($demandeId);
        $mail_sent =  $this->sendDemandAcceptationMail($demande['formation_id'], $demande['etudiant_id']);
        if ($accepted &&  $mail_sent) {
            echo json_encode([
                'success' => true,
                'message' => 'un email est envoyé à l\'apprenant '
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De l\'opération veuillez Reessayer'
            ]);
        }
    }
    private function sendDemandAcceptationMail($formationId, $studentId)
    {
        $etudiant = $this->model_formation->getStudentById($studentId);
        $formation = $this->model_formation->getFormationById($formationId);
        $this->load->library('email');
        // Send email invitation
        $this->email->set_mailtype('html');
        $this->email->from('votre@email.com', 'PEESO');
        $this->email->to($etudiant['email']);
        $this->email->subject('Invitation A La Formation');
        $this->email->message(
            "<p>Bonjour " . $etudiant['nom'] . " " . $etudiant['prenom'] . "
            <br>Votre Demande pour La formation <strong>  " . $formation['nom'] . "</strong></br>
            <br> A été accepté avec succés</br>
            
             <br><br>Cordialement,<br>4CUSo</p>"
        );

        return $this->email->send();
    }
    public function affecterFormateur()
    {
        $referentId = $this->input->post('referent_id');
        $formationId = $this->input->post('formation_id');
        $affected = $this->model_formation->affecterFormaionToRefrent($referentId, $formationId);
        if ($affected) {
            echo json_encode([
                'success' => true,
                'message' => 'formation affecté avec succés'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De L\'opération veuillez Réessayer'
            ]);
        }
    }
    public function prepareAffectationForm($formationId)
    {
        $formation = $this->model_formation->getFormationById($formationId);
        if ($formation) {
            $referents = $this->model_formation->getAllReferents();
            $this->load->view('admin/gestion_formation/affectTeacher', [
                'info' => [
                    'referents' => $referents,
                    'formation' => $formation
                ]
            ]);
        } else {
            show_404();
            return;
        }
    }
    public function createFormationEnseignant()
    {
        $validate_data = array(
            array(
                'field' => 'nom',
                'label' => 'Nom',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_error_delimiters('<p>', '</p>');
        $inserted_data = [
            'nom'            => $this->input->post('nom'),
            'date_debut'     => $this->input->post('date_debut', true),
            'date_fin'       => $this->input->post('date_fin', true),
            'referent_id'    => $this->getIdEnseignant(),
            'paid'           => $this->input->post('paid', true),
            'type_formation' => $this->input->post('type_formation', true),
            'description'    => $this->input->post('description', true),
            'langue'         => $this->input->post('langue', true),
            'certif'         => $this->input->post('certif', true)
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_formation->createFormation($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Formation Est Crée avec succes'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Echec De l\'insertion veuillez Réessayer'
                ]);
            }
        } else {
            $validator['success'] = false;
            foreach ($_POST as $key => $value) {
                $validator['message'] = form_error($key);
            }
            echo json_encode($validator);
        }
    }
    public function getFormationForEnseignant()
    {
        $connectedReferent = $this->getIdEnseignant();
        $formations = $this->model_formation->getFormationForEnseignant($connectedReferent);
        $result = array('data' => array());
        foreach ($formations as $key => $value) {


            $actionButtons = '    
            <div class="dashboard__button__group">
                     <a href="' . base_url('update_formation') . '?formation_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                         </div>
 
                         ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';


            $detailsButton = '<div>
             <a class="action-button btn btn-primary" href="' . base_url('detail_formation_referent') . '?formation_id=' . $value['id'] . '">
                                                        <i class="icofont-eye-open"></i>   </a></div>	 
                                                        ';


            $result['data'][$key] = array(
                $value['id'],
                $value['nom'],
                $value['date_debut'],

                $value['date_fin'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function publishFormation($formationId)
    {
        $publie = $this->model_formation->publishFormation($formationId);
        if ($publie) {
            echo json_encode([
                'success' => true,
                'message' => 'La Formation est maintenant accessible'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De L\'opération Vauillez Réessayer'
            ]);
        }
    }
    public function getGroupProgression($formationId): void
    {
        $progression = $this->model_formation->getGroupProgression($formationId);
        $this->load->view('utils/formation_progress', [
            'info' => [
                'progressions' => $progression
            ]
        ]);
    }
    public function createFormationContent()
    {
        $info = $this->model_formation->prepareCreateFormationForm();
        $this->load->view('admin/gestion_formation/createFormation', [
            'info' => $info
        ]);
    }
    public function createFormationContentDept()
    {
        $info = $this->model_formation->prepareCreateFormationForm();
        $this->load->view('etablissement/gestion_formation/createFormation', [
            'info' => $info
        ]);
    }
    public function createFormationReferentContent()
    {
        $info = $this->model_formation->prepareCreateFormationForm();
        $this->load->view('enseignant/formation/createFormation', [
            'info' => $info
        ]);
    }
    public function getMembers($formationId)
    {
        $info = $this->model_formation->getMembers($formationId);
        $this->load->view('admin/gestion_formation/members', [
            'info' => $info
        ]);
    }
    public function eliminateMember($formationId, $etudiant_id)
    {
        $deleted = $this->model_formation->eliminateMember($formationId, $etudiant_id);
        if ($deleted) {
            echo json_encode([
                'success' => true,
                'message' => 'le membre est éliminée avec Succés'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De l\'opération veuillez Réessayer'
            ]);
        }
    }
    public function fetchDataFormationsFront($page)
    {
        $limit = 10;
        $etab_id = $this->session->userdata('etab_id');


        if (isset($etab_id)) {
            $data = $this->model_formation->fetchFormationsFrontDept($page, $limit, $etab_id);
        } else {
            $data = $this->model_formation->fetchFormationsFront($page, $limit);
        }
        $result = $data['data'];
        $html = $this->load->view('guest/formations', [
            'formations' => $result
        ], TRUE);

        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    private function sendMailToAdministration($student_id, $subject, $formation_id)
    {
        $formation_info = $this->db->where('id', $formation_id)->get('formations')->row_array();
        $student_info = $this->db->where('id', $student_id)->get('etudiants')->row_array();

        $email_administration = "4c.univ.sousse@gmail.com";
        $base_url = base_url();
        $this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
        $this->email->from('no-reply@uso.tn', '4CUSo');
        $this->email->to($email_administration);
        $this->email->subject($subject);

        // Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
        $this->email->message(
            "<html>
                <body style='font-family: Arial, sans-serif; background-color:#f5f5f5; padding:20px;'>
                
                    <div style='max-width:600px; margin:0 auto; background:white; padding:25px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                        
                        <h2 style='text-align:center; color:#333; margin-bottom:25px;'>
                            Nouvelle Demande d'Inscription à une Formation
                        </h2>

                        <p style='font-size:16px; color:#444;'>
                            Bonjour,
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            Un étudiant vient de soumettre une demande d'inscription à la formation :
                        </p>

                        <div style='background:#f0f4ff; padding:15px; border-left:4px solid #007bff; margin:20px 0; border-radius:5px;'>
                            <p style='margin:0; font-size:16px;'>
                                <b>Intitulé de la formation :</b> " . htmlspecialchars($formation_info['nom']) . "<br>
                                <b>ID de la formation :</b> $formation_id
                            </p>
                        </div>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            <b>Informations de l'étudiant :</b><br>
                            • <b>Nom et prénom :</b> " . $student_info['nom'] . ' ' . $student_info['prenom'] . "<br>
                            • <b>Email :</b> " . $student_info['email'] . "
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6; margin-top:25px;'>
                            La demande est en attente de validation.  
                            Vous pouvez consulter et gérer cette inscription depuis votre espace administrateur.
                        </p>

                        <p style='text-align:center; margin:30px 0;'>
                            <a href='$base_url' 
                                style='background:#007bff; color:white; padding:12px 20px; 
                                border-radius:5px; text-decoration:none; font-size:16px; display:inline-block;'>
                                Accéder à la plateforme 4CUSo
                            </a>
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.5;'>
                            Cordialement,<br>
                            <b>Équipe 4CUSo</b>
                        </p>

                    </div>

                </body>
            </html>"
        );




        return $this->email->send();
    }
}
