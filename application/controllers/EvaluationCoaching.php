<?php
class EvaluationCoaching extends CI_Controller 
{
	private $domPdf;
 
    public function __construct()
	{
		parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_evaluationCoaching');
        $this->load->database();
        $this->load->library('session');
        $this->load->library('pdf');
        $this->domPdf = new Pdf();
    }
    private function getIdEtudiant(){
        return $this->session->userdata()['logged']['etudiant_id'];
    }

    public function getIdEnseignant(){
        return $this->session->userdata()['logged']['enseignant_id'];
    }
    public function getRoleUser(){
        return $this->session->userdata()['logged']['type'];
    }
    public function prepareOrganismeEvaluationForm($seanceId){
            $info = $this->model_evaluationCoaching->prepareOrganismeEvaluationForm($seanceId,$this->getIdEtudiant());
            $this->load->view('admin/evaluation/orgranismeEvaluationCoaching',[
                'info'=>$info
            ]);
    }
    public function prepareChaudeEvaluationForm($seanceId){
        $info = $this->model_evaluationCoaching->prepareChaudeEvaluationForm($seanceId,$this->getIdEtudiant());
        $this->load->view('student/evaluation/evaluation_chaud_coaching',[
            'info'=>$info
        ]);
    }
    public function prepareFicheSuivieForm($seanceId){
        $info = $this->model_evaluationCoaching->prepareFicheSuivieForm($seanceId);
        $this->load->view('admin/evaluation/fiche_suivie_coaching',[
            'info'=>$info
        ]);
    }
    public function updateOrganismeEvaluation($seanceId){
        
            $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response

            if (isset($_FILES['signature']['name']) && $_FILES['signature']['name'] != '') {
                $upload_config = array(
                    'upload_path' => './assets/assets/images',
                    'allowed_types' => 'png|jpg|jpeg',
                    'max_size' => 4000
                );
    
                $this->load->library("upload", $upload_config);
    
                if ($this->upload->do_upload('signature')) {
                    $upload_data = $this->upload->data();
                    $photo = base_url('assets/assets/images/' . $upload_data['file_name']); // Full path to the new uploaded photo
                    $insertedData = [
                        'suggestion'=>$this->input->post('suggestion'),
                        'refus_2'=>isset($_POST['refus_2'])?true:false,
                        'maintien'=>isset($_POST['maintien'])?true:false,
                        'agrement'=>isset($_POST['agrement'])?true:false,
                        'refus_1'=>isset($_POST['refus_1'])?true:false,
                        'signature'=>$photo,
                        'date_evaluation'=>date('Y-m-d')
                    ];
                    // Insert into the database with validation
                    $status = $this->model_evaluationCoaching->updateOrganismeEvaluation($seanceId,$insertedData);
    
                    if ($status) {
                        $validator = ['success' => true, 'messages' => 'Événement soumis avec succès'];
                    } else {
                        $validator = ['success' => false, 'messages' => $status['message']]; // Return validation error from model
                    }
                } else {
                    // File upload error
                    $validator = ['success' => false, 'messages' => $this->upload->display_errors()];
                }
            } else {
                $validator = ['success' => false, 'messages' => 'Veuillez sélectionner un fichier photo.'];
            }
    
            // Return JSON response
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($validator);



    }
    public function updateFicheSuivieEvaluation($seanceId){
        
        $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response

        if (isset($_FILES['signature']['name']) && $_FILES['signature']['name'] != '') {
            $upload_config = array(
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 4000
            );

            $this->load->library("upload", $upload_config);

            if ($this->upload->do_upload('signature')) {
                $upload_data = $this->upload->data();
                $photo = base_url('assets/assets/images/' . $upload_data['file_name']); // Full path to the new uploaded photo
                $insertedData = [
                    'comment'=>$this->input->post('comment'),
                    'dossier_cloture'=>isset($_POST['dossier_cloture'])?true:false,
                    'dossier'=>isset($_POST['dossier'])?true:false,
                    'pieces'=>isset($_POST['pieces'])?true:false,
                    'signature'=>$photo,
                    'date_evaluation'=>date('Y-m-d')
                ];
                // Insert into the database with validation
                $status = $this->model_evaluationCoaching->updateFicheSuivieEvaluation($seanceId,$insertedData);

                if ($status) {
                    $validator = ['success' => true, 'messages' => 'Événement soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status]; // Return validation error from model
                }
            } else {
                // File upload error
                $validator = ['success' => false, 'messages2' => $this->upload->display_errors()];
            }
        } else {
            $validator = ['success' => false, 'messages' => 'Veuillez sélectionner un fichier photo.'];
        }

        // Return JSON response
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);



    }
    public function updateChaudeEvaluation($seanceId){
        $validator=array();
        $insertedData = [
            'commentaires'=>$this->input->post('commentaires'),
            'date_evaluation'=>date('Y-m-d')
        ];
        $status = $this->model_evaluationCoaching->updateChaudeEvaluation($seanceId,$this->getIdEtudiant(),$insertedData);
        if ($status) {
            $validator = ['success' => true, 'messages' => 'Événement soumis avec succès'];
        } else {
            $validator = ['success' => false, 'messages' => $status['message']]; // Return validation error from model
        }

        // Return JSON response
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);



    }
    public function prepareReferentEvaluationForm($seanceId){
        $info = $this->model_evaluationCoaching->prepareEvaluationForReferent($seanceId,$this->getIdEnseignant());
        $this->load->view('enseignant/evaluation/evaluation_referent_coaching',[
            'info'=>$info
        ]);
    }
    public function updateReferentEvaluation($seanceId){
        
        $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response

        if (isset($_FILES['signature']['name']) && $_FILES['signature']['name'] != '') {
            $upload_config = array(
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 4000
            );

            $this->load->library("upload", $upload_config);

            if ($this->upload->do_upload('signature')) {
                $upload_data = $this->upload->data();
                $photo = base_url('assets/assets/images/' . $upload_data['file_name']); // Full path to the new uploaded photo
                $insertedData = [
                    'realisation'=>$this->input->post('realisation'),
                    'respect'=>$this->input->post('respect'),
                    'comment'=>$this->input->post('comment'),
                    'signature'=>$photo,
                    
                ];
                // Insert into the database with validation
                $status = $this->model_evaluationCoaching->updateReferentEvaluation($seanceId,$this->getIdEnseignant(),$insertedData);

                if ($status) {
                    $validator = ['success' => true, 'messages' => 'Événement soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status['message']]; // Return validation error from model
                }
            } else {
                // File upload error
                    $validator = ['success' => false, 'messages' => $this->upload->display_errors()];
                }
            } else {
                $validator = ['success' => false, 'messages' => 'Veuillez sélectionner un fichier photo.'];
            }

            // Return JSON response
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($validator);



    }
    public function getDetailsSeance($formation_group_id){
        $info = $this->model_evaluationCoaching->getDetailsSeances($formation_group_id);
        $this->load->view('admin/evaluation/seance_evaluation_coaching',[
            'info'=>$info
        ]);
    }
    public function downloadOrganismEvaluation($seanceId){
        $info  = $this->model_evaluationCoaching->getDataForOrganismEvaluation($seanceId);
        if(!$info){
            show_404();
            return ;
        }

        $this->load->view('pdfs/evaluation_organisme_coaching',['info'=>$info]);
        $html = $this->output->get_output();
        
        $this->domPdf->setPdfOptions('isRemoteEnabled', value: true);
        $this->domPdf->loadHtml($html);
        $this->domPdf->setPaper('A3', 'potrait');
        $this->domPdf->render();
        $this->domPdf->stream('FICHE_D_EVALUATION_D_UN_ORGANISME_seance_'.$seanceId.'.pdf', array('Attachment'=>1));
        exit();

    }
    public function downloadFicheSuivieEvaluation($seanceId){
        $info  = $this->model_evaluationCoaching->getDataForFicheSuivie($seanceId);
        if(!$info){
            show_404();
            return ;
        }

        $this->load->view('pdfs/fiche_suivie',['info'=>$info]);
       $html = $this->output->get_output();
        
        $this->domPdf->setPdfOptions('isRemoteEnabled', value: true);
        $this->domPdf->loadHtml($html);
        $this->domPdf->setPaper('A3', 'potrait');
        $this->domPdf->render();
        $this->domPdf->stream('FICHE_DE_SUIVI_DE_L_EXECUTION_D_UNE_ACTION_DE_FORMATION'.$seanceId.'.pdf', array('Attachment'=>1));
        exit();

    }
    public function downloadChaudeEvaluation($seanceId,$etudiantId){
        $info  = $this->model_evaluationCoaching->getDataForEvaluationChaude($seanceId,$etudiantId);
        if(!$info){
            show_404();
            return ;
        }

        $this->load->view('pdfs/evaluation_chaude',['info'=>$info]);
       $html = $this->output->get_output();
        
        $this->domPdf->setPdfOptions('isRemoteEnabled', value: true);
        $this->domPdf->loadHtml($html);
        $this->domPdf->setPaper('A2', 'potrait');
        $this->domPdf->render();
        $this->domPdf->stream('FICHE_D_EVALUATION_A_CHAUD_D_UNE_ACTION_DE_FORMATION'.$seanceId.'.pdf', array('Attachment'=>1));
        exit();

    }
    public function getDetailsEvaluationChaude($seanceId){

        $info= $this->model_evaluationCoaching->getDetailsEvaluationChaude($seanceId);
        $this->load->view('admin/evaluation/evaluation_chaude_admin_coaching',['info'=>$info]);


    }
    public function downloadReferentEvaluation($seanceId){
        /*  $info  = $this->model_evaluationCoaching->getDataForEvaluationChaude($seanceId);
          if(!$info){
              show_404();
              return ;
          }
          */
          $info = $this->model_evaluationCoaching->getDataReferentEvaluation($seanceId);
          $this->load->view('pdfs/evaluation_formateur',['info'=>$info]);
         $html = $this->output->get_output();
          
          $this->domPdf->setPdfOptions('isRemoteEnabled', value: true);
          $this->domPdf->loadHtml($html);
          $this->domPdf->setPaper('A3', 'potrait');
          $this->domPdf->render();
          $this->domPdf->stream('FICHE_DE_SUIVI_DE_L_EXECUTION_D_UNE_ACTION_DE_COACHING'.$seanceId.'.pdf', array('Attachment'=>1));
          exit();
  
      }

}

