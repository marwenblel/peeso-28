<?php







class Model_coaching extends CI_Model
{



    public function __construct()
    {
        parent::__construct();
    }
    public function createCoaching($coaching){
        $created =  $this->db->insert('coaching',$coaching);
        if(!$created){
            return false;
        }

        $students = $this->input->post('students');
        $nb_seance = intval($this->input->post('nb_seance'));
       
        $insert_id = $this->db->insert_id();
        if(count($students)){
            $student_coaching = array();
            foreach($students as $s){
                $student_coaching[]=[
                    'coaching_id'=>$insert_id,
                    'student_id'=>$s
                ];
            }
            $created =  $this->db->insert_batch('coaching_students',$student_coaching);
            if(!$created){
                return false;

            }
        }

        $seances = array();
        for($i=1;$i<=$nb_seance;$i++){
            $seances[] = [
                'nom'=>$this->input->post('nom_seance_'.$i),
                'date_debut'=>$this->input->post('date_debut_seance_'.$i),
                'date_fin'=>$this->input->post('date_fin_seance_'.$i),
                'coaching_id'=>$insert_id,
                'ordre'=>$i
            ];

        }
        if(count($seances)){
            $created =  $this->db->insert_batch('seances',$seances);
            if(!$created){
                return false;
            }
            return $this->db->where('id',$insert_id)->update('coaching',[
                'nb_seance'=>$nb_seance
            ]);
        }
        else{
            return true;
        }
        
    }
    
    public function fetchCoachingData(){
        return  $this->db->select('c.*,concat(e.nom,e.prenom) as coach')
                  ->from('coaching c')
                  ->join('enseignant e','c.referent_id=e.id')
                  ->get()
                  ->result_array()  
                    ;       
    }
    
    public function updateCoaching($id,$coaching){
        $updated = $this->db->where('id',$id)->update('coaching',$coaching);
        if(!$updated){
           return false;
       }
        else{
            $etudiants = $this->input->post('students');
            if(count($etudiants)){
                $deleted = $this->db->where('coaching_id',$id)->delete('coaching_students');
              
                $etudiants_coaching=array();
                foreach($etudiants as $s){
                    $etudiants_coaching[]=[
                        'coaching_id'=>$id,
                        'student_id'=>$s
                    ];
                }
                return $this->db->insert_batch('coaching_students',$etudiants_coaching);
            }
            else{
                return true;
            }
         }
    }
    public function getAllStudents(){
       return  $this->db->select('*')
                         ->from('etudiants e')
                         ->get()  
                         ->result_array();


    }
    public function createGroup(){


    }
    public function groupeInvitation($studentIds,$coachingId){
        $group_created= $this->db->insert('groupes',['nbre_membres'=>count($studentIds)]);
        $group_id = $this->db->insert_id();
        $student_groups = array();
        if(!$group_created){
            return false;
        }
        foreach($studentIds as $s){
            $student_groups[] = [
                'etudiant_id'=>$s,
                'groupe_id'=>$group_id
            ];
        }
        $created = $this->db->insert_batch('etudiants_groupes',$student_groups);
        if(!$created){
            return false;
        }
        return $this->db->insert('coaching_groupes',[
            'groupe_id'=>$group_id,
            'coaching_id'=>$coachingId
        ]);
    }
    
    public function individualInvitation($studentIds,$coachingId){
        $student_groups = array();
        $coaching_groups = array();
        foreach($studentIds as $s){
                $group_created = $this->db->insert('groupes',['nbre_membres'=>1]);
                if(!$group_created){
                    return false;
                }
                $group_id = $this->db->insert_id();
                $student_groups[]=[
                    'etudiant_id'=>$s,
                    'groupe_id'=>$group_id
                ];
                $coaching_groups[]=[
                    'groupe_id'=>$group_id,
                    'coaching_id'=>$coachingId
                ];
        }
        $created = $this->db->insert_batch('etudiants_groupes',$student_groups);
        if(!$created){
            return false;
        }
        return $this->db->insert_batch('coaching_groupes',$coaching_groups);
        
    }
    public function inviteStudents($coachingId,$inviteType){
        $students = $this->input->post('students');
       
        $studentIds= array();
        foreach($students as $s){
           
            $studentIds[]=intval($s);
        }
        
        $updated = $this->db->where('coaching_id',intval($coachingId))->where_in('etudiant_id',$studentIds)->update('demandes_coaching',[
            'accepted'=>true
        ]);
        if($inviteType=='indiv'){
            return $this->individualInvitation($studentIds,$coachingId);
        }
        else{
            return $this->groupeInvitation($studentIds,$coachingId); 
        }
        
    }
   
    public function getStudentsEmails($studentIds){
        $emails= array();
        $etudiants_emails =  $this->db->select('email')->from('etudiants')->where_in('id',$studentIds)->get()->result_array();
        foreach($etudiants_emails as $e){

            $emails[]=$e['email'];
        }
        return $emails;
    }
    public function getStudentById($studentId){
        return $this->db->select('*')->from('etudiants')->where('id',$studentId)->get()->row_array();

    }
    public function getCoachingById($id){

        return $this->db->select('*')->from('coaching')->where('id',$id)->get()->row_array();


    }
    public function getCoaching($id)
    {
        // Fetch the tuteur's details
        $coaching = $this->getCoachingById($id); // Get tuteur data
    
        if ($coaching) {
           $domaines = $this->db->select('*')->from('domaine')->get()->result_array();
           $domaines_ids = array();
           $coachingDomaines = $this->db->select('*')->from('coaching_domaines')->where('coaching_id',$id)->get()->result_array();
            foreach($coachingDomaines as $r){
                $domaines_ids[]=$r['domaine_id'];

            }
           return [
                'coaching'=>$coaching,
                'domaine_ids'=>$domaines_ids,
                'domaines'=>$domaines
            ];
        }
        else{
            return null;
        }
    
       
    }
    public function getIninvitedStudents($coachingId){
        $alreadyInvited = $this->db->select('eg.etudiant_id,cg.progression')
                                    ->from('etudiants_groupes eg')
                                    ->join('coaching_groupes cg','eg.groupe_id=cg.groupe_id')
                                    ->where('cg.coaching_id',$coachingId)
                                    ->get()
                                    ->result_array();
        $alreadyInvitedIds = array();
        if(count($alreadyInvited)){
            foreach($alreadyInvited as $a){
                $alreadyInvitedIds[]=$a['etudiant_id'];
            }
        }
        $students = $this->db->select('*')->from('etudiants');
        if(count($alreadyInvitedIds)){
            return $students->where_not_in('id',$alreadyInvitedIds)->get()->result_array();
        }
        else{
            return $students->get()->result_array();
        }
        

    }
    private function countCoaching($filter){
        $coaching =   $this->db->select('count(*) as num_rows')
                                ->from('coaching c');

        if(isset($filter['q']) && $filter['q']){
            $coaching =  $coaching->like('c.nom', $filter['q'], 'both');
        }
        $numberRows =  $coaching->get()->row_array();
        return $numberRows['num_rows'];
    }
    public function getCoachingStudent($filter,$etudiantId){
        $filter['limit']=10;
        $coaching =   $this->db->select('c.*,DATEDIFF( c.date_fin, c.date_debut) as nb_jours,concat(e.nom,e.prenom) as coach')
                  ->from('coaching c')
                  ->join('enseignant e','c.referent_id=e.id');
                
        if(isset($filter['q']) && $filter['q']){
            $coaching =  $coaching->like('c.nom', $filter['q'], 'both');
        }
        $coaching = $coaching->limit($filter['limit'],(intval($filter['page'])-1)*$filter['limit'])->get()->result_array();
        return [
            'coaching'=>$coaching,
            'total'=>$this->countCoaching($filter),
            'limit'=>$filter['limit'],
            'currentPage'=>$filter['page'],
            'coachingInscrit'=>$this->getCoachingInscrit($etudiantId),
            'demandes'=>$this->getCoachingDemades($etudiantId)
        ];
    }
    public function getCoachingInscrit($studentId): mixed{
        $coaching_students =  $this->db->select('*')->from('coaching_students')
                                                      ->where('student_id',$studentId)
                                                      ->get()          
                                                      ->result_array();
                                                      
        $coachingIds = array();
        $coachingprogress= array();
        foreach($coaching_students as $f){
            $coachingIds[] = $f['coaching_id'];
            $coachingprogress[$f['coaching_id']] = [
                'progression'=>$f['progression'],
                
            ];
        }
        return [
            'coachingIds'=>$coachingIds,
            'progress'=>$coachingprogress,
           
        ];
    }
    public function getCoachingDemades($studentId): mixed{
        $coaching_students =  $this->db->select('*')->from('demandes_coaching')->where('etudiant_id',$studentId)->get()->result_array();
        $coachingIds = array();
        foreach($coaching_students as $f){
            $coachingIds[] = $f['coaching_id'];
        }
        return [
            'coachingIds'=>$coachingIds,
            
        ];
    }
    public function createDemandeCoaching($demande){
        return $this->db->insert('demandes_coaching',$demande);
    }
    public function fetchNotAcceptedDemandesCoaching(){
        return $this->db->select('dc.id as demande_id,e.*,c.nom as coaching_name')
                        ->from('demandes_coaching dc')
                        ->join('etudiants e','dc.etudiant_id=e.id')
                        ->join('coaching c','dc.coaching_id=c.id')
                        ->where('dc.accepted',false)
                        ->get()
                        ->result_array();


    }
    public function getAcceptedDemandesCoaching(){
        return $this->db->select('dc.id as demande_id,e.*,c.nom as coaching_name')
        ->from('demandes_coaching dc')
        ->join('etudiants e','dc.etudiant_id=e.id')
        ->join('coaching c','dc.coaching_id=c.id')
       ->where('dc.accepted',true)
        ->get()
        ->result_array();

    }
    public function getDemandeCoachingById($demandeId){
        return $this->db->select('*')->from('demandes_coaching')->where('id',$demandeId)->get()->row_array();
    }
    public function acceptDemande($demande_id){
        $demande = $this->getDemandeCoachingById($demande_id);
        if($demande){
          $deleted = $this->db->where('id',$demande_id)->update('demandes_coaching',[
            'accepted'=>true
          ]);
          return $this->db->insert('coaching_students',[
            'coaching_id'=>$demande['coaching_id'],
            'student_id'=>$demande['etudiant_id']
          ]);

        }
        else{
            return false;
        }


    }
    public function getDemandeByStudent($studentId){
        return $this->db->select('dc.accepted,c.*')
                        ->from('demandes_coaching dc')
                        ->join('coaching c','dc.coaching_id=c.id')
                        ->where('dc.etudiant_id',$studentId)
                        ->get()
                        ->result_array();


    }
    public function getDemandeForReferent($refrentId){
        return $this->db->select('dc.id as demande_id,dc.accepted,e.*,c.nom as coaching_name')
                        ->from('demandes_coaching dc')
                        ->join('etudiants e','dc.etudiant_id=e.id')
                        ->join('coaching c','dc.coaching_id=c.id')
                        ->where('c.referent_id',$refrentId)
                        ->get()
                        ->result_array();

    }
    public function publishCoaching($coachingId){
           return $this->db->where('id',$coachingId)->update('coaching',[
                'publie'=>true
            ]);


    }
    public function affecterCoachingToRefrent($refrentId,$coachingId){
        return $this->db->where('id',$coachingId)->update('coaching',[
            'referent_id'=>$refrentId,
        ]);
    }
    public function getRefrentById($refrentId){
        return $this->db->select('*')->from('enseignant')->where('id',$refrentId)->get()->row_array();

    }
    public function getDetailCoaching($coachingId){
            $coaching =$this->getCoachingById($coachingId);
            $domaines = $this->db->select('d.*')->from('coaching_domaines cd')->join('domaine d','cd.domaine_id=d.id')->where('cd.coaching_id',$coachingId)->get()->result_array();

            if(!$coaching){
                return null;
            }
            $referent = null;
            if($coaching['referent_id']){
                $referent = $this->getRefrentById($coaching['referent_id']);
            }
            return [
                'referent'=>$referent,
                'coaching'=>$coaching,
                'domaines'=>$this->getDomainesWithColors($domaines)
            ];

    }
    private function getDomainesWithColors($domaines){
        $colors = array('#1EC902','#F2277E','#44CEA9');
        $domaines_with_colors= array();
        
        foreach($domaines as $d){
            $dom = $d;
            $dom['color']=$colors[rand(0,count($colors)-1)];
            $domaines_with_colors[]=$dom;
        }
        return $domaines_with_colors;

    }
    public function getAllReferents(){
        return $this->db->select('*')->from('enseignant')->get()->result_array();
    }
    public function getCoachingForEnseignant($refrentId){
        return   $this->db->select('c.*,GROUP_CONCAT(d.nom separator ", ") as domaines')
                                ->from('coaching c')
                                ->join('coaching_domaines cd','c.id=cd.coaching_id','left')
                                ->join('domaine d','cd.domaine_id=d.id','left')
                                ->where('c.referent_id',$refrentId)
                                ->group_by('c.id')
                                ->get()
                                ->result_array();


    }
    public function getGroupProgression($coachingId){
        return $this->db->select('cg.id as progression_id,cg.progression,c.nom as coaching_name,group_concat(concat(e.nom," ",e.prenom) SEPARATOR ",") as etudiant_names ,group_concat(case when u.photo is null then "default.jpg" else u.photo end   SEPARATOR ",") as etudiants_photos ')
                        ->from('coaching_groupes cg')
                        ->join('coaching c','cg.coaching_id=c.id')
                        ->join('etudiants_groupes eg','cg.groupe_id=eg.groupe_id','left')
                        ->join('etudiants e','eg.etudiant_id=e.id')
                        ->join('users u','eg.etudiant_id=u.etudiant_id')
                        ->where('cg.coaching_id',$coachingId)
                        ->group_by('cg.groupe_id')
                        ->get()
                        ->result_array();
    }
    public function prepareProgressPage($coachingId,$userRole,$referentId=null){
            $coaching = $this->db
                              ->select('*')  
                              ->from('coaching')  
                              ->where('id',$coachingId)
                              ;    
            if($userRole=='Administrateur'){
                return $coaching->get()->row_array();
            }
            else{
                return $coaching->where('referent_id',$referentId)->get()->row_array();
            }
    }
    public function prepareParcoursPage($group_coaching_id){
        $group_coaching = $this->db->select('*')
                                    ->from('coaching_groupes')
                                    ->where('id',$group_coaching_id)
                                    ->get()
                                    ->row_array();
        if($group_coaching){
            $details = $this->getDetailCoaching($group_coaching['coaching_id']);
            $details['etudiants'] = $this->db->select('e.*,case when u.photo is null then concat("default.","jpg") else u.photo end as profile_picture')
                                             ->from('etudiants_groupes eg')  
                                             ->join('etudiants e','eg.etudiant_id=e.id') 
                                             ->join('users u','e.id=u.etudiant_id')
                                             ->where('eg.groupe_id',$group_coaching['groupe_id'])
                                             ->get() 
                                             ->result_array();  
            return $details;
        }   
        else{
            return null;
        }                          
    }
    public function prepareCreateCoachingForm(){
            $etudiant = $this->getAllStudents();
            $referents = $this->getAllReferents();
            return [
                'students'=>$etudiant,
                'referents'=>$referents
            ];
    }
    public function prepareUpdateCoachingPage($coachingId){
        $coaching = $this->getCoachingById($coachingId);
        if(!$coaching){
            return null;
        }
        $coaching_etudiants = $this->db->select('*')->from('coaching_students')->where('coaching_id',$coachingId)->get()->result_array();
        $etudiantIds = array();
        foreach($coaching_etudiants as $cs){
            $etudiantIds[]= $cs['student_id'];
        }
        return [
            'coaching'=>$coaching,
            'etudiantIds'=>$etudiantIds,
            'all_students'=>$this->getAllStudents()
        ];
    }
    public function getMembers($coachingId){
        return [
            'etudiants'=>$this->db->select('e.*,case when u.photo is null then concat("default.","jpg") else u.photo end as profile_picture')
            ->from('coaching_students cs')
            ->join('etudiants e','cs.student_id=e.id')
             ->join('users u','e.id=u.etudiant_id')
             ->where('cs.coaching_id',$coachingId)               
             ->get()
             ->result_array()
        ];


    }
    public function eliminateMember($coachingId,$etudiant_id){
        return $this->db->where('student_id',$etudiant_id)
                        ->where('coaching_id',$coachingId)
                        ->delete('coaching_students');



    }
    
    public function getAllCoaching(){
        return $this->db->select('c.*, u.photo as photo_ref, concat(e.prenom, " " ,e.nom ) as nom_ref, group_concat(d.nom separator " | ") as nom_dom')
                        ->from('coaching c')
                        ->join('enseignant e', 'referent_id = e.id','left')
                        ->join('users u','e.id = u.enseignant_id','left')
                        ->join('coaching_domaines cd','cd.coaching_id = c.id', 'left')
                        ->join('domaine d', 'cd.domaine_id = d.id', 'left')
                        ->group_by('c.id')
                        ->order_by('c.date_debut', 'DESC')
                        ->limit(3)
                        ->get()
                        ->result_array();
    }
    public function getAllCoachingDept($id){
        return $this->db->select('c.*, u.photo as photo_ref, concat(e.prenom, " " ,e.nom ) as nom_ref, group_concat(d.nom separator " | ") as nom_dom')
                        ->from('coaching c')
                        ->join('enseignant e', 'referent_id = e.id','left')
                        ->join('users u','e.id = u.enseignant_id','left')
                        ->join('coaching_domaines cd','cd.coaching_id = c.id', 'left')
                        ->join('domaine d', 'cd.domaine_id = d.id', 'left')
                        ->where('c.etab_id',$id)
                        ->group_by('c.id')
                        ->order_by('c.date_debut', 'DESC')
                        ->limit(3)
                        ->get()
                        ->result_array();
    }
    public function fetchDataCoachingFront($page,$limit){
       
        $query = $this->db->select('concat(e.nom," ",e.prenom) as referent,f.*,case when u.photo is null then concat("default",".png") else u.photo end as profile_picture')
                                    ->from('coaching f')
                                    ->join('enseignant e','f.referent_id=e.id')
                                    ->join('users u','e.id=u.enseignant_id')

                                        ;    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('coaching')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchDataCoachingFrontDept($page,$limit,$etab_id){
       
        $query = $this->db->select('concat(e.nom," ",e.prenom) as referent,f.*,case when u.photo is null then concat("default",".png") else u.photo end as profile_picture')
                                    ->from('coaching f')
                                    ->join('enseignant e','f.referent_id=e.id')
                                    ->join('users u','e.id=u.enseignant_id')
                                    ->where('f.etab_id',$etab_id)

                                        ;    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('coaching')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
    public function fetchCoachingDataDept($dept_id){
        return  $this->db->select('c.*,concat(e.nom,e.prenom) as coach')
                  ->from('coaching c')
                  ->join('enseignant e','c.referent_id=e.id')
                  ->where('c.etab_id',$dept_id)
                  ->get()
                  ->result_array()  
                    ;       
    }
    public function fetchNotAcceptedDemandesCoachingDept($dept_id){
        return $this->db->select('dc.id as demande_id,e.*,c.nom as coaching_name')
                        ->from('demandes_coaching dc')
                        ->join('etudiants e','dc.etudiant_id=e.id')
                        ->join('coaching c','dc.coaching_id=c.id')
                        ->where('dc.accepted',false)
                        ->where('dc.etab_id', $dept_id)
                        ->get()
                        ->result_array();


    }    
    public function prepareEvaluationForReferent($seance_id, $referent_id)
    {
        $evaluation = $this->findOrCreateEvaluationForReferent($seance_id, $referent_id);
        return [
            'evaluation' => $evaluation
        ];
    }
    public function findOrCreateEvaluationForReferent($seance_id, $referent_id)
    {
        $evaluation = $this->db->select('*')->from('evaluation_referents')->where('referent_id', $referent_id)->where('seance_id', $seance_id)->get()->row_array();
        if (!$evaluation) {
            $created =  $this->db->insert('evaluation_referents', [
                'referent_id' => $referent_id,
                'seance_id' => $seance_id,
                'respect' => 'respect',
                'realisation' => 'realisation',
                'comment' => 'comment',
                'signature' => null
            ]);
            return $this->db->select('*')->from('evaluation_referents')->where('referent_id', $referent_id)->where('seance_id', $seance_id)->get()->row_array();
        } else {
            return $evaluation;
        }
    }

}