<?php

class Certificats extends CI_Controller

{

    public function __construct()

    {

        parent::__construct();

        $this->load->helper('url');

        $this->load->library('form_validation');

        $this->load->database();

        $this->load->library('session');

        $this->load->model('model_certificats');

    }

    public function fetchDataCertificats()

    {

        $moduleData = $this->model_certificats->fetchDataCertificats();

        $result = array('data' => array());



        foreach ($moduleData as $key => $value) {

            $button = '

            <div class="actions d-flex align-items-center">

                <button type="button" class="btn btn-sm btn-primary action-button m-2" 

                    data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal">

                    <i class="icofont-eye"></i>

                </button>

                <button type="button" class="btn btn-sm btn-danger action-button m-2" 

                    data-toggle="modal" data-target="#removeSoumission" onclick="removeSubject(' . $value['id'] . ')">

                    <i class="icofont-trash"></i>

                </button>

                <button type="button" class="btn btn-sm btn-warning action-button m-2" 

                    data-target="#editModal" onclick="editSubject(' . $value['id'] . ')">

                    <i class="icofont-edit"></i>

                </button>

                 <button type="button" class="btn btn-sm btn-warning action-button m-2" 

            data-target="#UploadResultModal" onclick="uploadResults(' . $value['id'] . ')">

            <i class="icofont-upload"></i>

        </button>

            </div>

        ';







            $subscribers = ' <div style="justify-content: center !important; display: flex;">

                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersModal" onclick="ViewSubscribers(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>

                    </button>

                </div>';







            $result['data'][$key] = array(

                $value['id'],

                //$nom . ' ' . $prenom,

                $value['nom'],

                $subscribers,

                $button





            );

        }



        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($result);

    }





    public function fetchCertificatsSubscribers($id)

    {

        $moduleData = $this->model_certificats->fetchCertificatsSubscribers($id);



        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($moduleData);

    }

    public function getsubscriber($id)

    {

        $act = $this->model_certificats->getsubscriber($id);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($act);

    }

    public function accepteSub($id)

    {

        $validator = array('success' => false, 'message' => '');



        $update_data = array(

            'is_accepted' => 'oui'

        );

        $update = $this->model_certificats->accepteSub($id, $update_data);





        if ($update) {

            $validator['success'] = true;

            $validator['messages'] = 'Succès';

        } else {

            $validator['success'] = false;

            $validator['messages'] = 'Échoué';

        }

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($validator);

    }

    public function refuseSub($id)

    {

        $validator = array('success' => false, 'message' => '');



        $update_data = array(

            'is_accepted' => 'non'

        );

        $update = $this->model_certificats->refuseSub($id, $update_data);





        if ($update) {

            $validator['success'] = true;

            $validator['messages'] = 'Succès';

        } else {

            $validator['success'] = false;

            $validator['messages'] = 'Échoué';

        }

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($validator);

    }

    public function removeCertificats($id)

    {

        $is_deleted = $this->model_certificats->removeCertificats($id);



        if ($is_deleted) {

            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);

        } else {

            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);

        }

    }

    public function getCertificats($id)

    {

        $validator = array();

        $competition = $this->model_certificats->getCertificats($id);

        if ($competition) {

            $validator['data'] = $competition;

            $validator['success'] = true;

        } else {

            $validator['message'] = 'Certification n\'existe pas';

            $validator['success'] = false;

        }

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($validator);

    }

    public function update_certificats($module_id)

    {



        $validator = array('success' => false, 'message' => '');



        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$/]');

        $this->form_validation->set_rules('description', 'Description', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$/]');



        if ($this->form_validation->run() === true) {

            $update_data = array(

                'nom' => $this->input->post('edit_nom'),

                'date_debut' => $this->input->post('edit_date_debut'),

                'date_fin' => $this->input->post('edit_date_fin'),

                'description' => $this->input->post('edit_description'),

            );



            // Gérez le fichier de soumission s'il est présent dans la requête

            if (!empty($_FILES['photo_certif']['name'])) {

                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données

                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload

                $upload_path = './assets/assets/images';

                $config['upload_path'] = $upload_path;

                $config['allowed_types'] = 'pdf';

                $config['max_size'] = 4000; // Taille maximale du fichier en kilo-octets



                $this->load->library('upload', $config);



                if ($this->upload->do_upload('edit_cv')) {

                    $upload_data = $this->upload->data();

                    $update_data['cv'] = './assets/assets/images/' . $upload_data['file_name'];

                } else {

                    $validator['message'] = $this->upload->display_errors();

                    echo json_encode($validator);

                    return;

                }

            }



            // Effectuez la mise à jour dans le modèle

            $update_result = $this->model_certificats->update_certificats($module_id, $update_data);

            if ($update_result === true) {

                $validator['success'] = true;

                $validator['message'] = "Modifiée avec succès";

            } else {

                $validator['message'] = "Erreur lors de la mise à jour";

            }

        } else {

            $validator['message'] = validation_errors(); // Erreurs de validation

        }



        // Renvoyez la réponse JSON

        header('Content-Type: application/json');

        echo json_encode($validator);

    }



    public function createCertificats()

    {

        $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response



        if (isset($_FILES['photo']['name']) && $_FILES['photo']['name'] != '') {

            $upload_config = array(

                'upload_path' => './assets/assets/images',

                'allowed_types' => 'png|jpg|jpeg',

                'max_size' => 4000

            );



            $this->load->library("upload", $upload_config);



            if ($this->upload->do_upload('photo')) {

                $upload_data = $this->upload->data();

                $photo = base_url('assets/assets/images/' . $upload_data['file_name']); // Full path to the new uploaded photo



                // Insert into the database

                $status = $this->model_certificats->createCertificats($upload_data['file_name']);



                if ($status['success']) {

                    $validator = ['success' => true, 'messages' => 'Certification soumis avec succès'];

                } else {

                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission de la Certification'];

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

    public function ResultCertificats($module_id)

    {

        $certif_result_exist = $this->model_certificats->getCertificatsResult($module_id);

        if (isset($_FILES['photo']['name']) && $_FILES['photo']['name'] != '') {

            $upload_config = array(

                'upload_path' => './assets/assets/images',

                'allowed_types' => 'pdf|doc|docx',

                'max_size' => 4000

            );



            $this->load->library("upload", $upload_config);



            if ($this->upload->do_upload('photo')) {

                $upload_data = $this->upload->data();

                $photo = base_url('assets/assets/images/' . $upload_data['file_name']); // Full path to the new uploaded photo

                if (empty($certif_result_exist)) {

                    $status = $this->model_certificats->AddResultCertificats($module_id, $upload_data['file_name']);

                } else {

                    $status = $this->model_certificats->UpdateResultCertificats($module_id, $upload_data['file_name']);

                }

                // Insert into the database



                if ($status['success']) {

                    $validator = ['success' => true, 'messages' => 'Certification soumis avec succès'];

                } else {

                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission de la Certification'];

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

    public function getStudentCertificats()

    {



        $formations = $this->model_certificats->getCertificatsStudent($_POST, $this->getIdEtudiant());

        $this->load->view('student/certificats', [

            'info' => $formations

        ]);

    }

    private function getIdEtudiant()

    {

        return $this->session->userdata()['logged']['id'];

    }

    public function createDemandeCertificats($formationId)

    {

        $created = $this->model_certificats->createDemandeCertificats([

            'id_certificats' => $formationId,

            'id_students' => $this->getIdEtudiant(),

            'is_accepted' => 'en_attente'

        ]);

        if ($created) {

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

    public function fetchCertificatsDispo($page)

    {

        $limit = 10;

        $data = $this->model_certificats->fetchCertificatsDispo($page, $limit);

        $result = $data['data'];

        $lang = $this->session->userdata('lang');

        $html = '';



        foreach ($result as $r) {

            // Determine description based on language

            $desc = $lang == 'en' ? substr($r['description-en'], 0, 200) : substr($r['description'] ?? '', 0, 200);



            $image = $r['photo']; // Assume this holds the image path

            $title = $lang == 'en' ? $r['nom-en'] : $r['nom'];

            $dateFin = date('d', strtotime($r['date_fin']));

            $monthFin = date('M', strtotime($r['date_fin']));



            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';

            $html .= '<div class="blogarae__img__2" id="content">';

            $html .= '<img loading="lazy" src="' . base_url('assets/assets/images/' .  $image) . '" alt="blog" style="width: 150px; height: 150px; object-fit: cover;">';

            $html .= '<div class="blogarea__date__2">';

            $html .= '<span style="font-weight:500">Date Fin:</span><span>' . $dateFin . '</span>';

            $html .= '<span class="blogarea__month">' . $monthFin . '</span>';

            $html .= '</div>';

            $html .= '</div>';

            $html .= '<div class="blogarea__text__wraper__2">';

            $html .= '<div class="blogarea__heading__2">';

            $html .= '</div>';

            $html .= '<div class="blogarea__list__2">';

            $html .= '<ul>';

            $html .= '</ul>';

            $html .= '</div>';

            $html .= '<div class="blogarea__paragraph">';

            $html .= '<p>' . $desc . '...</p>';

            $html .= '</div>';

            $html .= '<div class="blogarea__button__2">';

            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">

                        VOIR PLUS <i class="icofont-double-right"></i>

                    </button>';



            // Registration button logic



            $html .= '<a href="' . base_url("sinscrire_certificat?id_certtificats=" . $r["id"]) . '">

                        <button class="btn btn-primary">

                            S\'inscrire

                        </button>

                    </a>';





            $html .= '</div>'; // Close blogarea__button__2

            $html .= '</div>'; // Close blogarea__text__wraper__2

            $html .= '</div>'; // Close blog__content__wraper__2

        }



        // Send the response as JSON

        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);

    }

    public function fetchCertificatsResultat($page)

    {

        $limit = 10;

        $data = $this->model_certificats->fetchCertificatsResultat($page, $limit);

        $result = $data['data'];

        $lang = $this->session->userdata('lang');

        $html = '';



        foreach ($result as $r) {

            // Determine description based on language

            $desc = $lang == 'en' ? substr($r['description-en'], 0, 200) : substr($r['description'] ?? '', 0, 200);



            $image = $r['photo'];

            $pdf = $r['file']; // Assume this holds the image path

            $title = $lang == 'en' ? $r['nom-en'] : $r['nom'];

            $dateFin = date('d', strtotime($r['date_fin']));

            $monthFin = date('M', strtotime($r['date_fin']));



            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';

            $html .= '<div class="blogarae__img__2" id="content">';

            $html .= '<img loading="lazy" src="' . base_url('assets/assets/images/' .  $image) . '" alt="blog" style="width: 150px; height: 150px; object-fit: cover;">';

            $html .= '<div class="blogarea__date__2">';

            $html .= '<span style="font-weight:500">Date Fin:</span><span>' . $dateFin . '</span>';

            $html .= '<span class="blogarea__month">' . $monthFin . '</span>';

            $html .= '</div>';

            $html .= '</div>';

            $html .= '<div class="blogarea__text__wraper__2">';

            $html .= '<div class="blogarea__heading__2">';

            $html .= '</div>';

            $html .= '<div class="blogarea__list__2">';

            $html .= '<ul>';

            $html .= '</ul>';

            $html .= '</div>';

            $html .= '<div class="blogarea__paragraph">';

            $html .= '<p>' . $desc . '...</p>';

            $html .= '</div>';

            $html .= '<div class="blogarea__button__2">';

            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">

                        VOIR PLUS <i class="icofont-double-right"></i>

                    </button>';



            // Registration button logic



            $html .= '<a href="' .  base_url('assets/assets/images/' .  $pdf) . '">

                        <button class="btn btn-primary">

                            Résultat

                        </button>

                    </a>';





            $html .= '</div>'; // Close blogarea__button__2

            $html .= '</div>'; // Close blogarea__text__wraper__2

            $html .= '</div>'; // Close blog__content__wraper__2

        }



        // Send the response as JSON

        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);

    }

    function subscribeCompMail()

    {

        $validator = array('success' => false, 'messages' => array());

        if (isset($_FILES['pdf_cv']['name']) && $_FILES['pdf_cv']['name'] != '') {

                $upload_config = array(

                    'upload_path' => './assets/assets/images',

                    'allowed_types' => 'pdf',

                    'max_size' => 4000

                );



                $this->load->library("upload", $upload_config);



            if ($this->upload->do_upload('pdf_cv')) {



                $upload_data = $this->upload->data();

                $pdf = base_url('assets/assets/images/' . $upload_data['file_name']);

                // Setting validation rules

                $this->form_validation->set_rules('mail', 'Email *', 'trim|required|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]');

                $this->form_validation->set_rules('name', 'FullName *', 'trim|required|regex_match[/^[a-zA-ZÀ-ÿ\s\-\_\'\.]+$/u]');

                $this->form_validation->set_rules('message', 'Message *', 'trim|required|regex_match[/^[\p{L}\p{N}\s,.!?\'"-]+$/u]');



                if ($this->form_validation->run()) {

                    // Load email library and gather input data

                    $this->load->library('email');

                    $nom = $this->input->post('name');

                    $email = $this->input->post('mail');

                    $message = $this->input->post('message');

                    $id_certificats = $this->input->post('id_certificats');

                    $signature = $this->input->post('signature');



                    // Prepare data for database insertion

                    $insert_data = array(

                        'nom_prenom' => $nom,

                        'email' => $email,

                        'message' => $message,

                        'cv' => $pdf,

                        'id_certificats' => $id_certificats,

                        'signature' => $signature,

                        'is_accepted' =>'en_attente'

                    );



                    // Configure and send email

                    $this->email->set_mailtype('html');

                    $this->email->from('votre@email.com', 'PEESO');

                    $this->email->to($email);

                    $this->email->subject('Compétition 4CUSo');

                    $this->email->message(

                                    "<p>Bonjour ".$nom.",<br>Merci pour votre participation à la compétition.<br>

                                    Nous somme entrain d'étudier votre condidature.<br>

                                    Merci d'attendre notre réponse :)<br><br>

                                    Cordialement,<br>

                                    4CUSo</p>"

                                );



                    $mailSent = $this->email->send();

                    $insert = $this->model_certificats->subscribeCompMail($insert_data);



                    if ($mailSent && $insert) {

                        $validator['success'] = true;

                        $validator['messages'] = 'Envoyé avec succès';

                    } else {

                        $validator['messages'] = 'Échec de l\'envoi';

                    }

                } else {

                    // Collect validation errors to send back

                    $validator['messages'] = validation_errors();

                }



            } else {

                // File upload error

                $validator = ['success' => false, 'messages' => $this->upload->display_errors()];

            }

        }

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($validator);

    }

}

