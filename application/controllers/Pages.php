<?php



defined('BASEPATH') or exit('No direct script access allowed');

error_reporting(0);

class Pages extends CI_Controller
{
    private $data = array();

    private $routes = [
        'Administrateur' => [
            'header' => 'admin/header_admin',
            'footer' => 'admin/footer_admin',
            'routes' => array(
                'dashboard',
                'liste_comp_club_association',
                'appel_a_candidature',
                'liste_appel_candidature',
                'list_referents',
                'gestion_etablissement',
                'misejour_compte_admin',
                'liste_capsules_videos',
                'demandes_creation_projets',
                'details_projects_etudiant',
                'list_actualite',
                'ajout_actualite',
                'liste_newsletters',
                'ajout_newsletter',
                'liste_subscribers',
                'liste_projets_acceptes',
                'liste_projets_en_cours_d_etudes',
                'ajout_evenement',
                'liste_evenements',
                'ajout_competition',
                'liste_competitions',
                'liste_inscrits_accepte_refuse',
                'rendez_vous_calendar',
                'liste_projets_1er_validation',
                'liste_projets_initiateurs',
                'liste_projets_innovateurs',
                'liste_projets_promoteurs',
                'liste_projets_refuses',
                'liste_etudiant',
                'commite_selection',
                'liste_rendez_vous_comite',
                'randez-vous',
                'echanges_history',
                'project_non_affecte_initiateur',
                'project_non_affecte_innovateur',
                'project_non_affecte_promoteur',
                'project_affecte_initiateur',
                'project_affecte_innovateur',
                'project_affecte_promoteur',
                'mise_a_jour_profile_admin',
                'profile_referent',
                'demande_formation_en_cours',
                'all_formations',
                'list_structure_appui',
                'detail_formation',
                'update_formation',
                'profile_etudiant',
                'details_randez_vous',
                'gestion_stage_emploi',
                'demande_coaching_en_cours',
                'all_coaching',
                'list_club',
                'list_act_even',
                'rapport_activite',
                'ajout_activite',
                'detail_coaching',
                'list_comp_etab',
                'ajout_AdminEtab',
                'ajout_AdminClub',
                'detail_coaching',
                'update_coaching',
                'gestion_partenaire',
                'gestion_nos_projets',
                'demande_creation_comptes_stucture_appuie',
                'list_structures_appuies',
                'history_echanges',
                'evaluation_admin',
                'all_certification',
                'ajout_certification',
                'history_echanges_coaching',
                'evaluation_admin_coaching',
                'enquete_satisfaction_admin',
                'liste_profiling',
                'ajout_profiling',
                'liste_inscrits_accepte_refuse_profiling',
                'gestion_journee_carriere',
                'gestion_salon_emploi',
                'ajout_journee_carriere',
                'ajout_salon_emploi',
                'list_reclamations',
                'details_enquete',
                'candidature'
            ),
            'pagelocations' => [
                'dashboard' => 'admin/dashboard',
                'candidature' => 'admin/candidature',
                'appel_a_candidature' => 'admin/appel_a_candidature',
                'liste_appel_candidature' => 'admin/liste_appel_candidature',
                'list_referents' => 'admin/list_referents',
                'gestion_etablissement' => 'admin/gestion_etablissement',
                'misejour_compte_admin' => 'admin/misejour_compte_admin',
                'liste_capsules_videos' => 'admin/liste_capsules_videos',
                'demandes_creation_projets' => 'admin/demandes_creation_projets',
                'details_projects_etudiant' => 'admin/details_projects_etudiant',
                'list_actualite' => 'admin/list_actualite',
                'ajout_actualite' => 'admin/ajout_actualite',
                'liste_newsletters' => 'admin/liste_newsletters',
                'ajout_newsletter' => 'admin/ajout_newsletter',
                'liste_subscribers' => 'admin/liste_subscribers',
                'liste_projets_acceptes' => 'admin/liste_projets_acceptes',
                'liste_projets_en_cours_d_etudes' => 'admin/liste_projets_en_cours_d_etudes',
                'ajout_evenement' => 'admin/ajout_evenement',
                'liste_evenements' => 'admin/liste_evenements',
                'ajout_competition' => 'admin/ajout_competition',
                'liste_competitions' => 'admin/liste_competitions',
                'liste_inscrits_accepte_refuse' => 'admin/liste_inscrits_accepte_refuse',
                'rendez_vous_calendar' => 'admin/rendez_vous_calendar',
                'liste_projets_1er_validation' => 'admin/liste_projets_1er_validation',
                'liste_projets_initiateurs' => 'admin/liste_projets_initiateurs',
                'liste_projets_innovateurs' => 'admin/liste_projets_innovateurs',
                'liste_projets_promoteurs' => 'admin/liste_projets_promoteurs',
                'liste_projets_refuses' => 'admin/liste_projets_refuses',
                'liste_etudiant' => 'admin/liste_etudiant',
                'commite_selection' => 'admin/commite_selection',
                'liste_rendez_vous_comite' => 'admin/liste_rendez_vous_comite',
                'randez-vous' => 'admin/randez-vous',
                'echanges_history' => 'admin/echanges_history',
                'project_non_affecte_initiateur' => 'admin/project_non_affecte_initiateur',
                'project_non_affecte_innovateur' => 'admin/project_non_affecte_innovateur',
                'project_non_affecte_promoteur' => 'admin/project_non_affecte_promoteur',
                'project_affecte_initiateur' => 'admin/project_affecte_initiateur',
                'project_affecte_innovateur' => 'admin/project_affecte_innovateur',
                'project_affecte_promoteur' => 'admin/project_affecte_promoteur',
                'mise_a_jour_profile_admin' => 'admin/mise_a_jour_profile_admin',
                'profile_referent' => 'admin/profile_referent',
                'demande_formation_en_cours' => 'admin/demande_formation_en_cours',
                'all_formations' => 'admin/all_formations',
                'list_structure_appui' => 'admin/list_structure_appui',
                'detail_formation' => 'admin/detail_formation',
                'update_formation' => 'admin/gestion_formation/update_formation',
                'profile_etudiant' => 'admin/profile_etudiant',
                'group_progress' => 'enseignant/group_progress',
                'group_parcours' => 'enseignant/group_parcours',
                'details_randez_vous' => 'utils/details_randez_vous',
                'gestion_stage_emploi' => 'admin/gestion_stage_emploi',
                'demande_coaching_en_cours' => 'admin/demande_coaching_en_cours',
                'all_coaching' => 'admin/all_coaching',
                'detail_coaching' => 'admin/detail_coaching',
                'list_comp_etab' => 'admin/list_comp_etab',
                'ajout_AdminEtab' => 'admin/ajout_AdminEtab',
                'liste_comp_club_association' => 'admin/liste_comp_club_association',
                'ajout_AdminClub' => 'admin/ajout_AdminClub',
                'list_club' => 'admin/list_club',
                'list_act_even' => 'admin/list_act_even',
                'rapport_activite' => 'admin/rapport_activite',
                'ajout_activite' => 'admin/ajout_activite',
                'update_coaching' => 'admin/update_coaching',
                'gestion_partenaire' => 'admin/gestion_partenaire',
                'gestion_nos_projets' => 'admin/gestion_nos_projets',
                'demande_creation_comptes_stucture_appuie' => 'admin/demande_creation_comptes_stucture_appuie',
                'list_structures_appuies' => 'admin/list_structures_appuies',
                'history_echanges' => 'admin/history_echanges',
                'evaluation_admin' => 'admin/evaluation_admin',
                'all_certification' => 'admin/all_certification',
                'ajout_certification' => 'admin/ajout_certification',
                'history_echanges_coaching' => 'admin/history_echanges_coaching',
                'evaluation_admin_coaching' => 'admin/evaluation_admin_coaching',
                'enquete_satisfaction_admin' => 'admin/enquete_satisfaction_admin',
                'liste_profiling' => 'admin/liste_profiling',
                'ajout_profiling' => 'admin/ajout_profiling',
                'liste_inscrits_accepte_refuse_profiling' => 'admin/liste_inscrits_accepte_refuse_profiling',
                'gestion_journee_carriere' => 'admin/gestion_journee_carriere',
                'gestion_salon_emploi' => 'admin/gestion_salon_emploi',
                'ajout_salon_emploi' => 'admin/ajout_salon_emploi',
                'ajout_journee_carriere' => 'admin/ajout_journee_carriere',
                'list_reclamations' => 'admin/list_reclamations',
                'details_enquete' => 'admin/details_enquete'

            ]
        ],
        'Etudiant' => [
            'header' => 'student/header_student',
            'footer' => 'student/footer_student',
            'routes' => array(
                'dashboard',
                'fiche_information',
                'fiche_information_etudiant',
                'appels_a_condidatures_etudiant',
                'ajout_project',
                'details_projects_etudiant',
                'projects_etudiants',
                'update_project',
                'nouveau_messages_coach',
                'echange_etudiant',
                'randez-vous',
                'echange_etudiant_innovateur',
                'echange_etudiant_promoteur',
                'misejour_compte_etudiant',
                'demande_formation__etudiant',
                'all_formations_student',
                'randez_vous_etudiant',
                'parcours_groupe_etudiant',
                'details_randez_vous',
                'details_exercices',
                'demande_coaching__etudiant',
                'all_coaching_student',
                'details_project_etudiant',
                'all_projects_etudiants',
                'all_certificats_student',
                'parcours_groupe_etudiant_coaching',
                'echange_etudiant_coaching'
            ),

            'pagelocations' => [
                'details_projects_etudiant' => 'student/details_projects_etudiant',
                'dashboard' => 'student/dashboard',
                'fiche_information' => 'student/fiche_information',
                'fiche_information_etudiant' => 'student/fiche_information_etudiant',
                'appels_a_condidatures_etudiant' => 'student/appels_a_condidatures_etudiant',
                'ajout_project' => 'student/ajout_project',
                'projects_etudiants' => "student/projects_etudiants",
                'update_project' => "student/update_project",
                'nouveau_messages_coach' => 'student/nouveau_messages_coach',
                'echange_etudiant' => 'student/echange_etudiant',
                'randez-vous' => 'student/randez-vous',
                'echange_etudiant_innovateur' => 'student/innovateur/echange_etudiant_innovateur',
                'echange_etudiant_promoteur' => 'student/promoteur/echange_etudiant_promoteur',
                'misejour_compte_etudiant' => 'student/misejour_compte_etudiant',
                'demande_formation__etudiant' => 'student/demande_formation__etudiant',
                'all_formations_student' => 'student/all_formations_student',
                'randez_vous_etudiant' => 'student/randez_vous_etudiant',
                'parcours_groupe_etudiant' => 'student/parcours_groupe_etudiant',
                'details_exercices' => 'student/details_exercices',
                'details_randez_vous' => 'utils/details_randez_vous',
                'demande_coaching__etudiant' => 'student/demande_coaching__etudiant',
                'all_coaching_student' => 'student/all_coaching_student',
                'details_project_etudiant' => 'student/details_project_etudiant',
                'all_projects_etudiants' => 'student/all_projects_etudiants',
                'all_certificats_student' => 'student/all_certificats_student',
                'parcours_groupe_etudiant_coaching' => 'student/parcours_groupe_etudiant_coaching',
                'echange_etudiant_coaching' => 'student/echange_etudiant_coaching'

            ],


        ],
        'Enseignant' => [
            'header' => 'enseignant/header_enseignant',
            'footer' => 'enseignant/footer_enseignant',
            'routes' => array(
                'dashboard',
                'details_projects_etudiant',
                'projets_attribue',
                'demandes_creation_projets_enseignant',
                'echange_enseignant',
                'grille_evaluation',
                'statut_ee_initiateur',
                'statut_ee_innovateur',
                'statut_ee_promoteur',
                'seance_initiateur',
                'misejour_compte_referent',
                'randez-vous',
                'echange_enseignant_innovateur',
                'liste_projets_1er_validation',
                'echange_enseignant_promoteur',
                'project_non_affecte_initiateur',
                'project_non_affecte_innovateur',
                'project_non_affecte_promoteur',
                'project_affecte_initiateur',
                'project_affecte_innovateur',
                'project_affecte_promoteur',
                'demande_formation_referents',
                'all_formations_referent',
                'randez_vous_referent',
                'detail_formation_referent',
                'details_randez_vous',
                'detail_coaching_referent',
                'demande_coaching_referents',
                'all_coaching_referent',
                'update_coaching',
                'echanges_referent',
                'echanges_referent_coaching',
                'update_formation'
            ),
            'pagelocations' => [
                'details_projects_etudiant' => 'enseignant/details_projects_etudiant',
                'dashboard' => 'enseignant/dashboard',
                'demandes_creation_projets_enseignant' => 'enseignant/demandes_creation_projets_enseignant',
                'echange_enseignant' => 'enseignant/echange_enseignant',
                'grille_evaluation' => 'enseignant/grille_evaluation',
                'statut_ee_initiateur' => 'enseignant/statut_ee_initiateur',
                'statut_ee_innovateur' => 'enseignant/statut_ee_innovateur',
                'statut_ee_promoteur' => 'enseignant/statut_ee_promoteur',
                'projets_attribue' => 'enseignant/projets_attribue',
                'seance_initiateur' => 'enseignant/seance_initiateur',
                'misejour_compte_referent' => 'enseignant/misejour_compte_referent',
                'randez-vous' => 'enseignant/randez-vous',
                'echange_enseignant_innovateur' => 'enseignant/innovateur/echange_enseignant_innovateur',
                'liste_projets_1er_validation' => 'enseignant/liste_projets_1er_validation',
                'project_non_affecte_initiateur' => 'enseignant/project_non_affecte_initiateur',
                'project_non_affecte_innovateur' => 'enseignant/project_non_affecte_innovateur',
                'project_non_affecte_promoteur' => 'enseignant/project_non_affecte_promoteur',
                'project_affecte_initiateur' => 'enseignant/project_affecte_initiateur',
                'project_affecte_innovateur' => 'enseignant/project_affecte_innovateur',
                'project_affecte_promoteur' => 'enseignant/project_affecte_promoteur',
                'echange_enseignant_promoteur' => 'enseignant/promoteur/echange_enseignant_promoteur',
                'demande_formation_referents' => 'enseignant/demande_formation_referents',
                'all_formations_referent' => 'enseignant/all_formations_referent',
                'randez_vous_referent' => 'enseignant/randez_vous_referent',
                'detail_formation_referent' => 'enseignant/detail_formation_referent',
                'group_parcours' => 'enseignant/group_parcours',
                'details_randez_vous' => 'utils/details_randez_vous',
                'update_formation' => 'enseignant/update_formation',
                'detail_coaching_referent' => 'enseignant/detail_coaching_referent',
                'demande_coaching_referents' => 'enseignant/demande_coaching_referents',
                'all_coaching_referent' => 'enseignant/all_coaching_referent',
                'update_coaching' => 'enseignant/update_coaching',
                'echanges_referent' => 'enseignant/echanges_referent',
                'echanges_referent_coaching' => 'enseignant/echanges_referent_coaching'

            ],




        ],
        'Enseignant_Professionnel' => [
            'header' => 'enseignant_professionnel/header_enseignant_professionnel',
            'footer' => 'enseignant_professionnel/footer_enseignant_professionnel',
            'routes' => array(
                'dashboard',
                'details_projects_etudiant',
                'projets_attribue',
                'liste_projets_1er_validation',
                'echange_enseignant',
                'grille_evaluation',
                'statut_ee_initiateur',
                'statut_ee_innovateur',
                'statut_ee_promoteur',
                'seance_initiateur',
                'misejour_compte_referent',
                'randez-vous'
            ),
            'pagelocations' => [
                'details_projects_etudiant' => 'enseignant_professionnel/details_projects_etudiant',
                'dashboard' => 'enseignant_professionnel/dashboard',
                'liste_projets_1er_validation' => 'enseignant_professionnel/liste_projets_1er_validation',
                'echange_enseignant' => 'enseignant_professionnel/echange_enseignant',
                'grille_evaluation' => 'enseignant_professionnel/grille_evaluation',
                'statut_ee_initiateur' => 'enseignant_professionnel/statut_ee_initiateur',
                'statut_ee_innovateur' => 'enseignant_professionnel/statut_ee_innovateur',
                'statut_ee_promoteur' => 'enseignant_professionnel/statut_ee_promoteur',
                'projets_attribue' => 'enseignant_professionnel/projets_attribue',
                'seance_initiateur' => 'enseignant_professionnel/seance_initiateur',
                'misejour_compte_referent' => 'enseignant_professionnel/misejour_compte_referent',
                'randez-vous' => 'enseignant_professionnel/randez-vous',
            ],




        ],
        'guest' => [
            'header' => 'guest/header_guest',
            'footer' => 'guest/footer_guest',
            'routes' => array(
                'acceuil',
                'capsules_videos',
                'appel_a_candidature_active',
                'actualite',
                'contactez_nous',
                'evenement',
                'sinscrire_evenement',
                'competition',
                'sinscrire_competition',
                'qui_sommes_nous',
                'nos_objectifs',
                'reseau_4c',
                'stage_emploi',
                'institutionnel',
                'local',
                'actualite_evenement',
                'actualite_club',
                'evenement_club',
                'formations_guest',
                'coaching_guest',
                'nos_conseillers',
                'nos_partenaires',
                'nos_projets',
                'mobilite_stage_emploi',
                'certifications_disponibles',
                'liste_candidat_resultat',
                'actualites',
                'evenements',
                'enquete_satisfaction',
                'profiling',
                'sinscrire_profiling',
                'appel_a_candidature_resultat',
                'competition_resultat',
                'journee_carriere',
                'salon_emploi',
                'reclamation_en_ligne',
                'sinscrire_certificat',
                'actualite_partenaire',
                'offresSalon',
                'offresJourneeCar',
                'tcgv',
                'formation_details',
                'mot_de_president'
            ),
            'pagelocations' => [
                'acceuil' => 'guest/acceuil',
                'offresSalon' => 'guest/offresSalon',
                'offresJourneeCar' => 'guest/offresJourneeCar',

                'capsules_videos' => 'guest/capsules_videos',
                'appel_a_candidature_active' => 'guest/appel_a_candidature_active',
                'actualite' => 'guest/actualite',
                'contactez_nous' => 'guest/contactez_nous',
                'evenement' => 'guest/evenement',
                'sinscrire_evenement' => 'guest/sinscrire_evenement',
                'competition' => 'guest/competition',
                'sinscrire_competition' => 'guest/sinscrire_competition',
                'qui_sommes_nous' => 'guest/qui_sommes_nous',
                'nos_objectifs' => 'guest/nos_objectifs',
                'reseau_4c' => 'guest/reseau_4c',
                'stage_emploi' => 'guest/stage_emploi',
                'institutionnel' => 'guest/institutionnel',
                'local' => 'guest/local',
                'actualite_evenement' => 'guest/actualite_evenement',
                'actualite_club' => 'guest/actualite_club',
                'evenement_club' => 'guest/evenement_club',
                'formations_guest' => 'guest/formations_guest',
                'coaching_guest' => 'guest/coaching_guest',
                'nos_conseillers' => 'guest/nos_conseillers',
                'nos_partenaires' => 'guest/nos_partenaires',
                'nos_projets' => 'guest/nos_projets',
                'mobilite_stage_emploi' => 'guest/mobilite_stage_emploi',
                'certifications_disponibles' => 'guest/certifications_disponibles',
                'liste_candidat_resultat' => 'guest/liste_candidat_resultat',
                'evenements' => 'guest/evenements',
                'actualites' => 'guest/actualites',
                'enquete_satisfaction' => 'guest/enquete_satisfaction',
                'profiling' => 'guest/profiling',
                'sinscrire_profiling' => 'guest/sinscrire_profiling',
                'appel_a_candidature_resultat' => 'guest/appel_a_candidature_resultat',
                'competition_resultat' => 'guest/competition_resultat',
                'journee_carriere' => 'guest/journee_carriere',
                'salon_emploi' => 'guest/salon_emploi',
                'reclamation_en_ligne' => 'guest/reclamation_en_ligne',
                'sinscrire_certificat' => 'guest/sinscrire_certificat',
                'actualite_partenaire' => 'guest/actualite_partenaire',
                'tcgv' => 'guest/tcgv',
                'formation_details' => 'guest/formation_details',
                'mot_de_president' =>'guest/mot_de_president'
            ],
        ],
        'Administrateur_etab' => [
            'header' => 'etablissement/header_admin',
            'footer' => 'etablissement/footer_admin',
            'routes' => array(
                'dashboard',
                'appel_a_candidature',
                'liste_appel_candidature',
                'misejour_compte_admin',
                'liste_capsules_videos',
                'update_coaching',
                'demandes_creation_projets',
                'details_projects_etudiant',
                'list_actualite',
                'ajout_actualite',
                'liste_newsletters',
                'ajout_newsletter',
                'liste_subscribers',
                'liste_projets_acceptes',
                'liste_projets_en_cours_d_etudes',
                'ajout_evenement',
                'liste_evenements',
                'ajout_competition',
                'liste_competitions',
                'liste_inscrits_accepte_refuse',
                'rendez_vous_calendar',
                'liste_projets_1er_validation',
                'liste_projets_initiateurs',
                'liste_projets_innovateurs',
                'liste_projets_promoteurs',
                'liste_projets_refuses',
                'commite_selection',
                'liste_rendez_vous_comite',
                'randez-vous',
                'echanges_history',
                'project_non_affecte_initiateur',
                'project_non_affecte_innovateur',
                'project_non_affecte_promoteur',
                'project_affecte_initiateur',
                'project_affecte_innovateur',
                'project_affecte_promoteur',
                'mise_a_jour_profile_admin',
                'profile_referent',
                'demande_formation_en_cours',
                'all_formations',
                'detail_formation',
                'update_formation_etab',
                'profile_etudiant',
                'details_randez_vous',
                'gestion_stage_emploi',
                'demande_coaching_en_cours',
                'all_coaching',
                'detail_coaching',
                'ajout_certification',
                'all_certification',
                'all_certification',
                'liste_profiling_dept',
                'liste_inscrits_accepte_refuse_profiling_dept',
                'ajout_profiling_dept',
                'gestion_salon_emploi_dept',
                'gestion_journee_carriere_dept',
                'ajout_journee_carriere_dept',
                'ajout_salon_emploi_dept',
                'history_echanges',
                'history_echanges_coaching'
            ),
            'pagelocations' => [
                'dashboard' => 'etablissement/dashboard',
                'update_coaching' => 'etablissement/update_coaching',
                'appel_a_candidature' => 'etablissement/appel_a_candidature',
                'liste_appel_candidature' => 'etablissement/liste_appel_candidature',
                'misejour_compte_admin' => 'etablissement/misejour_compte_admin',
                'liste_capsules_videos' => 'etablissement/liste_capsules_videos',
                'demandes_creation_projets' => 'etablissement/demandes_creation_projets',
                'details_projects_etudiant' => 'etablissement/details_projects_etudiant',
                'list_actualite' => 'etablissement/list_actualite',
                'ajout_actualite' => 'etablissement/ajout_actualite',
                'liste_newsletters' => 'etablissement/liste_newsletters',
                'ajout_newsletter' => 'etablissement/ajout_newsletter',
                'liste_subscribers' => 'etablissement/liste_subscribers',
                'liste_projets_acceptes' => 'etablissement/liste_projets_acceptes',
                'liste_projets_en_cours_d_etudes' => 'etablissement/liste_projets_en_cours_d_etudes',
                'ajout_evenement' => 'etablissement/ajout_evenement',
                'liste_evenements' => 'etablissement/liste_evenements',
                'ajout_competition' => 'etablissement/ajout_competition',
                'liste_competitions' => 'etablissement/liste_competitions',
                'liste_inscrits_accepte_refuse' => 'etablissement/liste_inscrits_accepte_refuse',
                'rendez_vous_calendar' => 'etablissement/rendez_vous_calendar',
                'liste_projets_1er_validation' => 'etablissement/liste_projets_1er_validation',
                'liste_projets_initiateurs' => 'etablissement/liste_projets_initiateurs',
                'liste_projets_innovateurs' => 'etablissement/liste_projets_innovateurs',
                'liste_projets_promoteurs' => 'etablissement/liste_projets_promoteurs',
                'liste_projets_refuses' => 'etablissement/liste_projets_refuses',
                'commite_selection' => 'etablissement/commite_selection',
                'liste_rendez_vous_comite' => 'etablissement/liste_rendez_vous_comite',
                'randez-vous' => 'etablissement/randez-vous',
                'echanges_history' => 'etablissement/echanges_history',
                'project_non_affecte_initiateur' => 'etablissement/project_non_affecte_initiateur',
                'project_non_affecte_innovateur' => 'etablissement/project_non_affecte_innovateur',
                'project_non_affecte_promoteur' => 'etablissement/project_non_affecte_promoteur',
                'project_affecte_initiateur' => 'etablissement/project_affecte_initiateur',
                'project_affecte_innovateur' => 'etablissement/project_affecte_innovateur',
                'project_affecte_promoteur' => 'etablissement/project_affecte_promoteur',
                'mise_a_jour_profile_admin' => 'etablissement/mise_a_jour_profile_admin',
                'profile_referent' => 'etablissement/profile_referent',
                'demande_formation_en_cours' => 'etablissement/demande_formation_en_cours',
                'all_formations' => 'etablissement/all_formations',

                'detail_formation' => 'etablissement/detail_formation',
                'update_formation_etab' => 'etablissement/gestion_formation/update_formation',
                'profile_etudiant' => 'etablissement/profile_etudiant',
                'group_progress' => 'enseignant/group_progress',
                'group_parcours' => 'enseignant/group_parcours',
                'details_randez_vous' => 'utils/details_randez_vous',
                'gestion_stage_emploi' => 'etablissement/gestion_stage_emploi',
                'demande_coaching_en_cours' => 'etablissement/demande_coaching_en_cours',
                'all_coaching' => 'etablissement/all_coaching',
                'detail_coaching' => 'etablissement/detail_coaching',
                'ajout_certification' => 'etablissement/ajout_certification',
                'all_certification' => 'etablissement/all_certification',
                'liste_profiling_dept' => 'etablissement/liste_profiling_dept',
                'liste_inscrits_accepte_refuse_profiling_dept' => 'etablissement/liste_inscrits_accepte_refuse_profiling_dept',
                'ajout_profiling_dept' => 'etablissement/ajout_profiling_dept',
                'gestion_journee_carriere_dept' => 'etablissement/gestion_journee_carriere_dept',
                'gestion_salon_emploi_dept' => 'etablissement/gestion_salon_emploi_dept',
                'ajout_salon_emploi_dept' => 'etablissement/ajout_salon_emploi_dept',
                'ajout_journee_carriere_dept' => 'etablissement/ajout_journee_carriere_dept',
                'history_echanges' => 'admin/history_echanges',
                'history_echanges_coaching' => 'admin/history_echanges_coaching',


            ]
        ],
        'Administrateur_club' => [
            'header' => 'club/header_admin',
            'footer' => 'club/footer_admin',
            'routes' => array(
                'dashboard',
                'list_club',
                'list_act_even',
                'rapport_activite',
                'ajout_activite',
                'ajout_actualite_club',
                'mise_a_jour_profile_admin'
            ),

            'pagelocations' => [
                'dashboard' => 'club/dashboard',
                'list_club' => 'club/list_club',
                'list_act_even' => 'club/list_act_even',
                'rapport_activite' => 'club/rapport_activite',
                'ajout_activite' => 'club/ajout_activite',
                'ajout_actualite_club' => 'club/ajout_actualite',
                'mise_a_jour_profile_admin' => 'club/mise_a_jour_profile_admin',
            ],


        ],
        'structure_appuie' => [
            'header' => 'structure_appuie/header_structure_appuie',
            'footer' => 'structure_appuie/footer_structure_appuie',
            'routes' => array(
                'dashboard',
                'list_projets_choisits',
                'list_projets_structure_appuie',
                'details_project_structure_appuie',
                'gestion_stage_emploi',
                'misejour_compte_structure_appuie',
                'list_actualite',
                'ajout_actualite'
            ),
            'pagelocations' => [
                'dashboard' => 'structure_appuie/dashboard',
                'list_projets_choisits' => 'structure_appuie/list_projets_choisits',
                'list_projets_structure_appuie' => 'structure_appuie/list_projets_structure_appuie',
                'details_project_structure_appuie' => 'structure_appuie/details_project_structure_appuie',
                'gestion_stage_emploi' => 'structure_appuie/gestion_stage_emploi',
                'misejour_compte_structure_appuie' => 'structure_appuie/misejour_compte_structure_appuie',
                'list_actualite' => 'structure_appuie/list_actualite',
                'ajout_actualite' => 'structure_appuie/ajout_actualite'

            ],
        ]

    ];
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('model_activity');
        $this->load->model('model_pages');
        $this->load->model('model_auth');
        $this->load->model('model_etablissement');
        $this->load->model('model_appel_candidature');
        $this->load->model('model_projet');
        $this->load->model('model_evaluation');
        $this->load->model('model_evaluationCoaching');
        $this->load->model('model_message');
        $this->load->model('model_news');
        $this->load->model('model_grille_evaluation');
        $this->load->model('Model_capsule');
        $this->load->model('model_randezvous');
        $this->load->model('model_tuteur');
        $this->load->model('model_seance');
        $this->load->model('model_formation');
        $this->load->model('model_coaching');
        $this->load->model('model_admin');
        $this->load->model('model_emploi_stage');
        $this->load->model('model_user');
        $this->load->model('model_domaine');
        $this->load->model('model_clubs');
        $this->load->model('model_news_clubs');
        $this->load->model('model_rapport_activite');
        $this->load->model('model_partenaire');
        $this->load->model('model_certificats');
        $this->load->model('model_enquete_satisfaction');

        $this->load->database();
    }
    public function view($page = 'acceuil')
    {
        $lastPage = $page;
        if ($_SERVER['QUERY_STRING'] && $_SERVER['QUERY_STRING'] != '') {
            $lastPage = $page . '?' . $_SERVER['QUERY_STRING'];
        }
        $this->session->set_userdata('last_url', $lastPage);

        $this->data['title'] = $page;
        if ($page == 'logged' || $page == 'register' || $page == 'password_oublie') {
            $this->data['qrCode'] = $this->model_pages->getPageQrCode(base_url($page));
            if ($page == 'register') {
                $this->data['etabs'] = $this->model_etablissement->getEtablissementActive();
            }
            $this->load->view('auth/header_login', $this->data);
            $this->load->view('auth/' . $page, $this->data);
        } else {
            $userType = $this->session->userdata()['logged']['type'];

            if (!$this->session->userdata()['logged']) {
                $userType = 'guest';
            }

            if ($userType == 'Administrateur' || $userType == 'Etudiant' || $userType == 'Enseignant' || $userType == 'structure_appuie' || $userType == 'Administrateur_etab' || $userType == 'Administrateur_club') {
                if (
                    $page == 'acceuil' || $page == 'capsules_videos' || $page == 'appel_a_candidature_active' || $page == 'actualite' || $page == 'contactez_nous' || $page == 'evenement'
                    || $page == 'sinscrire_evenement' || $page == 'competition' || $page == 'sinscrire_competition' || $page == 'nos_objectifs' || $page == 'qui_sommes_nous' || $page == 'reseau_4c'
                    || $page == 'stage_emploi' || $page == 'institutionnel' || $page == 'local' || $page == 'actualite_evenement' || $page == 'actualite_club' || $page == 'evenement_club'
                    || $page == 'nos_conseillers' || $page == 'nos_partenaires' || $page == 'nos_projets' || $page == 'coaching_guest' || $page == 'formations_guest' || $page == 'mobilite_stage_emploi' || $page == 'certifications_disponibles' || $page == 'liste_candidat_resultat'
                    || $page == 'enquete_satisfaction' || $page == 'actualites' || $page == 'evenements' || $page == 'profiling' || $page == 'sinscrire_profiling' || $page == 'competition_resultat'
                    || $page == 'appel_a_candidature_resultat' || $page == 'salon_emploi' || $page == 'journee_carriere' || $page == 'reclamation_en_ligne' || $page == 'sinscrire_certificat' ||  $page == 'offresSalon' ||  $page == 'offresJourneeCar'
                    || $page == 'actualite_partenaire' || $page == 'tcgv' || $page == 'formation_details' || $page == 'mot_de_president'
                ) {
                    $this->data['qrCode'] = $this->model_pages->getPageQrCode(base_url($page));
                    $appel = $this->model_appel_candidature->getAppelcandidatureStat();
                    $this->data['nom'] = $appel['nom'];
                    $this->data['date_debut'] = $appel['date_debut'];
                    $this->data['date_fin'] = $appel['date_fin'];
                    $this->data['domaine'] = $appel['domaines'];
                    $this->data['description'] = $appel['description'];
                    $this->data['sujet'] = $appel['sujet'];

                    $this->data['appel'] = $this->model_appel_candidature->getAppelsDispo();

                    $this->data['actualite'] = $this->model_news->news_section();
                    $this->data['evenement'] = $this->model_news->news_section_evenement();
                    $this->data['evenements'] = $this->model_news->getEvent();
                    $this->data['competition'] = $this->model_news->news_section_competition();
                    $this->data['competitions'] = $this->model_news->getCompeti();
                    $this->data['capsules'] = $this->Model_capsule->capsules_section();
                    $this->load->view('guest/header_guest', $this->data);


                    if ($page == 'formation_details') {
                        if (isset($_GET['id_formation'])) {
                            $info = $this->model_formation->getDetailsFormation(intval($_GET['id_formation']));
                            if (!$info) {
                                show_404();
                                return;
                            }
                            $this->data['info'] = $info;
                        } else {

                            show_404();
                            return;
                        }
                    }
                    $this->load->view('guest' . '/' . $page, $this->data);
                    $this->load->view('guest/footer_guest', $this->data);
                } else {
                    $user_routes = $this->routes[$userType]['routes'];

                    $header = $this->routes[$userType]['header'];
                    $footer = $this->routes[$userType]['footer'];
                    $pagelocation = $this->routes[$userType]['pagelocations'][$page];




                    if ($page == 'fiche_information') {
                        $this->data['etabs'] = $this->model_etablissement->getEtablissementActive();
                    }
                    if ($page == 'project_affecte_initiateur' || $page == 'project_affecte_innovateur' || $page == 'project_affecte_promoteur') {
                        $this->data['referent'] = $this->model_projet->getAllReferents();
                    }
                    if (
                        $page == 'appel_a_candidature' || $page == 'liste_appel_candidature' || $page == 'ajout_project' || $page == 'update_project' || $page == 'list_referents'
                        || $page == 'liste_etudiant' || $page == 'commite_selection' || $page == 'all_formations' || $page == 'all_formations_referent'
                    ) {

                        if ($page == 'ajout_project') {
                            $this->prepareAjoutProjet();
                        }
                        if ($page == 'update_project') {
                            if (isset($_GET['project_id'])) {
                                $info = $this->model_projet->getProjectForUpdate(intval($_GET['project_id']));
                                if (!$info) {
                                    show_404();
                                    return;
                                }
                                $this->data['info'] = $info;
                            } else {

                                show_404();
                                return;
                            }
                        }
                        $this->data['domaine'] = $this->model_appel_candidature->getAlldomaines();
                        $this->data['etablissements'] = $this->model_tuteur->getAllEtablissements();
                        $this->data['referent'] = $this->model_projet->getAllReferents();
                    }
                    if ($page == 'details_projects_etudiant') {
                        $project_id = null;
                        if (isset($_GET['project_id'])) {
                            $info = $this->model_projet->getDetailsProjects(intval($_GET['project_id']));
                            if (!$info) {
                                show_404();
                                return;
                            }
                            $this->data['info'] = $info;
                        } else {

                            show_404();
                            return;
                        }
                    }
                    if ($page == 'liste_rendez_vous_comite') {
                        $this->data['info'] = [
                            'etablissments' => $this->model_etablissement->getEtablissementActive()
                        ];
                    }

                    //messagerie pags
                    if ($page == 'nouveau_messages_coach') {
                        $this->data['coachs'] = $this->model_message->getUsersForMessages('Enseignant', 'coach');
                    }

                    if ($page == 'echange_enseignant') {
                        $info = $this->prepareExchagePage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echanges_history') {
                        $info = $this->preparePageExchangeHistory();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_etudiant' || $page == 'echanges_referent' || $page == 'history_echanges') {
                        $info = $this->prepareExchagePage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_etudiant_coaching' || $page == 'echanges_referent_coaching' || $page == 'history_echanges_coaching') {
                        $info = $this->prepareExchagePageCoaching();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_enseignant_innovateur') {
                        $info = $this->prepareExchagePage('innovateur');
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_etudiant_innovateur') {
                        $info = $this->prepareExchagePage('innovateur');
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_enseignant_promoteur') {
                        $info = $this->prepareExchagePage('promoteur');
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'echange_etudiant_promoteur') {
                        $info = $this->prepareExchagePage('promoteur');
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'grille_evaluation') {
                        $info = $this->prepareGrillePage();

                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'randez-vous') {
                        $info = $this->preparePageRandezVous();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'profile_etudiant') {
                        $info = $this->prepareEtudiantProfilePage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'evaluation_admin') {
                        $info = $this->prepareEvaluationPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'evaluation_admin_coaching') {
                        $info = $this->prepareEvaluationPageCoaching();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'profile_referent') {
                        $info = $this->prepareReferentProfilePage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'detail_formation' || $page == 'detail_formation_referent') {
                        $info = $this->prepareFormationPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'detail_coaching' || $page == 'detail_coaching_referent') {
                        $info = $this->prepareCoachingPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'group_progress') {
                        $info = $this->prepareProgressPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'group_parcours' || $page == 'parcours_groupe_etudiant') {
                        $info = $this->prepareFormationPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'parcours_groupe_etudiant_coaching') {
                        $info = $this->prepareCoachingPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'details_exercices') {
                        $info = $this->prepareDetailsActivityPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'details_randez_vous') {
                        $info = $this->prepareDetailsRandezVousPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'update_formation') {
                        $info = $this->prepareUpdateFormationPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'update_formation_etab') {
                        $info = $this->prepareUpdateFormationPageEtab();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'update_coaching') {
                        $info = $this->prepareUpdateCoachingPage();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'update_project') {
                        $info = $this->prepareUpdateProject();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'details_project_etudiant' || $page == 'details_project_structure_appuie') {
                        $info = $this->prepareDetailsProject();
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    }
                    if ($page == 'details_enquete') {
                        $this->data['info'] = $this->model_enquete_satisfaction->getDetailsEnquete($_GET['enquete_id']);
                    }
                    if (in_array($page, $user_routes)) {

                        $this->load->view($header, $this->data);
                        $this->load->view($pagelocation, $this->data);
                        $this->load->view($footer, $this->data);
                    } else {
                        show_404();
                    }
                }
            } else {
                $this->data['qrCode'] = $this->model_pages->getPageQrCode(base_url($page));
                $user_routes = $this->routes[$userType]['routes'];
                $header = $this->routes[$userType]['header'];
                $footer = $this->routes[$userType]['footer'];
                $pagelocation = $this->routes[$userType]['pagelocations'][$page];

                if ($page == 'acceuil') {
                    $appel = $this->model_appel_candidature->getAppelcandidatureStat();
                    $this->data['nom'] = $appel['nom'];
                    $this->data['date_debut'] = $appel['date_debut'];
                    $this->data['date_fin'] = $appel['date_fin'];
                    $this->data['domaine'] = $appel['domaines'];
                    $this->data['description'] = $appel['description'];
                    $this->data['sujet'] = $appel['sujet'];
                    $this->data['capsules'] = $this->Model_capsule->capsules_section();
                }
                if ($page == 'appel_a_candidature_active') {
                    $this->data['appel'] = $this->model_appel_candidature->getAppelsDispo();
                }
                if ($page == 'evenement') {
                    $this->data['evenement'] = $this->model_news->news_section_evenement();
                }
                if ($page == 'sinscrire_evenement') {
                    $this->data['evenements'] = $this->model_news->getEvent();
                }
                if ($page == 'competition') {


                    if (!isset($etab_id)) {
                        $this->data['competition'] = $this->model_news->news_section_competition();
                    } else {
                        $this->data['competition'] = $this->model_news->news_section_competitiondept();
                    }
                }
                if ($page == 'profiling') {


                    if (!isset($etab_id)) {
                        $this->data['profiling'] = $this->model_news->news_section_profiling();
                    } else {
                        $this->data['profiling'] = $this->model_news->news_section_profilingdept();
                    }
                }
                if ($page == 'certifications_disponibles') {
                    $etab_id = $this->session->userdata('etab_id');
                    if (!isset($etab_id)) {
                        $this->data['certificats__'] = $this->model_certificats->news_section_certificats();
                    } else {
                        $this->data['certificats__'] = $this->model_certificats->news_section_certificatsdept($etab_id);
                    }
                }
                if ($page == 'sinscrire_competition') {
                    $this->data['competitions'] = $this->model_news->getCompeti();
                }
                if ($page == 'sinscrire_certificat') {
                    $this->data['certificat'] = $this->model_certificats->getCertif();
                }
                if ($page == 'sinscrire_profiling') {
                    $this->data['profiling'] = $this->model_news->getProfili();
                }
                if ($page == 'actualite') {
                    $etab_id = $this->session->userdata('etab_id');
                    if (isset($etab_id)) {
                        $this->data['actualite'] = $this->model_news->news_section_etab($etab_id);
                    } else {
                        $this->data['actualite'] = $this->model_news->news_section();
                    }
                }

                if ($page == 'formation_details') {
                    if (isset($_GET['id_formation'])) {
                        $info = $this->model_formation->getDetailsFormation(intval($_GET['id_formation']));
                        if (!$info) {
                            show_404();
                            return;
                        }
                        $this->data['info'] = $info;
                    } else {

                        show_404();
                        return;
                    }
                }

                if (in_array($page, $user_routes)) {

                    $this->load->view($header, $this->data);
                    $this->load->view($pagelocation, $this->data);
                    $this->load->view($footer, $this->data);
                } else {
                    show_404();
                }
            }
        }
    }


    private function prepareExchagePage()
    {
        if (!isset($_GET['seance_id'])) {
            return null;
        }
        $info = $this->model_seance->prepareExchangesPage($_GET['seance_id']);
        return $info;
    }
    private function prepareExchagePageCoaching()
    {
        if (!isset($_GET['seance_id'])) {
            return null;
        }
        $info = $this->model_seance->prepareExchangesPageCoaching($_GET['seance_id']);
        return $info;
    }
    private function prepareGrillePage()
    {
        if (!isset($_GET['project_id'], $_GET['referent_id'])) {
            return null;
        }

        $info = $this->model_projet->getProjectForGrille($_GET['project_id']);
        $info['grille'] = $this->model_grille_evaluation->get_grille($_GET['project_id'], $_GET['referent_id']);
        return $info;
    }
    private function prepareReferentProfilePage()
    {
        if (isset($_GET['referent_id'])) {
            $referent_id = intval($_GET['referent_id']);
            $referent = $this->model_tuteur->getTuteurProfile($referent_id);

            return $referent;
        } else {
            return false;
        }
    }
    private function prepareEtudiantProfilePage()
    {
        if (isset($_GET['etudiant_id'])) {
            $etudiant_id = intval($_GET['etudiant_id']);
            $etudiant = $this->model_admin->getEtudiantWithEstablishment($etudiant_id);
            return [
                'etudiant' => $etudiant
            ];
        } else {
            return false;
        }
    }
    private function prepareProgressPage()
    {

        if (isset($_GET['formation_id'])) {
            $userRole = $this->getRoleUser();
            $formation = $this->model_formation->prepareProgressPage($_GET['formation_id'], $userRole, $this->getIdEnseignant());
            return [
                'formation' => $formation
            ];
        } else {
            return null;
        }
    }
    public function prepareEvaluationPage()
    {
        return $this->model_evaluation->preparePageEvaluation();
    }
    public function prepareUpdateProject()
    {
        if (isset($_GET['project_id'])) {
            $projectId = intval($_GET['project_id']);
            return [
                'project' => $this->model_projet->getProjectById($projectId),
                'services' => $this->model_projet->getServicesByProject($projectId)
            ];
        } else {
            return null;
        }
    }
    public function prepareEvaluationPageCoaching()
    {
        return $this->model_evaluation->preparePageEvaluationCoaching();
    }
    public function prepareFormationPage()
    {
        if (isset($_GET['formation_id'])) {
            $formationId = intval($_GET['formation_id']);
            return $this->model_formation->getDetailFormation($formationId);
        } else {
            return false;
        }
    }
    public function prepareCoachingPage()
    {
        if (isset($_GET['coaching_id'])) {
            $coachingId = intval($_GET['coaching_id']);
            return $this->model_coaching->getDetailCoaching($coachingId);
        } else {
            return false;
        }
    }
    public function prepareDetailsActivityPage()
    {
        if (isset($_GET['activity_id'])) {
            $activity_id = intval($_GET['activity_id']);
            return $this->model_activity->prepareDetailsActivityPage($activity_id, $this->getIdEtudiant());
        } else {
            return null;
        }
    }
    public function prepareDetailsRandezVousPage()
    {
        if (isset($_GET['randez_vous_id'])) {
            $randezVousId = intval($_GET['randez_vous_id']);
            return $this->model_randezvous->prepareDetailsRandezVousPage($randezVousId);
        } else {
            return null;
        }
    }
    public function prepareUpdateFormationPage()
    {
        if (isset($_GET['formation_id'])) {
            $formationId = intval($_GET['formation_id']);
            return $this->model_formation->prepareUpdateFormationPage($formationId);
        } else {
            return null;
        }
    }
    public function prepareUpdateCoachingPage()
    {
        if (isset($_GET['coaching_id'])) {
            $coachingId = intval($_GET['coaching_id']);
            return $this->model_coaching->prepareUpdateCoachingPage($coachingId);
        } else {
            return null;
        }
    }
    public function prepareUpdateFormationPageEtab()
    {
        if (isset($_GET['formation_id'])) {
            $formationId = intval($_GET['formation_id']);
            return $this->model_formation->prepareUpdateFormationPage($formationId);
        } else {
            return null;
        }
    }

    private function isConnectedWithGoogle()
    {
        $userdata = $this->session->userdata()['logged'];
        return $this->model_randezvous->getValidToken($userdata);
    }
    private function prepareExchagePageForEtudiant($type = 'initiateur')
    {
        if (!isset($_GET['seance_id'])) {
            return null;
        }
        if ($type == 'initiateur') {
            $seance = $this->model_seance->getSeanceById(intval($_GET['seance_id']));
        }
        if ($type == 'innovateur') {
            $seance = $this->model_seance->getSeanceInnovateurById(intval($_GET['seance_id']));
        }
        if ($type == 'promoteur') {
            $seance = $this->model_seance->getSeancePromoteurById(intval($_GET['seance_id']));
        }
        $members = $this->model_projet->getMembresProject($seance['id_projet']);
        $referent = $this->model_projet->getEnseignantsForProject($seance['id_projet'])[0];
        if (!$seance) {
            return null;
        }
        return [
            'seance' => $seance,
            'members' => $members,
            'refrent' => $referent
        ];
    }
    private function prepareAjoutProjet()
    {
        return $this->model_projet->deleteAllCacheUsers($this->getIdEtudiant());
    }
    public function preparePageRandezVous()
    {
        $seance = null;
        $key = '';
        if (isset($_GET['seance_id'])) {
            $seanceId = intval($_GET['seance_id']);
            $seance = $this->model_seance->getSeanceById($seanceId);
            $key = 'seance_id';
        }
        if (isset($_GET['seance_innovateur_id'])) {
            $seanceId = intval($_GET['seance_innovateur_id']);
            $seance = $this->model_seance->getSeanceInnovateurById($seanceId);
            $key = 'seance_innovateur_id';
        }
        if (isset($_GET['seance_promoteur_id'])) {
            $seanceId = intval($_GET['seance_promoteur_id']);
            $seance = $this->model_seance->getSeancePromoteurById($seanceId);
            $key = 'seance_promoteur_id';
        }
        if (!$seance) {
            return null;
        }
        $googleInfo = $this->model_randezvous->getValidToken($this->session->userdata()['logged']);
        return [
            'googleInfo' => $googleInfo,
            'seance' => $seance,
            'key' => $key
        ];
    }
    public function preparePageExchangeHistory()
    {
        $seance = null;
        $key = '';
        if (isset($_GET['seance_id'])) {
            $seanceId = intval($_GET['seance_id']);
            $seance = $this->model_seance->getSeanceById($seanceId);
            $key = 'seance_id';
        }
        if (isset($_GET['seance_innovateur_id'])) {
            $seanceId = intval($_GET['seance_innovateur_id']);
            $seance = $this->model_seance->getSeanceInnovateurById($seanceId);
            $key = 'seance_innovateur_id';
        }
        if (isset($_GET['seance_promoteur_id'])) {
            $seanceId = intval($_GET['seance_promoteur_id']);
            $seance = $this->model_seance->getSeancePromoteurById($seanceId);
            $key = 'seance_promoteur_id';
        }
        if (!$seance) {
            return null;
        }
        $members = $this->model_projet->getMembresProject($seance['id_projet']);
        $referent = $this->model_projet->getEnseignantsForProject($seance['id_projet'])[0];
        if (!$seance) {
            return null;
        }
        return [
            'seance' => $seance,
            'members' => $members,
            'refrent' => $referent,
            'key' => $key
        ];
    }
    private function getIdEtudiant()
    {
        return $this->session->userdata()['logged']['etudiant_id'];
    }
    public function view_pdf($filename)
    {
        $file_path = FCPATH . 'path/to/your/pdf/folder/' . $filename;

        if (file_exists($file_path)) {
            // Set appropriate headers for PDF
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . $filename . '"');
            readfile($file_path);
        } else {
            show_404(); // Show 404 if file not found
        }
    }

    public function page_custom()
    {
        // Get the 'id' parameter from the URL
        $id = $this->input->get('id');  // For CodeIgniter, you can use `$this->input->get('id')` to get the query parameter

        // Fetch the data for the custom page based on 'id'
        $data['custom_page'] = $this->guest_model->get_page_by_id($id);

        // Load the view with the custom data
        $this->load->view('guest/page_custom', $data);
    }
    public function prepareDetailsProject()
    {
        if (isset($_GET['project_id'])) {
            $projectId = intval($_GET['project_id']);
            return $this->model_projet->preparePageDetails($projectId);
        } else {
            return null;
        }
    }
}
