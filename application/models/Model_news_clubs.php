<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_news_clubs extends CI_Model {

    // Constructor to load the database
    public function __construct() {
        parent::__construct();
        $this->load->database();  // Load the database
    }

    // Insert news club record
    public function insert_news($data) {
        $this->db->insert('news_clubs', $data);
        return $this->db->insert_id();  // Return the inserted ID
    }

    // Update news club record
    public function update_news($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('news_clubs', $data);
    
        if ($this->db->affected_rows() > 0) {
            // Successful update
            return true ;
        } elseif ($this->db->affected_rows() === 0) {
            // No rows updated (e.g., data is the same as the existing row)
            return false ;
        } else {
            // Error occurred during the query
            $db_error = $this->db->error(); // Get error details
            return false ;
        }
    }
    

    // Get news club by club ID
    public function get_news_by_club($id_club) {
        $this->db->where('id_club', $id_club);
        $query = $this->db->get('news_clubs');
        return $query->result_array();  // Return result as an array
    }

    // Get a specific news record by ID
    public function get_news_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('news_clubs');
        return $query->row_array();  // Return a single result
    }

    // Delete news club record by ID
    public function delete_news($id) {
        $this->db->where('id', $id);
        $this->db->delete('news_clubs');
        return $this->db->affected_rows();  // Return the number of affected rows
    }
    public function getNews($id){
        return $this->db->select('
                    news_clubs.titre,
                    news_clubs.image,
                    news_clubs.id,
                    news_clubs.content,
                    news_clubs.created_at,
                    clubs.nom_du_club,
                    clubs.id as id_club
                ')
                ->from('news_clubs')
                ->join('clubs', 'clubs.id = news_clubs.id_club', 'inner') // Join news_clubs with clubs
                ->where('news_clubs.id', $id)
                ->get()
                ->row_array();
    }
    public function getNewsAdmin(){
        return $this->db->select('
                    news_clubs.titre,
                    news_clubs.image,
                    news_clubs.id,
                    news_clubs.content,
                    news_clubs.created_at,
                    clubs.nom_du_club,
                    clubs.id as id_club
                ')
                ->from('news_clubs')
                ->join('clubs', 'clubs.id = news_clubs.id_club', 'inner') // Join news_clubs with clubs
                ->get()
                ->row_array();
    }
    public function add_news_club($insert_data){
        return $this->db->insert('news_clubs', $insert_data);
    }
    public function fetchDataNewsClubFront($page,$limit){
       
        $query = $this->db->select('f.id as id_news_club ,f.content,f.titre,f.image,f.created_at,f.id_club,e.*')
                                    ->from('news_clubs f')
                                    ->join('clubs e','e.id=f.id_club')

                                        ;    
        $result =  $query->limit($limit,($page-1)*$limit)->get()->result_array();
        $count_query= $this->db->select('count(*) as nb')->from('formations')->get()->row_array();
        $total = $count_query['nb'];

        $numberOfPages = floor($total/$limit);
        if($total%$limit!=0){
           $numberOfPages++; 
        }
        return ['data'=>$result,'numberOfPages'=>$numberOfPages,'page'=>$page];
    }
}
