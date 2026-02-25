<?php
class Enquete_satisfaction extends CI_Controller
{
    function __construct()
    {
       parent::__construct();
       $this->load->helper('url');
       $this->load->library('form_validation');
       $this->load->library('session');
	   $this->load->library('email');
       $this->load->model('model_enquete_satisfaction');
       $this->load->database();
    }
    public function createEnquete(){
        
        $insertData = [
            'nom'=>$this->input->post('nom'),
            'genre'=>$this->input->post('genre'),
            'telephone'=>$this->input->post('telephone'),
            'date_naissance'=>$this->input->post('date_naissance'),
            'gov_res'=>$this->input->post('gov_res'),
            'email'=>$this->input->post('email'),
            'etablissement_id'=>$this->input->post('etablissement_id'),
            'niveau'=>$this->input->post('niveau'),
            'specialite'=>$this->input->post('specialite'),
            'formations'=>!empty($this->input->post('formations')) ? $this->input->post('formations') : '',
            'certifications'=>!empty($this->input->post('certifications')) ? $this->input->post('certifications') : '',
            'salon_emploi_journee_carriere'=>!empty($this->input->post('salon_emploi_journee_carriere')) ? $this->input->post('salon_emploi_journee_carriere') : '',
            'formation'=>$this->input->post('formation'),
            'tech_rech'=>!empty($this->input->post('tech_rech')) ? $this->input->post('tech_rech') : '',
            'tech_com'=>!empty($this->input->post('tech_com')) ? $this->input->post('tech_com') : '',
            'mark_deg'=>!empty($this->input->post('mark_deg')) ? $this->input->post('mark_deg') : '',
            'autocad'=>!empty($this->input->post('autocad')) ? $this->input->post('autocad') : '',
            'design_think'=>!empty($this->input->post('design_think')) ? $this->input->post('design_think') : '',
            'lang_ang'=>!empty($this->input->post('lang_ang')) ? $this->input->post('lang_ang') : '',
            'test_comp'=>!empty($this->input->post('test_comp')) ? $this->input->post('test_comp') : '',
            'microsoft'=>!empty($this->input->post('microsoft')) ? $this->input->post('microsoft') : '',
            'lang_fran'=>!empty($this->input->post('lang_fran')) ? $this->input->post('lang_fran') : '',
            'agile_leader'=>!empty($this->input->post('agile_leader')) ? $this->input->post('agile_leader') : '',
            'intel_art'=>!empty($this->input->post('intel_art')) ? $this->input->post('intel_art') : '',
            'busi_intel'=>!empty($this->input->post('busi_intel')) ? $this->input->post('busi_intel') : '',
            'autre_formation'=>!empty($this->input->post('autre_formation')) ? $this->input->post('autre_formation') : '',
            'mode_formation'=>!empty($this->input->post('mode_formation')) ? $this->input->post('mode_formation') : '',
            'formation_organisee_par'=>!empty($this->input->post('formation_organisee_par')) ? $this->input->post('formation_organisee_par') : '',
            'annee_formation'=>!empty($this->input->post('annee_formation')) ? $this->input->post('annee_formation') : '',
            'satisfaction'=>!empty($this->input->post('satisfaction')) ? $this->input->post('satisfaction') : '',
            'satisfaction_competance'=>!empty($this->input->post('satisfaction_competance')) ? $this->input->post('satisfaction_competance') : '',
            'niveau_evaluation'=>!empty($this->input->post('niveau_evaluation')) ? $this->input->post('niveau_evaluation') : '',
            'degree_satisfaction'=>!empty($this->input->post('degree_satisfaction')) ? $this->input->post('degree_satisfaction') : '',
            'satisfaction_acquis'=>!empty($this->input->post('satisfaction_acquis')) ? $this->input->post('satisfaction_acquis') : '',
            'parti_exam'=>!empty($this->input->post('parti_exam')) ? $this->input->post('parti_exam') : '',
            'tech_com_certif'=>!empty($this->input->post('tech_com_certif')) ? $this->input->post('tech_com_certif') : '',
            'mark_deg_certif'=>!empty($this->input->post('mark_deg_certif')) ? $this->input->post('mark_deg_certif') : '',
            'autocad_certif'=>!empty($this->input->post('autocad_certif')) ? $this->input->post('autocad_certif') : '',
            'design_think_certif'=>!empty($this->input->post('design_think_certif')) ? $this->input->post('design_think_certif') : '',
            'lang_ang_certif'=>!empty($this->input->post('lang_ang_certif')) ? $this->input->post('lang_ang_certif') : '',
            'test_comp_certif'=>!empty($this->input->post('test_comp_certif')) ? $this->input->post('test_comp_certif') : '',
            'microsoft_certif'=>!empty($this->input->post('microsoft_certif')) ? $this->input->post('microsoft_certif') : '',
            'lang_fran_certif'=>!empty($this->input->post('lang_fran_certif')) ? $this->input->post('lang_fran_certif') : '',
            'agile_leader_certif'=>!empty($this->input->post('agile_leader_certif')) ? $this->input->post('agile_leader_certif') : '',
            'intel_art_certif'=>!empty($this->input->post('intel_art_certif')) ? $this->input->post('intel_art_certif') : '',
            'busi_intel_certif'=>!empty($this->input->post('busi_intel_certif')) ? $this->input->post('busi_intel_certif') : '',
            'autre_input_certif'=>!empty($this->input->post('autre_input_certif')) ? $this->input->post('autre_input_certif') : '',
            'mode_certif'=>!empty($this->input->post('mode_certif')) ? $this->input->post('mode_certif') : '',
            'certif_organisee_par'=>!empty($this->input->post('certif_organisee_par')) ? $this->input->post('certif_organisee_par') : '',
            'annee_certif'=>!empty($this->input->post('annee_certif')) ? $this->input->post('annee_certif') : '',
            'satisfaction_certif'=>!empty($this->input->post('satisfaction_certif')) ? $this->input->post('satisfaction_certif') : '',
            'satisfaction_competance_certif'=>!empty($this->input->post('satisfaction_competance_certif')) ? $this->input->post('satisfaction_competance_certif') : '',
            'reussite_certif'=>!empty($this->input->post('reussite_certif')) ? $this->input->post('reussite_certif') : '',
            'degree_satisfaction_certif'=>!empty($this->input->post('degree_satisfaction_certif')) ? $this->input->post('degree_satisfaction_certif') : '',
            'satisfaction_acquis_certif'=>!empty($this->input->post('satisfaction_acquis_certif')) ? $this->input->post('satisfaction_acquis_certif') : '',
            'benef_service_accomp'=>!empty($this->input->post('benef_service_accomp')) ? $this->input->post('benef_service_accomp') : '',
            'conseil_accomp'=>!empty($this->input->post('conseil_accomp')) ? $this->input->post('conseil_accomp') : '',
            'coaching_accomp'=>!empty($this->input->post('coaching_accomp')) ? $this->input->post('coaching_accomp') : '',
            'mentorat_accomp'=>!empty($this->input->post('mentorat_accomp')) ? $this->input->post('mentorat_accomp') : '',
            'relation_str_appui_accomp'=>!empty($this->input->post('relation_str_appui_accomp')) ? $this->input->post('relation_str_appui_accomp') : '',
            'assistance_accomp'=>!empty($this->input->post('assistance_accomp')) ? $this->input->post('assistance_accomp') : '',
            'autre_input_accomp'=>!empty($this->input->post('autre_input_accomp')) ? $this->input->post('autre_input_accomp') : '',
            'mode_accomp'=>!empty($this->input->post('mode_accomp')) ? $this->input->post('mode_accomp') : '',
            'accomp_organisee_par'=>!empty($this->input->post('accomp_organisee_par')) ? $this->input->post('accomp_organisee_par') : '',
            'annee_accomp'=>!empty($this->input->post('annee_accomp')) ? $this->input->post('annee_accomp') : '',
            'satisfaction_accomp'=>!empty($this->input->post('satisfaction_accomp')) ? $this->input->post('satisfaction_accomp') : '',
            'competance_acquises'=>!empty($this->input->post('competance_acquises')) ? $this->input->post('competance_acquises') : '',
            'salon_emploi_4c'=>!empty($this->input->post('salon_emploi_4c')) ? $this->input->post('salon_emploi_4c') : '',
            'journee_carriere'=>!empty($this->input->post('journee_carriere')) ? $this->input->post('journee_carriere') : '',
            'autre_input_event'=>!empty($this->input->post('autre_input_event')) ? $this->input->post('autre_input_event') : '',
            'source_emploi'=>!empty($this->input->post('source_emploi')) ? $this->input->post('source_emploi') : '',
            'autre_input_source'=>!empty($this->input->post('autre_input_source')) ? $this->input->post('autre_input_source') : '',
            'satisfaction_organisation'=>!empty($this->input->post('satisfaction_organisation')) ? $this->input->post('satisfaction_organisation') : '',
            'recrute_stage'=>!empty($this->input->post('recrute_stage')) ? $this->input->post('recrute_stage') : '',
            'embauchee'=>!empty($this->input->post('embauchee')) ? $this->input->post('embauchee') : '',
            'quelle_entreprise'=>!empty($this->input->post('quelle_entreprise')) ? $this->input->post('quelle_entreprise') : '',
            'poste_occupe'=>!empty($this->input->post('poste_occupe')) ? $this->input->post('poste_occupe') : '',
            'annee_embauche'=>!empty($this->input->post('annee_embauche')) ? $this->input->post('annee_embauche') : '',
            'satisfaction_emploi'=>!empty($this->input->post('satisfaction_emploi')) ? $this->input->post('satisfaction_emploi') : '',
            'point_ameliorer'=>!empty($this->input->post('point_ameliorer')) ? $this->input->post('point_ameliorer') : '',
            'mobilite'=>!empty($this->input->post('mobilite')) ? $this->input->post('mobilite') : '',
            'mobilite_programme'=>!empty($this->input->post('mobilite_programme')) ? $this->input->post('mobilite_programme') : '',
            'mobilite_entreprise'=>!empty($this->input->post('mobilite_entreprise')) ? $this->input->post('mobilite_entreprise') : '',
            'annee_mobilite'=>!empty($this->input->post('annee_mobilite')) ? $this->input->post('annee_mobilite') : '',
            'satisfaction_mobilite'=>!empty($this->input->post('satisfaction_mobilite')) ? $this->input->post('satisfaction_mobilite') : '',
            'point_ameliorer_mobilite'=>!empty($this->input->post('point_ameliorer_mobilite')) ? $this->input->post('point_ameliorer_mobilite') : '',
            'proposition_certi_forma'=>!empty($this->input->post('proposition_certi_forma')) ? $this->input->post('proposition_certi_forma') : '',
            'autre_input_emploi'=>!empty($this->input->post('autre_input_emploi')) ? $this->input->post('autre_input_emploi') : '',
            'created_at'=>date('Y-m-d')
          
        ];
        $created = $this->model_enquete_satisfaction->createEnqueteSatisfaction($insertData);
        if($created){
            echo json_encode([
                'success'=>true,
                'message'=>'Vos Réponses Sont Envoyés A L\'administrateur'
            ]);
        }else{
            echo json_encode([
                'success'=>false,
                'message'=>'Échec De l\'Opération veuillez Réessayer'
            ]);
        }
    }
    public function fetchEnquetesSatisfaction(){
        $enquetes = $this->model_enquete_satisfaction->fetchEnquetesSatisfaction();  
        $result = array('data' => array());

        foreach ($enquetes as $key => $value) {
           
			$profileButton = '<div>
			<a class="action-button btn btn-primary" href="'.base_url('details_enquete').'?enquete_id='.$value['id'].'">
                                                       <i class="icofont-eye-open"></i>   </a></div>	 
                                                       ';		
		
        
            $result['data'][$key] = array(
                $value['nom'],
                
                $value['email'],
                $value['telephone'],
                $value['created_at'],
                // $etatButton,
                $profileButton,
				
            );
            
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);

    }


}