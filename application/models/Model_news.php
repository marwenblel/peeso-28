<?php







class Model_news extends CI_Model
{
    public function __construct()
    {
       parent::__construct();
    }
    public function add_news($insert_data){
        return $this->db->insert('news', $insert_data);
    }
    public function fetchDataNews(){
        return $this->db->select('titre,id')->get('news')->result_array();
    }
    public function fetchDataNewsStr(){
        $str_id = $this->session->userdata['logged']['structure_appuie_id'];
        return $this->db->select('titre,id')->where('added_by',$str_id)->get('news')->result_array();
    }
    public function getNews($id){
        return $this->db->select('titre,titre-en,image,id,content,content-en,date(created_at) as created_at')->where('id',$id)->get('news')->row_array();
    }
    public function update_news($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('news', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    public function fetchDataNewsDept($dept_id){
        return $this->db->select('titre,id')
                ->where('etab_id',$dept_id)
                ->get('news')->result_array();
    }
    public function removeNews($id){
        return $this->db->delete('news', array('id' => $id));
    }

    public function news_section(){
       return $this->db->order_by('created_at','desc')->get('news',3)->result_array(); 
    }
    public function get_others_sections($id){
        return $this->db->where('id!=',$id)->get('news',3)->result_array(); 
    }
    public function fetchDataNewsFront($page,$limit){
         $query = $this->db->select('*')->from('news');    
         $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
         $count_query= $this->db->select('count(*) as nb')->from('news')->get()->row_array();
         $total = $count_query['nb'];

         $numberOfPages = floor($total/$limit);
         if($total%$limit!=0){
            $numberOfPages++; 
         }
         return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
     }
     public function fetchDataNewsFrontDept($page,$limit,$etab_id){
        $query = $this->db->select('*')->from('news')->where('etab_id',$etab_id);    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('news')->where('etab_id', $etab_id)->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
     public function getActualite($id){
        return  $this->db->where('id',$id)->get('news')->row_array();

     }

     public function getCondition($id){
        return $this->db->select('id, contenu')->where('id',$id)->get('condition_utilisation')->row_array();
    }
     
     public function updateCondition($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('condition_utilisation', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }

    public function getEvenement($id){
        return  $this->db->select('*')->where('id',$id)->get('evenement')->row_array();

    }
    public function news_section_evenement(){
        return $this->db->order_by('date_debut','desc')->get('evenement',3)->result_array(); 
    }

    public function fetchEvenementDispo($page,$limit){
        $query = $this->db->select('*')
                          ->from('evenement');
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('evenement')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }

    public function createEvenement($photo)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        $this->form_validation->set_rules('lien_evenement_input', 'Lien', 'regex_match[/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\/([\da-z.-]+)(:[0-9]+)?(\/[\w.-]*)*(\?[\w=&%.-]*)?(#[\w.-]*)?$/]');

        if ($this->form_validation->run()) {
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'lien_evenement_input'=>!empty($this->input->post('lien_evenement_input')) ? $this->input->post('lien_evenement_input') : '',
                'photo'       => $photo
            );

            $query = $this->db->insert('evenement', $insert_data);
            if ($query) {
                return ['success' => true, 'message' => 'Événement ajouté avec succès'];
            } else {
                return ['success' => false, 'message' => "Erreur lors d'ajout de l'événement"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }

    public function createEvenementDept($dept_id, $photo)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        $this->form_validation->set_rules('lien_evenement_input', 'Lien', 'regex_match[/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\/([\da-z.-]+)(:[0-9]+)?(\/[\w.-]*)*(\?[\w=&%.-]*)?(#[\w.-]*)?$/]');

        if ($this->form_validation->run()) {
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'lien_evenement_input'=>!empty($this->input->post('lien_evenement_input')) ? $this->input->post('lien_evenement_input') : '',
                'photo'       => $photo,
                'etab_id'     => $dept_id
            );

            $query = $this->db->insert('evenement', $insert_data);
            if ($query) {
                return ['success' => true, 'message' => 'Événement ajouté avec succès'];
            } else {
                return ['success' => false, 'message' => "Erreur lors d'ajout de l'événement"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }


    public function getEvent(){
        $id = $this->input->get('id_evenement');
        return  $this->db->select('*')->where('id',$id)->get('evenement')->row_array();
    }

    public function fetchDataEvents(){
        return $this->db->select('*')->get('evenement')->result_array();
    }
    public function fetchSubscribers($id){
        return $this->db->select('*')->where('id_evenement',$id)->get('subscribers_evenement')->result_array();
    }

    public function update_events($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('evenement', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }

    public function subscribeMail($insert_data){
        return $this->db->insert('subscribers_evenement', $insert_data);
    }

    public function subscribeCompMail($insert_data){
        return $this->db->insert('subscribers_competition', $insert_data);
    }
    public function subscribeProfMail($insert_data){
        return $this->db->insert('subscribers_profiling', $insert_data);
    }

    public function getCompetition($id){
        return  $this->db->select('*')->where('id',$id)->get('competition')->row_array();

    }
    public function getProfiling($id){
        return  $this->db->select('*')->where('id',$id)->get('profiling')->row_array();

    }

    public function getCompeti(){
        $id = $this->input->get('id_competition');
        return  $this->db->select('*')->where('id',$id)->get('competition')->row_array();
    }
    public function getProfili(){
        $id = $this->input->get('id_profiling');
        return  $this->db->select('*')->where('id',$id)->get('profiling')->row_array();
    }

    public function news_section_competition(){
        return $this->db->order_by('date_debut','desc')->get('competition',3)->result_array(); 
    }
    public function news_section_competitiondept($etab_id){
        return $this->db->where('etab_id',$etab_id)->order_by('date_debut','desc')->get('competition',3)->result_array(); 
    }
    public function news_section_profiling(){
        return $this->db->order_by('date_debut','desc')->get('profiling',3)->result_array(); 
    }
    public function news_section_profilingdept($etab_id){
        return $this->db->where('etab_id',$etab_id)->order_by('date_debut','desc')->get('profiling',3)->result_array(); 
    }
    public function createCompetition($photo)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        if ($this->form_validation->run()) {
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'photo'=> $photo
            );

            $query = $this->db->insert('competition', $insert_data);
            if($query){
                return ['success' => true,'message' => "Compétition ajoutée avec succès"];
            }
            else {
                return ['success' => false,'message' => "Erreur lors d'ajout de la compétition"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }
    public function createProfiling($photo)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        if ($this->form_validation->run()) {
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'photo'=> $photo
            );

            $query = $this->db->insert('profiling', $insert_data);
            if($query){
                return ['success' => true,'message' => "Profiling ajouté avec succès"];
            }
            else {
                return ['success' => false,'message' => "Erreur lors d'ajout du profiling"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }
    public function createProfilingDept($photo, $dept_id)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        if ($this->form_validation->run()) {
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'photo'=> $photo,
                'etab_id'=>$dept_id
            );

            $query = $this->db->insert('profiling', $insert_data);
            if($query){
                return ['success' => true,'message' => "Profiling ajouté avec succès"];
            }
            else {
                return ['success' => false,'message' => "Erreur lors d'ajout du profiling"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }
    public function fetchCompetitionDispo($page,$limit){
        $query = $this->db->select('*')
                          ->from('competition');
                        //   ->where('date(date_fin)>=date(CURRENT_DATE)');
        $result =  $query->order_by('id','DESC')->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('competition')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchProfilingDispo($page,$limit){
        $query = $this->db->select('*')
                          ->from('profiling')
                          ->where('date(date_fin)>=date(CURRENT_DATE)');
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('profiling')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }

    public function fetchCompetitionSubscribers($id){
        return $this->db->select('*')->where('id_competition',$id)->get('subscribers_competition')->result_array();
    }
    public function fetchProfilingSubscribers($id){
        return $this->db->select('*')->where('id_profiling',$id)->get('subscribers_profiling')->result_array();
    }
    public function fetchCompetitionSubscribersAccepted($id){
        return $this->db->select('*')->where('id_competition',$id)->where('is_accepted','oui')->get('subscribers_competition')->result_array();
    }
    public function fetchProfilingSubscribersAccepted($id){
        return $this->db->select('*')->where('id_profiling',$id)->where('is_accepted','oui')->get('subscribers_profiling')->result_array();
    }
    public function fetchCompetitionSubscribersRefused($id){
        return $this->db->select('*')->where('id_competition',$id)->where('is_accepted','non')->get('subscribers_competition')->result_array();
    }
    public function fetchProfilingSubscribersRefused($id){
        return $this->db->select('*')->where('id_profiling',$id)->where('is_accepted','non')->get('subscribers_profiling')->result_array();
    }

    public function removeEvents($id){
        return $this->db->delete('evenement', array('id' => $id));
    }

    public function removeCompetitions($id){
        return $this->db->delete('competition', array('id' => $id));
    }
    public function removeProfiling($id){
        return $this->db->delete('profiling', array('id' => $id));
    }

    public function update_competitions($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('competition', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    public function update_profiling($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('profiling', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }

    public function fetchDataCompetitons(){
        return $this->db->select('*')->order_by('date_debut', 'DESC') // Replace with the correct date column
                        ->limit(3)->get('competition')->result_array();
    }
    public function fetchDataProfiling(){
        return $this->db->select('*')->order_by('date_debut', 'DESC') // Replace with the correct date column
                        ->limit(3)->get('profiling')->result_array();
    }
    public function fetchDataProfilingDept($id){
        return $this->db->select('*')->order_by('date_debut', 'DESC')->where('etab_id',$id) // Replace with the correct date column
                        ->limit(3)->get('profiling')->result_array();
    }
    public function fetchDataCompetitonsEtab($id){
        return $this->db->select('*')
                        ->where('etab_id',$id)
                        ->order_by('date_debut', 'DESC') // Replace with the correct date column
                        ->limit(3)->get('competition')->result_array();
    }

    public function getsubscriber($id){
        return  $this->db->select('*')->where('id',$id)->get('subscribers_competition')->row_array();

    }
    public function getsubscriberProfiling($id){
        return  $this->db->select('*')->where('id',$id)->get('subscribers_profiling')->row_array();

    }

    public function accepteSub($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_competition', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    public function accepteSubProfiling($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_profiling', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }

    public function refuseSub($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_competition', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    public function refuseSubProfiling($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_profiling', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    // public function add_newsDept($insert_data){
    //     return $this->db->insert('competition', $insert_data);
    // }
    public function add_newsDept1($insert_data){
        return $this->db->insert('news', $insert_data);
    }
    public function news_section_etab($etab_id) {
        // Ensure etab_id is passed and valid
        if (!empty($etab_id)) {
            return $this->db
                ->where('etab_id', $etab_id) // Filter by etab_id
                ->order_by('created_at', 'desc') // Order by creation date, descending
                ->limit(3) // Limit the results to 3
                ->get('news') // Fetch from the 'news' table
                ->result_array(); // Return the result as an array
        } else {
            // Handle cases where etab_id is not set or invalid
            return []; // Return an empty array or handle as needed
        }
    }
    public function createCompetitionDept($photo)
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
    
        // Form validation rules
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules(
            'description', 
            'Description', 
            'required|regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]'
        );
    
        if ($this->form_validation->run()) {
            // Ensure photo is a string (URL or file path) and not an array
            if (is_array($photo)) {
                // If $photo is an array (in case of an upload failure or incorrect handling), set it to an empty string or handle accordingly
                $photo = isset($photo['file_name']) ? $photo['file_name'] : '';  // Get the file name from the array
            }
    
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'photo'       => $photo,  // Ensure photo is a string value
                'etab_id'     => $dept_id
            );
    
            $query = $this->db->insert('competition', $insert_data);
            if ($query) {
                return ['success' => true, 'message' => "Compétition ajoutée avec succès"];
            } else {
                return ['success' => false, 'message' => "Erreur lors d'ajout de la compétition"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }
    
    public function fetchDataCompetitonsDept( $dept_id){
        return $this->db->select('*')
                ->where('etab_id', $dept_id)
                ->get('competition')
                ->result_array();
    }
    public function fetchDataCompetitons_etab($etab_id) {
        // Ensure etab_id is passed and valid
        if (!empty($etab_id)) {
            return $this->db
                ->where('etab_id', $etab_id) // Filter by etab_id
                ->select('*') // Select all columns
                ->get('competition') // Fetch from the 'competition' table
                ->result_array(); // Return the result as an array
        } else {
            // Handle cases where etab_id is not set or invalid
            return []; // Return an empty array or handle as needed
        }
    }
    public function nbFormations(){
        return $this->db->select('*')->from('formations')->get()->num_rows();
    }
    public function nbStudents(){
        return $this->db->select('*')->from('etudiants')->get()->num_rows();
    }
    public function nbConseillers(){
        return $this->db->select('*')->from('enseignant')->get()->num_rows();
    }
    public function nbCoaching(){
        return $this->db->select('*')->from('coaching')->get()->num_rows();
    }
    public function nbPartenanires(){
        return $this->db->select('*')->from('partenaires')->get()->num_rows();
    }
    public function nbStrAppuie(){
        return $this->db->select('*')->from('structures_appuies')->get()->num_rows();
    }

    public function getCompResult($id): mixed{
        return  $this->db->select('*')->where('id_competition',$id)->get('competition_result')->row_array();
    }
    public function AddResultCompetition($id_competition,$photo){

        $data = array(
            'file' => $photo,
            'id_competition'  => $id_competition
        );
        $query = $this->db->insert('competition_result', $data);
        if($query){
            return ['success' => true,'message' => "Résultat ajoutée avec succès"];
        }
        else {
            return ['success' => false,'message' => "Erreur lors d'ajout de la résultat"];
        }
    }
    public function UpdateResultCompetition($id,$photo){

        $this->db->where('id_competition', $id);
        $data = array(
            'file' => $photo,
        );
        $query = $this->db->update('competition_result', $data);
        if($query){
            return ['success' => true,'message' => "Résultat ajoutée avec succès"];
        }
        else {
            return ['success' => false,'message' => "Erreur lors d'ajout de la résultat"];
        }
    }
    public function fetchCompetitionResultat($page,$limit){
        $query = $this->db->select('c.*,cr.file')
                          ->from('competition c')
                          ->join('competition_result cr','cr.id_competition = c.id');
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('competition')->get()->row_array();
        $total = $count_query['nb'];
        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchSalonEmploi(){
        return $this->db->select('titre,id')->get('salon_emploi')->result_array();
    }

    // Model_news.php
public function getOffresBySalon($salon_id) {
    return $this->db->select('*')
                    ->from('stage_emploi')
                    ->where('salon_id', $salon_id)
                    ->get()
                    ->result_array();
}
public function getOffresByJourneeCarriere($carriere_id) {
    return $this->db->select('*')
                    ->from('stage_emploi')
                    ->where('carriere_id', $carriere_id)
                    ->get()
                    ->result_array();
}

    public function fetchSalonEmploiDept($dept_id){
        return $this->db->select('titre,id')
                ->where('etab_id',$dept_id)
                ->get('salon_emploi')->result_array();
    }
    public function get_salon_emploi($id){
        return $this->db->select('titre,titre-en,image,id,content,content-en,date(created_at) as created_at')->where('id',$id)->get('salon_emploi')->row_array();
    }
    public function removeSalonEmploi($id){
        return $this->db->delete('salon_emploi', array('id' => $id));
    }
    public function update_salon_emploi($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('salon_emploi', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }

    }
    public function add_salon_emploi($insert_data){
        return $this->db->insert('salon_emploi', $insert_data);
    }
    public function getSalonEmploi($id){
        return  $this->db->where('id',$id)->get('salon_emploi')->row_array();

     }

     public function fetchDataSalonEmploiFront($page,$limit){
        $query = $this->db->select('*')->from('salon_emploi');    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('salon_emploi')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchDataSalonEmploiFrontDept($page,$limit,$etab_id){
       $query = $this->db->select('*')->from('salon_emploi')->where('etab_id',$etab_id);    
       $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
       $count_query= $this->db->select('count(*) as nb')->from('salon_emploi')->where('etab_id', $etab_id)->get()->row_array();
       $total = $count_query['nb'];

       $numberOfPages = floor($total/$limit);
       if($total%$limit!=0){
          $numberOfPages++; 
       }
       return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
   }
    public function getSalonSection(){
        return $this->db->order_by('created_at', 'DESC')->limit(3)->get('salon_emploi')->result_array();

    }

    public function fetchDataJourneeCarriere(){
        return $this->db->select('titre,id')->get('journee_carriere')->result_array();
    }
    public function fetchDataJourneeCarriereDept($dept_id){
        return $this->db->select('titre,id')
                ->where('etab_id',$dept_id)
                ->get('journee_carriere')->result_array();
    }
    public function get_journee_carriere($id){
        return $this->db->select('titre,titre-en,image,id,content,content-en,date(created_at) as created_at')->where('id',$id)->get('journee_carriere')->row_array();
    }
    public function removeJourneeCarriere($id){
        return $this->db->delete('journee_carriere', array('id' => $id));
    }
    public function update_journee_carriere($id,$update_data){
        $this->db->where('id', $id);
        $status = $this->db->update('journee_carriere', $update_data);
    
        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }
    
    }
    public function add_journee_carriere($insert_data){
        return $this->db->insert('journee_carriere', $insert_data);
    }
    public function getJourneeCarriere($id){
        return  $this->db->where('id',$id)->get('journee_carriere')->row_array();
    
     }
    
     public function fetchDataJourneeCarriereFront($page,$limit){
        $query = $this->db->select('*')->from('journee_carriere');    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('journee_carriere')->get()->row_array();
        $total = $count_query['nb'];
    
        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchDataJourneeCarriereFrontDept($page,$limit,$etab_id){
       $query = $this->db->select('*')->from('journee_carriere')->where('etab_id',$etab_id);    
       $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
       $count_query= $this->db->select('count(*) as nb')->from('journee_carriere')->where('etab_id', $etab_id)->get()->row_array();
       $total = $count_query['nb'];
    
       $numberOfPages = floor($total/$limit);
       if($total%$limit!=0){
          $numberOfPages++; 
       }
       return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function getJourneeCarriereSection(){
        return $this->db->order_by('created_at', 'DESC')->limit(3)->get('journee_carriere')->result_array();
    
    }
    public function getNewsStrSection(){
        return $this->db->order_by('created_at', 'DESC')->where('added_by != 0')->limit(3)->get('news')->result_array();
    
    }

    public function fetchDataNewsStrFront($page,$limit){
        $query = $this->db->select('*')->from('news')->where('added_by !=0');    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('news')->where('added_by !=0')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
}
