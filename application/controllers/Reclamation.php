<?php







class Reclamation extends CI_Controller
{


  
    public function __construct()
    {

        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_reclamation');
        $this->load->database();
        $this->load->library('session');
        $this->load->library('excel');
        $this->load->library('email');
       
    }
    public function createReclamation(){
        $validate_data = array(
            array(
                'field' => 'name',
                'label' => 'Nom De Client',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]',
              
            ),
            array(
                'field' => 'email',
                'label' => 'Email Du Client',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]',
              
            ),
            array(
                'field' => 'phone',
                'label' => 'Numéro De Téléphone Du Client',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]',
              
            ),
            array(
                'field' => 'type_reclamation',
                'label' => 'Type De La Demande',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]',
              
            ),
            array(
                'field' => 'message',
                'label' => 'Message',
                'rules' => 'required|regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]',
              
            ),
        );   
        $this->form_validation->set_rules($validate_data);
        $this->form_validation->set_message('required', 'Le champ %s est obligatoire');
        if (!$this->form_validation->run()) {
            $validator = array();
            $validator['success'] = false;
            $validator['message']= 'vérifier vos champs';
            foreach ($_POST as $key => $value) {
                $validator['message'] = form_error($key);
            }
            echo json_encode($validator);
            return;
        }
        $created  = $this->model_reclamation->createReclamation([
            'name'=>$this->input->post('name'),	
        'email'=>$this->input->post('email'),	
        'phone'=>$this->input->post('phone'),	
        'type_reclamation'=>$this->input->post('type_reclamation'),	
        'message'=>$this->input->post('message')  
        ])	;
        if($created){
            echo json_encode([
                'success'=>true,
                'message'=>'La Récalmation est Envoyé Avec Succés'
            ]);

        }
        else{
            echo json_encode([
                'success'=>false,
                'message'=>'Une Erreur S\'était Produite Veuillez Réessayer'
            ]);
        }




    }
    public function downloadReclamation(){

        try{
            $excelUtils = new Excel();
            $spreadsheet = $excelUtils->loadFile('assets/excel/reclamations.xlsx');
            
            $sheet = $spreadsheet->getActiveSheet();
           $reclamations = $this->model_reclamation->getAllReclamations();
           $n = 10;
           
           foreach($reclamations as $r){

                $sheet->setCellValue('B'.$n, $n-9);
                $sheet->setCellValue('C'.$n,$r['created_at'] );
                $sheet->setCellValue('D'.$n,$r['name']);
                $sheet->setCellValue('E'.$n, $r['message']);
                $n++;
           }
    //write it again to Filesystem with the same name (=replace)
            $writer =  $excelUtils->getWriter($spreadsheet);
            header('Content-Disposition: attachment; filename=reclamations.xlsx');
           
            $writer->save('php://output');
    
            
           }catch(Exception $e){
                echo json_encode([
                    'success'=>false,
                    'message'=>$e->getMessage()
                ]);
           }


    }
    public function fetchReclamations(){
        $moduleData = $this->model_reclamation->getAllReclamations();
        $result = array('data' => array());
        foreach ($moduleData as $key => $value) {
         
                       
            

            $result['data'][$key] = array(
                $value['name'],
                $value['type_reclamation'],
                
                $value['email'],
                $value['phone'],
              
            );
            
        } // /froeach

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);

    }

}