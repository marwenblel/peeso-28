<?php







class Model_certificats extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function fetchDataCertificats()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        if (isset($dept_id)) {
            return $this->db->select('*')->where('etab_id', $dept_id)->order_by('date_debut', 'DESC') // Replace with the correct date column
                ->get('certificats')->result_array();
        } else {
            return $this->db->select('*')->order_by('date_debut', 'DESC') // Replace with the correct date column
                ->get('certificats')->result_array();
        }
    }


    public function fetchDataCertificatsEtab($id)
    {
        return $this->db->select('*')
            ->where('etab_id', $id)
            ->order_by('date_debut', 'DESC') // Replace with the correct date column
            ->limit(3)->get('certificats')->result_array();
    }
    public function getCertificats($id)
    {
        return  $this->db->select('*')->where('id', $id)->get('certificats')->row_array();
    }
    public function fetchCertificatsSubscribers($id)
    {
        return $this->db->select('*')->where('id_certificats',$id)->get('subscribers_certificats')->result_array();
    }
    public function fetchCertificatsDispo($page, $limit)
    {
        $query = $this->db->select('*')
            ->from('certificats')
            ->where('date(date_fin)>=date(CURRENT_DATE)');
        $result =  $query->limit($limit, ($page - 1) * $limit)->get()->result_array();
        $count_query = $this->db->select('count(*) as nb')->from('certificats')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total / $limit);
        if ($total % $limit != 0) {
            $numberOfPages++;
        }
        return ['data' => $result, 'numberOfPages' => $numberOfPages, 'page' => $page];
    }
    public function fetchCertificatsResultat($page, $limit)
    {
        $query = $this->db->select('e.*,c.file')
            ->from('certificats e')
            ->join('certificats_result c', 'c.id_certificats = e.id');
        $result =  $query->limit($limit, ($page - 1) * $limit)->get()->result_array();
        $count_query = $this->db->select('count(*) as nb')->from('certificats')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total / $limit);
        if ($total % $limit != 0) {
            $numberOfPages++;
        }
        return ['data' => $result, 'numberOfPages' => $numberOfPages, 'page' => $page];
    }
    public function fetchCertificatsSubscribersAccepted($id)
    {
        return $this->db->select('*')->where('id_certificats', $id)->where('is_accepted', 'non')->get('subscribers_certificats')->result_array();
    }
    public function fetchCertificatsSubscribersRefused($id)
    {
        return $this->db->select('*')->where('id_certificats', $id)->where('is_accepted', 'non')->get('subscribers_certificats')->result_array();
    }
    public function getsubscriber($id)
    {
        return  $this->db->select('*')->where('id', $id)->get('subscribers_certificats')->row_array();
    }
    public function accepteSub($id, $update_data)
    {
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_certificats', $update_data);

        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }
    }
    public function refuseSub($id, $update_data)
    {
        $this->db->where('id', $id);
        $status = $this->db->update('subscribers_certificats', $update_data);

        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }
    }
    public function removeCertificats($id)
    {
        return $this->db->delete('certificats', array('id' => $id));
    }
    public function GetCertificationsResult($id)
    {
        return $this->db->select('certificats_result')->where('id_certificats', $id)->row_array();
    }
    public function getCertificatsResult($id): mixed
    {
        return  $this->db->select('*')->where('id_certificats', $id)->get('certificats_result')->row_array();
    }
    public function AddResultCertificats($id_certif, $photo)
    {
        $data = array(
            'file'         => $photo,
            'id_certificats'  => $id_certif
        );
        $query = $this->db->insert('certificats_result', $data);
        if ($query) {
            return ['success' => true, 'message' => "Certification ajoutée avec succès"];
        } else {
            return ['success' => false, 'message' => "Erreur lors d'ajout de la Certification"];
        }
    }
    public function UpdateResultCertificats($id, $photo)
    {
        $this->db->where('id_certificats', $id);
        $data = array(
            'file'         => $photo,
        );
        $query = $this->db->update('certificats_result', $data);
        if ($query) {
            return ['success' => true, 'message' => "Certification ajoutée avec succès"];
        } else {
            return ['success' => false, 'message' => "Erreur lors d'ajout de la Certification"];
        }
    }
    public function createCertificats($photo)
    {
        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\- ]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$#]');
        if ($this->form_validation->run() === true) {
            $dept_id = $this->session->userdata()['logged']['etab_id'];
            $insert_data = array(
                'nom'         => $this->input->post('nom'),
                'date_debut'  => $this->input->post('date_debut'),
                'date_fin'    => $this->input->post('date_fin'),
                'description' => $this->input->post('description'),
                'photo' => $photo
            );
            if (isset($dept_id)) {
                $insert_data['etab_id'] = $dept_id;
            }


            $query = $this->db->insert('certificats', $insert_data);
            if ($query) {
                return ['success' => true, 'message' => "Certification ajoutée avec succès"];
            } else {
                return ['success' => false, 'message' => "Erreur lors d'ajout de la Certification"];
            }
        } else {
            return ['success' => false, 'message' => validation_errors()];
        }
    }
    public function update_certificats($id, $update_data)
    {
        $this->db->where('id', $id);
        $status = $this->db->update('certificats', $update_data);

        if ($this->db->affected_rows() > 0) {
            return true; // Return true when the update is successful
        } else {
            $error = $this->db->error(); // Get the database error
            log_message('error', 'Database Error: ' . $error['message']);
            return false; // Return false when there's an error or no rows were affected
        }
    }
    public function news_section_certificats()
    {
        return $this->db
            ->where('date(date_fin)>=date(CURRENT_DATE)')
            // System date is less than or equal to date_fin
            ->order_by('date_debut', 'desc')
            ->get('certificats')
            ->result_array();
    }
    public function news_section_certificatsdept($etab_id)
    {
        return $this->db
            ->where('date(date_fin)>=date(CURRENT_DATE)')
            ->where('etab_id', $etab_id)
            ->order_by('date_debut', 'desc')
            ->get('certificats')
            ->result_array();
    }
    public function getCertificatsStudent($filter, $etudiantId)
    {
        $filter['limit'] = 10;
        $formation =   $this->db->select('f.*,DATEDIFF( f.date_fin, f.date_debut) as nb_jours')
            ->from('certificats f');


        if (isset($filter['q']) && $filter['q']) {
            $formation =  $formation->like('f.nom', $filter['q'], 'both');
        }
        $formation = $formation->limit($filter['limit'], (intval($filter['page']) - 1) * $filter['limit'])->get()->result_array();
        return [
            'formations' => $formation,
            'total' => $this->countCertificats($filter),
            'limit' => $filter['limit'],
            'currentPage' => $filter['page'],
            'formationInscrit' => $this->getCertificatsInscrit($etudiantId),
            'demandes' => $this->getCertificatsDemades($etudiantId)
        ];
    }
    private function countCertificats($filter)
    {
        $formation =   $this->db->select('count(*) as num_rows')
            ->from('certificats f');

        if (isset($filter['q']) && $filter['q']) {
            $formation =  $formation->like('f.nom', $filter['q'], 'both');
        }
        $numberRows =  $formation->get()->row_array();
        return $numberRows['num_rows'];
    }
    public function getCertificatsInscrit($studentId): mixed
    {
        $formations_students =  $this->db->select('*')->from('subscribers_certificats')
            ->where('id_students', $studentId)
            ->where('is_accepted', 'oui')
            ->get()
            ->result_array();

        $formationIds = array();
        $formationprogress = array();
        foreach ($formations_students as $f) {
            $formationIds[] = $f['id_certificats'];
        }
        return [
            'formationIds' => $formationIds
        ];
    }
    public function getCertificatsDemades($studentId): mixed
    {
        $formations_students =  $this->db->select('*')->from('subscribers_certificats')->where('id_students', $studentId)->get()->result_array();
        $formationIds = array();
        foreach ($formations_students as $f) {
            $formationIds[] = $f['id_certificats'];
        }
        return [
            'formationIds' => $formationIds,

        ];
    }
    public function createDemandeCertificats($demande)
    {
        return $this->db->insert('subscribers_certificats', $demande);
    }
    public function getCertif(){
        $id = $this->input->get('id_certtificats');
        return  $this->db->select('*')->where('id',$id)->get('certificats')->row_array();
    }
    public function subscribeCompMail($insert_data){
        return $this->db->insert('subscribers_certificats', $insert_data);
    }
}
