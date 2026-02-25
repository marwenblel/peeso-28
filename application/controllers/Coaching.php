<?php







class Coaching extends CI_Controller
{



    public function __construct()
    {

        parent::__construct();
        $this->load->library('email');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_coaching');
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
    public function createCoaching()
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
            'nom' => $this->input->post('nom'),
            'date_debut' => $this->input->post('date_debut'),
            'date_fin' => $this->input->post('date_fin'),
            'referent_id' => $this->input->post('referent_id')
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_coaching->createCoaching($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Session De Coaching Est Crée avec succes'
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
    public function createCoachingDept()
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
            'nom' => $this->input->post('nom'),
            'date_debut' => $this->input->post('date_debut'),
            'date_fin' => $this->input->post('date_fin'),
            'referent_id' => $this->input->post('referent_id'),
            'etab_id' => $dept_id,
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_coaching->createCoaching($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Session De Coaching Est Crée avec succes'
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

    public function updateCoaching($id)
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
            'nom' => $this->input->post('nom'),
            'date_debut' => $this->input->post('date_debut'),
            'date_fin' => $this->input->post('date_fin')
        ];
        if ($this->form_validation->run()) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $updated_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $created = $this->model_coaching->updateCoaching($id, $updated_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Session De Coaching Est Crée avec succes'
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
    public function fetchCoachingData()
    {
        $moduleData = $this->model_coaching->fetchCoachingData();
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {


            $actionButtons = '    
           <div class="dashboard__button__group">
                    <a href="' . base_url('update_coaching') . '?coaching_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                        </div>

                        ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';


            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('detail_coaching') . '?coaching_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';



            $result['data'][$key] = array(
                $value['nom'],
                $value['date_debut'],
                $value['coach'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchCoachingDataDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id']; // Ensure 'dept_id' is set in session

        $moduleData = $this->model_coaching->fetchCoachingDataDept($dept_id);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {


            $actionButtons = '    
           <div class="dashboard__button__group">
                    <a href="' . base_url('update_coaching') . '?coaching_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                        </div>

                        ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';


            $detailsButton = '<div>
			<a class="action-button btn btn-primary" href="' . base_url('detail_coaching') . '?coaching_id=' . $value['id'] . '">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';



            $result['data'][$key] = array(
                $value['nom'],
                $value['date_debut'],
                $value['coach'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function inviteStudents($coachingId, $inviteType = "indiv")
    {
        $invited = $this->model_coaching->inviteStudents($coachingId, $inviteType);

        if ($invited) {
            $mailSent = $this->sendEmailInvitation($coachingId);
            if ($mailSent) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Une Invitation est Envoyé Aux Etudiants Concernés'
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
    private function sendEmailInvitation($coachingId)
    {
        $students = $this->input->post('students');
        $studentsIds = array();
        foreach ($students as $s) {
            $studentsIds[] = $s;
        }
        $mails = $this->model_coaching->getStudentsEmails($studentsIds);
        $coaching = $this->model_coaching->getCoachingById($coachingId);
        $this->load->library('email');
        // Send email invitation
        $this->email->set_mailtype('html');
        $this->email->from('votre@email.com', 'PEESO');
        $this->email->to($mails);
        $this->email->subject('Invitation A La Coaching');
        $this->email->message(
            "<p>Bonjour,
            <br>Vous etes invité à la coaching " . $coaching['nom'] . "</br>
            
             <br><br>Cordialement,<br>4CUSo</p>"
        );

        return $this->email->send();
    }
    public function getUpdateCoachingForm($id)
    {
        $info = $this->model_coaching->getCoaching($id);
        if (!$info) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_coaching/update_coaching', [
                'info' => $info
            ]);
        }
    }
    public function getUpdateInvitationForm($id)
    {
        $coaching = $this->model_coaching->getCoachingById($id);
        $students = $this->model_coaching->getIninvitedStudents($id);
        if (!$coaching) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_coaching/invite_students_admin', [
                'info' => [
                    'students' => $students,
                    'coaching' => $coaching
                ]
            ]);
        }
    }


    public function getGroupInvitationForm($id)
    {
        $coaching = $this->model_coaching->getCoachingById($id);
        $students = $this->model_coaching->getIninvitedStudents($id);
        if (!$coaching) {
            show_404();
            return;
        } else {
            $this->load->view('admin/gestion_coaching/groupe_invitation_admin', [
                'info' => [
                    'students' => $students,
                    'coaching' => $coaching
                ]
            ]);
        }
    }
    public function getCoachingStudent()
    {

        $coaching = $this->model_coaching->getCoachingStudent($_POST, $this->getIdEtudiant());
        $this->load->view('student/coaching', [
            'info' => $coaching
        ]);
    }
    public function createDemandeCoaching($coachingId)
    {
        $created = $this->model_coaching->createDemandeCoaching([
            'coaching_id' => $coachingId,
            'etudiant_id' => $this->getIdEtudiant()
        ]);
        if ($created) {
            $this->sendMailToAdministration($this->getIdEtudiant(), 'Inscription à une session de Coaching', $coachingId);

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
    public function fetchNotAcceptedDemandesCoaching()
    {
        $moduleData = $this->model_coaching->fetchNotAcceptedDemandesCoaching();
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
                $value['coaching_name'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchNotAcceptedDemandesCoachingDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $moduleData = $this->model_coaching->fetchNotAcceptedDemandesCoachingDept($dept_id);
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
                $value['coaching_name'],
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
        $moduleData = $this->model_coaching->getDemandeForReferent($refrentId);
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {
            if ($value['accepted']) {
                $detailsButton = '<span class="dashboard__td dashboard__td--running">Accepté</span> ';
            } else {
                $detailsButton = '<span class="dashboard__td dashboard__td--over">En Attente</span> 
                                                           ';
            }

            $result['data'][$key] = array(
                $value['coaching_name'],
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
        $moduleData = $this->model_coaching->getDemandeByStudent($studentId);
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
        $accepted =     $this->model_coaching->acceptDemande($demandeId);
        $demande = $this->model_coaching->getDemandeCoachingById($demandeId);
        $mail_sent =  $this->sendDemandAcceptationMail($demande['coaching_id'], $demande['etudiant_id']);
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
    private function sendDemandAcceptationMail($coachingId, $studentId)
    {
        $etudiant = $this->model_coaching->getStudentById($studentId);
        $coaching = $this->model_coaching->getCoachingById($coachingId);
        $this->load->library('email');
        // Send email invitation
        $this->email->set_mailtype('html');
        $this->email->from('votre@email.com', 'PEESO');
        $this->email->to($etudiant['email']);
        $this->email->subject('Invitation A La Session De Coaching');
        $this->email->message(
            "<p>Bonjour " . $etudiant['nom'] . " " . $etudiant['prenom'] . "
            <br>Votre Demande pour La session de coaching <strong>  " . $coaching['nom'] . "</strong></br>
            <br> A été accepté avec succés</br>
            
             <br><br>Cordialement,<br>4CUSo</p>"
        );

        return $this->email->send();
    }
    public function affecterCoach()
    {
        $referentId = $this->input->post('referent_id');
        $coachingId = $this->input->post('coaching_id');
        $affected = $this->model_coaching->affecterCoachingToRefrent($referentId, $coachingId);
        if ($affected) {
            echo json_encode([
                'success' => true,
                'message' => 'Session de coaching affecté avec succés'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De L\'opération veuillez Réessayer'
            ]);
        }
    }
    public function prepareAffectationForm($coachingId)
    {
        $coaching = $this->model_coaching->getCoachingById($coachingId);
        if ($coaching) {
            $referents = $this->model_coaching->getAllReferents();
            $this->load->view('admin/gestion_coaching/affectTeacher', [
                'info' => [
                    'referents' => $referents,
                    'coaching' => $coaching
                ]
            ]);
        } else {
            show_404();
            return;
        }
    }
    public function createCoachingEnseignant()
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
            'nom' => $this->input->post('nom'),
            'referent_id' => $this->getIdEnseignant()
        ];
        if ($this->form_validation->run() === true) {
            $thumbnailfile = $_FILES['thumbnail'];
            if ($thumbnailfile && isset($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['name']) {
                $path = './assets/assets/images/' . $_FILES['thumbnail']['name'];
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], $path);
                $inserted_data['thumbnail'] = $_FILES['thumbnail']['name'];
            }
            $inserted_data['created_at'] = date('Y-m-d');
            $created = $this->model_coaching->createCoaching($inserted_data);
            if ($created) {
                echo json_encode([
                    'success' => true,
                    'message' => 'La Session de Coaching Est Crée avec succes'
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
    public function getCoachingForEnseignant()
    {
        $connectedReferent = $this->getIdEnseignant();
        $coaching = $this->model_coaching->getCoachingForEnseignant($connectedReferent);
        $result = array('data' => array());
        foreach ($coaching as $key => $value) {


            $actionButtons = '    
            <div class="dashboard__button__group">
                     <a href="' . base_url('update_coaching') . '?coaching_id=' . $value['id'] . '"  class="dashboard__small__btn__2" href="#">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</a>
                         </div>
 
                         ';


            $progressButton = '<span class="dashboard__td dashboard__td--running">non publié</span> ';


            $detailsButton = '<div>
             <a class="action-button btn btn-primary" href="' . base_url('detail_coaching_referent') . '?coaching_id=' . $value['id'] . '">
                                                        <i class="icofont-eye-open"></i>   </a></div>	 
                                                        ';


            $result['data'][$key] = array(
                $value['nom'],
                $value['date_debut'],

                $value['date_debut'],
                $detailsButton,
                $actionButtons
            );
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function publishCoaching($coachingId)
    {
        $publie = $this->model_coaching->publishCoaching($coachingId);
        if ($publie) {
            echo json_encode([
                'success' => true,
                'message' => 'La Session De Coaching est maintenant accessible'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Echec De L\'opération Vauillez Réessayer'
            ]);
        }
    }
    public function getGroupProgression($coachingId): void
    {
        $progression = $this->model_coaching->getGroupProgression($coachingId);
        $this->load->view('utils/coaching_progress', [
            'info' => [
                'progressions' => $progression
            ]
        ]);
    }
    public function createCoachingContent()
    {
        $info = $this->model_coaching->prepareCreateCoachingForm();
        $this->load->view('admin/gestion_coaching/createCoaching', [
            'info' => $info
        ]);
    }
    public function createCoachingContentDept()
    {
        $info = $this->model_coaching->prepareCreateCoachingForm();
        $this->load->view('etablissement/gestion_coaching/createCoaching', [
            'info' => $info
        ]);
    }
    public function createCoachingReferentContent()
    {
        $info = $this->model_coaching->prepareCreateCoachingForm();
        $this->load->view('enseignant/coaching/createCoaching', [
            'info' => $info
        ]);
    }
    public function getMembers($coachingId)
    {
        $info = $this->model_coaching->getMembers($coachingId);
        $this->load->view('admin/gestion_coaching/members', [
            'info' => $info
        ]);
    }
    public function eliminateMember($coachingId, $etudiant_id)
    {
        $deleted = $this->model_coaching->eliminateMember($coachingId, $etudiant_id);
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
    public function fetchDataCoachingFront($page)
    {
        $limit = 10;
        $etab_id = $this->session->userdata('etab_id');
        if (isset($etab_id)) {
            $data = $this->model_coaching->fetchDataCoachingFrontDept($page, $limit, $etab_id);
        } else {
            $data = $this->model_coaching->fetchDataCoachingFront($page, $limit);
        }

        $result = $data['data'];
        $html = $this->load->view('guest/coaching', [
            'coaching_sessions' => $result
        ], TRUE);


        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    public function prepareReferentEvaluationForm($seanceId)
    {
        $info = $this->model_evaluation->prepareEvaluationForReferent($seanceId, $this->getIdEnseignant());
        $this->load->view('enseignant/evaluation/evaluation_referent_coaching', [
            'info' => $info
        ]);
    }

    private function sendMailToAdministration($student_id, $subject, $coaching_id)
    {
        $coaching_info = $this->db->where('id', $coaching_id)->get('coaching')->row_array();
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
                            Nouvelle Demande d'Inscription à une session de coaching
                        </h2>

                        <p style='font-size:16px; color:#444;'>
                            Bonjour,
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            Un étudiant vient de soumettre une demande d'inscription à la session de coaching :
                        </p>

                        <div style='background:#f0f4ff; padding:15px; border-left:4px solid #007bff; margin:20px 0; border-radius:5px;'>
                            <p style='margin:0; font-size:16px;'>
                                <b>Intitulé de la session de coaching :</b> " . htmlspecialchars($coaching_info['nom']) . "<br>
                                <b>ID de la session de coaching :</b> $coaching_id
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
