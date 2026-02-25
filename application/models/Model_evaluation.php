<?php







class Model_evaluation extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function updateOrganismeEvaluation($seanceId, $inserted_data)
    {
        $deleted = $this->deleteOrganismeEvaluation($seanceId);
        if (!$deleted) {
            return ['success' => false, 'error' => 'Failed to delete existing organisme evaluation.'];
        }

        $criteres_seances = [];
        $criteres = $this->db->select('*')
            ->from('critere_evaluation_organisme')
            ->get()
            ->result_array();
        foreach ($criteres as $c) {
            $criteres_seances[] = [
                'note' => $_POST['note_critere_' . $c['id']] ?? 1,
                'seance_id' => $seanceId,
                'critere_id' => $c['id']
            ];
        }

        $inserted = $this->db->insert_batch('critere_evaluation_organisme_seances', $criteres_seances);
        if (!$inserted) {
            return ['success' => false, 'error' => 'Failed to insert critere evaluation organisme seances.', 'db_error' => $this->db->error()];
        }

        $updated = $this->db->where('seance_id', $seanceId)->update('evaluation_organisme_seances', $inserted_data);
        if (!$updated) {
            return ['success' => false, 'error' => 'Failed to update evaluation organisme seances.', 'db_error' => $this->db->error()];
        }

        $seance_updated = $this->db->where('id', $seanceId)->update('seances', [
            'fiche_organisme_ready' => true
        ]);
        if (!$seance_updated) {
            return ['success' => false, 'error' => 'Failed to update seance.', 'db_error' => $this->db->error()];
        }

        return ['success' => true];
    }

    public function updateOrganismeEvaluationCoaching($seanceId, $inserted_data)
    {
        $deleted = $this->deleteOrganismeEvaluation($seanceId);
        if (!$deleted) {
            return ['success' => false, 'error' => 'Failed to delete existing organisme evaluation.'];
        }

        $criteres_seances = [];
        $criteres = $this->db->select('*')
            ->from('critere_evaluation_organisme')
            ->get()
            ->result_array();
        foreach ($criteres as $c) {
            $criteres_seances[] = [
                'note' => $_POST['note_critere_' . $c['id']] ?? 1,
                'seance_id' => $seanceId,
                'critere_id' => $c['id']
            ];
        }

        $inserted = $this->db->insert_batch('critere_evaluation_organisme_seances_coaching', $criteres_seances);
        if (!$inserted) {
            return ['success' => false, 'error' => 'Failed to insert critere evaluation organisme seances.', 'db_error' => $this->db->error()];
        }

        $updated = $this->db->where('seance_id', $seanceId)->update('evaluation_organisme_seances', $inserted_data);
        if (!$updated) {
            return ['success' => false, 'error' => 'Failed to update evaluation organisme seances.', 'db_error' => $this->db->error()];
        }

        $seance_updated = $this->db->where('id', $seanceId)->update('seances', [
            'fiche_organisme_ready' => true
        ]);
        if (!$seance_updated) {
            return ['success' => false, 'error' => 'Failed to update seance.', 'db_error' => $this->db->error()];
        }

        return ['success' => true];
    }

    public function deleteOrganismeEvaluation($seanceId)
    {
        return $this->db->where('seance_id', $seanceId)->delete('critere_evaluation_organisme_seances');
    }
    public function deleteOrganismeEvaluationCoaching($seanceId)
    {
        return $this->db->where('seance_id', $seanceId)->delete('critere_evaluation_organisme_seances_coaching');
    }
    public function findOrCreateParametersForEvaluationOrGanisme($seance_id)
    {
        $criteres_seances = $this->db->select('cs.note,c.*')
            ->from('critere_evaluation_organisme_seances cs')
            ->join('critere_evaluation_organisme c', 'cs.critere_id=c.id')
            ->where('cs.seance_id', $seance_id)
            ->get()
            ->result_array();

        if (count($criteres_seances)) {
            return  $criteres_seances;
        } else {
            $criteres = $this->db->select('*')->from('critere_evaluation_organisme')->get()->result_array();
            $criteres_seances = array();
            foreach ($criteres as $c) {
                $criteres_seances[] = [
                    'critere_id' => $c['id'],
                    'seance_id' => $seance_id,
                    'note' => 1
                ];
            }
            $created = $this->db->insert_batch('critere_evaluation_organisme_seances', $criteres_seances);
            if ($created) {
                return $this->db->select('cs.*,c.critere,c.coeff')
                    ->from('critere_evaluation_organisme_seances cs')
                    ->join('critere_evaluation_organisme c', 'cs.critere_id=c.id')
                    ->where('seance_id', $seance_id)
                    ->get()
                    ->result_array();
            } else {
                return false;
            }
        }
    }
    public function findOrCreateParametersForEvaluationOrGanismeCoaching($seance_id)
    {
        $criteres_seances = $this->db->select('cs.note,c.*')
            ->from('critere_evaluation_organisme_seances_coaching cs')
            ->join('critere_evaluation_organisme c', 'cs.critere_id=c.id')
            ->where('cs.seance_id', $seance_id)
            ->get()
            ->result_array();

        if (count($criteres_seances)) {
            return  $criteres_seances;
        } else {
            $criteres = $this->db->select('*')->from('critere_evaluation_organisme')->get()->result_array();
            $criteres_seances = array();
            foreach ($criteres as $c) {
                $criteres_seances[] = [
                    'critere_id' => $c['id'],
                    'seance_id' => $seance_id,
                    'note' => 1
                ];
            }
            $created = $this->db->insert_batch('critere_evaluation_organisme_seances_coaching', $criteres_seances);
            if ($created) {
                return $this->db->select('cs.*,c.critere,c.coeff')
                    ->from('critere_evaluation_organisme_seances_coaching cs')
                    ->join('critere_evaluation_organisme c', 'cs.critere_id=c.id')
                    ->where('seance_id', $seance_id)
                    ->get()
                    ->result_array();
            } else {
                return false;
            }
        }
    }
    public function getEvaluationSeanceOrganism($seanceId)
    {
        return $this->db->select('*')->from('evaluation_organisme_seances')->where('seance_id', $seanceId)->get()->row_array();
    }
    public function findOrCreateEvaluationOrganisme($seanceId)
    {
        $evaluation = $this->getEvaluationSeanceOrganism($seanceId);

        if (!$evaluation) {
            $this->db->insert('evaluation_organisme_seances', [
                'agrement' => 1,
                'refus_1' => 1,
                'maintien' => 1,
                'refus_2' => 1,
                'suggestion' => "suggestion",
                'date_evaluation' => null,
                'signature' => null,

                'seance_id' => $seanceId,
            ]);
            return $this->getEvaluationSeanceOrganism($seanceId);
        }
        return $evaluation;
    }
    public function prepareOrganismeEvaluationForm($seanceId)
    {
        $criteres_seances = $this->findOrCreateParametersForEvaluationOrGanisme($seanceId);
        $evaluation = $this->findOrCreateEvaluationOrganisme($seanceId);
        return [
            'criteres' => $criteres_seances,
            'evaluation' => $evaluation
        ];
    }
    public function prepareOrganismeEvaluationFormCoaching($seanceId)
    {
        $criteres_seances = $this->findOrCreateParametersForEvaluationOrGanismeCoaching($seanceId);
        $evaluation = $this->findOrCreateEvaluationOrganisme($seanceId);
        return [
            'criteres' => $criteres_seances,
            'evaluation' => $evaluation
        ];
    }
    public function findOrCreateParametersForRealisation($seance_id)
    {

        $criteres_seances = $this->db->select('rs.date_realise,rs.visa,rs.commentaies,r.*')
            ->from('realisation_seances rs')
            ->join('realisation_etapes r', 'rs.realisation_id=r.id')
            ->where('rs.seance_id', $seance_id)
            ->get()
            ->result_array();

        if (count($criteres_seances)) {
            return  $criteres_seances;
        } else {
            $criteres = $this->db->select('*')->from('realisation_etapes')->get()->result_array();
            $criteres_seances = array();
            foreach ($criteres as $c) {
                $criteres_seances[] = [
                    'realisation_id' => $c['id'],
                    'seance_id' => $seance_id,
                    'visa' => "visa",
                    'commentaies' => "commentaies",
                    'date_realise' => date('Y-m-d')
                ];
            }
            $created = $this->db->insert_batch('realisation_seances', $criteres_seances);
            if ($created) {
                return $this->db->select('rs.date_realise,rs.visa,rs.commentaies,r.*')
                    ->from('realisation_seances rs')
                    ->join('realisation_etapes r', 'rs.realisation_id=r.id')
                    ->where('rs.seance_id', $seance_id)
                    ->get()
                    ->result_array();
            } else {
                return false;
            }
        }
    }
    public function findOrCreateParametersForEntreesSortie($seance_id)
    {

        $criteres_seances = $this->db->select('es.comment,es.adequation,es.applicable,e.*')
            ->from('element_entrees_seances es')
            ->join('elements_entrees e', 'es.element_entree_id=e.id')
            ->where('es.seance_id', $seance_id)
            ->get()
            ->result_array();

        if (count($criteres_seances)) {
            return  $criteres_seances;
        } else {
            $criteres = $this->db->select('*')->from('elements_entrees')->get()->result_array();
            $criteres_seances = array();
            foreach ($criteres as $c) {
                $criteres_seances[] = [
                    'element_entree_id' => $c['id'],
                    'applicable' => false,
                    'adequation' => false,
                    'comment' => "comment",
                    'seance_id' => $seance_id
                ];
            }
            $created = $this->db->insert_batch('element_entrees_seances', $criteres_seances);
            if ($created) {
                return $this->db->select('es.comment,es.adequation,es.applicable,es.comment,e.*')
                    ->from('element_entrees_seances es')
                    ->join('elements_entrees e', 'es.element_entree_id=e.id')
                    ->where('es.seance_id', $seance_id)
                    ->get()
                    ->result_array();
            } else {
                return false;
            }
        }
    }
    public function getEvaluationSeanceFicheSuivie($seanceId)
    {
        return $this->db->select('*')->from('fiche_suivie_seances')->where('seance_id', $seanceId)->get()->row_array();
    }
    public function findOrCreateEvaluationFicheSuivie($seanceId)
    {
        $evaluation = $this->getEvaluationSeanceFicheSuivie($seanceId);

        if (!$evaluation) {
            $this->db->insert('fiche_suivie_seances', [
                'dossier' => true,
                'pieces' => true,
                'dossier_cloture' => true,
                'comment' => 'comment',
                'date_evaluation' => null,
                'signature' => null,

                'seance_id' => $seanceId,
            ]);
            return $this->getEvaluationSeanceFicheSuivie($seanceId);
        }
        return $evaluation;
    }
    public function prepareFicheSuivieForm($seanceId)
    {
        $elementsRealisation = $this->findOrCreateParametersForRealisation($seanceId);
        $elementsEntrees = $this->findOrCreateParametersForEntreesSortie($seanceId);
        $evaluation = $this->findOrCreateEvaluationFicheSuivie($seanceId);
        return [
            'realisation' => $elementsRealisation,
            'elements_entrees' => $elementsEntrees,
            'evaluation' => $evaluation
        ];
    }

    public function deleteFicheSuivieEvaluation($seanceId)
    {
        $deleted =  $this->db->where('seance_id', $seanceId)->delete('element_entrees_seances');
        return $this->db->where('seance_id', $seanceId)->delete('realisation_seances');
    }
    public function setEntreesEvaluation($seanceId)
    {
        $criteres_seances = array();
        $criteres = $this->db->select('*')
            ->from('elements_entrees')
            ->get()
            ->result_array();
        foreach ($criteres as $c) {
            if (isset($_POST['applicable_' . $c['id']])) {
                $criteres_seances[] = [

                    'adequation' => isset($_POST['applicable_' . $c['id']]) ? true : false,
                    'applicable' => isset($_POST['applicable_' . $c['id']]) ? true : false,
                    'seance_id' => $seanceId,
                    'element_entree_id' => $c['id'],
                    'comment' => $_POST['comment_' . $c['id']],

                ];
            }else{
                $criteres_seances[] = [

                    'adequation' =>  false,
                    'applicable' =>  false,
                    'seance_id' => $seanceId,
                    'element_entree_id' => $c['id'],
                    'comment' => $_POST['comment_' . $c['id']],

                ];
            }
        }
        //$filePath = FCPATH . '/criteres_seances_debug.json';

        // Save the array as a JSON file
        //file_put_contents($filePath, json_encode($_POST, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Optionally log the file path
        return $this->db->insert_batch('element_entrees_seances', $criteres_seances);
    }
    public function   updateFicheSuivieEvaluation($seanceId, $inserted_data)
    {
        $deleted  = $this->deleteOrganismeEvaluation($seanceId);
        if ($deleted) {
            $criteres_seances = array();
            $criteres = $this->db->select('*')
                ->from('realisation_etapes')
                ->get()
                ->result_array();
            foreach ($criteres as $c) {
                if (isset($_POST['date_realise_' . $c['id']])) {
                    $criteres_seances[] = [
                        'date_realise' => $_POST['date_realise_' . $c['id']],
                        'seance_id' => $seanceId,
                        'realisation_id' => $c['id'],
                        'commentaies' => $_POST['commentaies_' . $c['id']],
                        'visa' => 'visa'
                    ];
                }
            }
            $inserted =  $this->db->insert_batch('realisation_seances', $criteres_seances);
            if ($inserted) {
                $entree = $this->setEntreesEvaluation($seanceId);
                if ($entree) {
                    $updated =  $this->db->where('seance_id', $seanceId)->update('fiche_suivie_seances', $inserted_data);
                    if ($updated) {
                        return  $this->db->where('id', $seanceId)->update('seances', [
                            'fiche_suivie_ready' => true
                        ]);
                    }
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function findOrCreateParametersForEvaluationChaude($seance_id, $etudiantId)
    {
        $criteres_seances = $this->db->select('cs.note,c.*')
            ->from('critere_evaluation_chaud_seances cs')
            ->join('critere_evaluation_chaud c', 'cs.critere_id=c.id')
            ->where('cs.seance_id', $seance_id)
            ->where('cs.etudiant_id', $etudiantId)
            ->get()
            ->result_array();

        if (count($criteres_seances)) {
            return  $criteres_seances;
        } else {
            $criteres = $this->db->select('*')->from('critere_evaluation_chaud')->get()->result_array();
            $criteres_seances = array();
            foreach ($criteres as $c) {
                $criteres_seances[] = [
                    'critere_id' => $c['id'],
                    'seance_id' => $seance_id,
                    'etudiant_id' => $etudiantId,
                    'note' => 1
                ];
            }
            $created = $this->db->insert_batch('critere_evaluation_chaud_seances', $criteres_seances);
            if ($created) {
                return $this->db->select('cs.note,c.*')
                    ->from('critere_evaluation_chaud_seances cs')
                    ->join('critere_evaluation_chaud c', 'cs.critere_id=c.id')
                    ->where('cs.seance_id', $seance_id)
                    ->where('cs.etudiant_id', $etudiantId)
                    ->get()
                    ->result_array();
            } else {
                return false;
            }
        }
    }
    public function getEvaluationSeanceChaude($seanceId, $etudiantId)
    {
        return $this->db->select('*')->from('evaluation_chaud_seances')->where('seance_id', $seanceId)->where('etudiant_id', $etudiantId)->get()->row_array();
    }
    public function findOrCreateEvaluationChaude($seanceId, $etudiantId)
    {
        $evaluation = $this->getEvaluationSeanceChaude($seanceId, $etudiantId);

        if (!$evaluation) {
            $this->db->insert('evaluation_chaud_seances', [
                'commentaires' => 'commentaires',
                'date_evaluation' => null,
                'seance_id' => $seanceId,
                'etudiant_id' => $etudiantId
            ]);
            return $this->getEvaluationSeanceChaude($seanceId, $etudiantId);
        }
        return $evaluation;
    }
    public function deleteChaudeEvaluation($seanceId, $etudiantId)
    {
        return $this->db->where('seance_id', $seanceId)->where('etudiant_id', $etudiantId)->delete('critere_evaluation_chaud_seances');
    }
    public function getSeanceById($id)
    {
        return $this->db->select('*')->from('seances')->where('id', $id)->get()->row_array();
    }
    public function updateChaudeEvaluation($seanceId, $etudiantId, $inserted_data)
    {
        $deleted  = $this->deleteChaudeEvaluation($seanceId, $etudiantId);
        if ($deleted) {
            $criteres_seances = array();
            $criteres = $this->db->select('*')
                ->from('critere_evaluation_chaud')
                ->get()
                ->result_array();
            foreach ($criteres as $c) {
                if (isset($_POST['note_critere_' . $c['id']])) {
                    $criteres_seances[] = [
                        'note' => $_POST['note_critere_' . $c['id']],
                        'seance_id' => $seanceId,
                        'etudiant_id' => $etudiantId,
                        'critere_id' => $c['id']
                    ];
                }
            }
            $inserted =  $this->db->insert_batch('critere_evaluation_chaud_seances', $criteres_seances);
            if ($inserted) {
                $updated =  $this->db->where('seance_id', $seanceId)->where('etudiant_id', $etudiantId)->update('evaluation_chaud_seances', $inserted_data);
                $seance = $this->getSeanceById($seanceId);
                if ($updated) {
                    return  $this->db->where('formation_id', $seance['formation_id'])->where('student_id', $etudiantId)->update('formations_students', [
                        'fiche_chaude_ready' => true
                    ]);
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function prepareChaudeEvaluationForm($seanceId, $etudiantId)
    {
        $criteres_seances = $this->findOrCreateParametersForEvaluationChaude($seanceId, $etudiantId);
        $evaluation = $this->findOrCreateEvaluationChaude($seanceId, $etudiantId);
        return [
            'criteres' => $criteres_seances,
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
    public function prepareEvaluationForReferent($seance_id, $referent_id)
    {
        $evaluation = $this->findOrCreateEvaluationForReferent($seance_id, $referent_id);
        return [
            'evaluation' => $evaluation
        ];
    }
    public function updateReferentEvaluation($seanceId, $refrentId, $insertedData)
    {
        $update =  $this->db->where('referent_id', $refrentId)->where('seance_id', $seanceId)->update('evaluation_referents', $insertedData);
        if ($update) {
            $this->db->where('id', $seanceId)->update('seances', [
                'evaluation_referent_ready' => true
            ]);
            return $this->db->error();
        } else {
            return true;
        }
    }
    public function getAllSeanceByFormation($formationId)
    {
        return  $this->db
            ->select("*,DATE_FORMAT(date_debut, '%W, %d %M, %Y') AS formatted_date_debut,date(date_debut) date_debut_day")
            ->from('seances')
            ->where('formation_id', $formationId)
            ->get()
            ->result_array();
    }
    public function getDetailsSeances($formationId)
    {

        return [
            'seances' => $this->getAllSeanceByFormation($formationId),
        ];
    }
    public function preparePageEvaluation()
    {
        return [
            'formations' => $this->db->select('*')->from('formations')->get()->result_array()
        ];
    }
    public function getDataForOrganismEvaluation($seanceId)
    {
        $info = array();
        $seance = $this->db->select('*')->from('seances')->where('id', $seanceId)->get()->row_array();
        $formation = $this->db->select('*')->from('formations')->where('id', $seance['formation_id'])->get()->row_array();
        if ($formation) {
            $info['referent'] = $this->db->select('e.*,group_concat(d.nom separator ",") as domaines')->from('enseignant e')
                ->join('tuteur_domaine td', 'e.id=td.id_tuteur', 'left')
                ->join('domaine d', 'td.id_domaine=d.id', 'left')
                ->where('e.id', $formation['referent_id'])
                ->get()
                ->row_array();
            $info['notes'] = $this->findOrCreateParametersForEvaluationOrGanisme($seanceId);
            $total = 0;
            foreach ($info['notes'] as $note) {
                $total += ($note['note'] / 100) * $note['coeff'];
            }
            $info['total'] = $total;
            $info['evaluation'] = $this->findOrCreateEvaluationOrganisme($seanceId);
            return $info;
        } else {
            return null;
        }
    }
    public function getDataForFicheSuivie($seanceId)
    {
        $info = array();
        $seance = $this->db->select('*')->from('seances')->where('id', $seanceId)->get()->row_array();
        $formation = $this->db->select('*')->from('formations')->where('id', $seance['formation_id'])->get()->row_array();
        if ($formation) {
            $info['referent'] = $this->db->select('e.*,group_concat(d.nom separator ",") as domaines')->from('enseignant e')
                ->join('tuteur_domaine td', 'e.id=td.id_tuteur', 'left')
                ->join('domaine d', 'td.id_domaine=d.id', 'left')
                ->where('e.id', $formation['referent_id'])
                ->get()
                ->row_array();
            $info['seance'] = $seance;
            $info['entrees'] = $this->findOrCreateParametersForEntreesSortie($seanceId);
            $info['realiasation'] = $this->findOrCreateParametersForRealisation($seanceId);
            $info['evaluation'] = $this->findOrCreateEvaluationFicheSuivie($seanceId);
            return $info;
        } else {
            return null;
        }
    }

    public  function getStudentById($studentId)
    {
        return $this->db->select('*')->from('etudiants')->where('id', $studentId)->get()->row_array();
    }
    public function getNumberParticipantsByFormation($formationId)
    {
        $row = $this->db->select('count(*) as nd_student')->from('formations_students')->where('formation_id', $formationId)->get()->row_array();

        return $row['nd_student'];
    }
    public function getDataForEvaluationChaude($seanceId, $etudiantId)
    {
        $info = array();
        $seance = $this->db->select('*')->from('seances')->where('id', $seanceId)->get()->row_array();
        $formation = $this->db->select('*')->from('formations')->where('id', $seance['formation_id'])->get()->row_array();
        if ($formation) {

            $info['formation'] = $formation;
            $info['notes'] = $this->findOrCreateParametersForEvaluationChaude($seanceId, $etudiantId);
            $info['evaluation'] = $this->findOrCreateEvaluationChaude($seanceId, $etudiantId);
            $info['etudiant'] = $this->getStudentById($etudiantId);
            $info['nd_student'] = $this->getNumberParticipantsByFormation($seance['formation_id']);

            return $info;
        } else {
            return null;
        }
    }
    public function getDetailsEvaluationChaude($seanceId)
    {
        $seance = $this->db->select('*')->from('seances')->where('id', $seanceId)->get()->row_array();
        //case when u.photo is null then concat("default.","jpg") else u.photo end as profile_picture
        return [
            'seance' => $seance,
            'etudiants' => $this->db->select('e.*,case when u.photo is null then concat("default.","jpg") else u.photo end as profile_picture')
                ->from('formations_students fs')
                ->join('etudiants e', 'fs.student_id=e.id')
                ->join('users u', 'e.id=u.etudiant_id')
                ->where('fs.formation_id', $seance['formation_id'])
                ->where('fs.fiche_chaude_ready', true)
                ->get()
                ->result_array()
        ];
    }
    public function getDataReferentEvaluation($seanceId)
    {

        $info = array();
        $seance = $this->db->select("*,concat(hour(date_debut),':',minute(date_debut)) as time_seance")->from('seances')->where('id', $seanceId)->get()->row_array();
        $formation = $this->db->select('*')->from('formations')->where('id', $seance['formation_id'])->get()->row_array();
        if ($formation) {
            $info['referent'] = $this->db->select('*')->from('enseignant')
                ->where('id', $formation['referent_id'])
                ->get()
                ->row_array();
            $info['evaluation'] = $this->db->select('*')->from('evaluation_referents')->get()->row_array();
            $info['seance'] = $seance;
            $info['formation']   = $formation;
            return $info;
        } else {
            return null;
        }
    }
}
