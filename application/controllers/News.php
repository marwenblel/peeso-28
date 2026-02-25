<?php
class News extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('model_news');
        $this->load->database();
        $this->load->library('session');
    }
    public function add_news()
    {
        $adder_id = $this->session->userdata['logged']['id'];
        $soumissionFile = $_FILES['image'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);

        $validator = array('success' => false, 'message' => array());
        $this->form_validation->set_rules('titre-fr', 'Titre', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');


        if ($this->form_validation->run()) {
            $insert_data = array(
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),

            );

            // Upload the file
            if ($this->upload->do_upload('image')) {
                $insert_data['image'] = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }

            // Call the model to save the data in the database
            $success = $this->model_news->add_news($insert_data);

            if ($success) {
                $validator = array(
                    'success' => true,
                    'message' => 'Ajouté avec succès',
                    //'redirect' => site_url('list_soumission'),
                );
            } else {
                $validator = array('success' => false, 'message' => 'Échec de l\'ajout');
            }
        } else {
            $validator = array('success' => false, 'message' => validation_errors());
        }


        // Encode the response as JSON
        header('Content-Type: application/json');
        echo json_encode($validator);
    }
    public function add_news_str()
    {
        $str_id = $this->session->userdata['logged']['structure_appuie_id'];
        $soumissionFile = $_FILES['image'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);

        $validator = array('success' => false, 'message' => array());
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');


        if ($this->form_validation->run()) {

            // Prepare insert data
            $insert_data = [
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),
                'added_by' => $str_id
            ];
            // Upload the file
            if ($this->upload->do_upload('image')) {
                $insert_data['image'] = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }

            // Call the model to save the data in the database
            $success = $this->model_news->add_news($insert_data);

            if ($success) {
                $validator = array(
                    'success' => true,
                    'message' => 'Ajouté avec succès',
                    //'redirect' => site_url('list_soumission'),
                );
            } else {
                $validator = array('success' => false, 'message' => 'Échec de l\'ajout');
            }
        } else {
            $validator = array('success' => false, 'message' => validation_errors());
        }

        // Encode the response as JSON
        header('Content-Type: application/json');
        echo json_encode($validator);
    }
    public function add_newsDept()
    {
        // Existing validation and file upload checks
        $adder_id = $this->session->userdata['logged']['id'];
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        // Validation rules
        $this->form_validation->set_rules('nom', 'nom', 'trim|required|max_length[255]');

        $response = ['success' => false, 'message' => ''];

        if ($this->form_validation->run()) {
            // Check file upload
            var_dump($_FILES["image"]);
            $soumissionFile = $_FILES['image'];
            if (empty($soumissionFile['name'])) {
                $response = [
                    'success' => false,
                    'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.'
                ];
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // File upload configuration
            $config = [
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 240000,
                'encrypt_name' => true // Generates a random encrypted filename
            ];
            $this->load->library('upload', $config);

            // Prepare insert data
            $insert_data = [
                'nom' => $this->input->post('nom'),
                'date_debut' => $this->input->post('date_debut'),
                'date_fin' => $this->input->post('date_fin'),
                'description' => $this->input->post('date_fin'),
                'etab_id' => $dept_id
            ];

            // Upload file
            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $insert_data['image'] = $upload_data['file_name'];

                // Save to database
                $success = $this->model_news->add_newsDept($insert_data);

                if ($success) {
                    $response = [
                        'success' => true,
                        'message' => 'Ajouté avec succès'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Échec de l\'ajout'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => $this->upload->display_errors()
                ];
            }
        } else {
            // Validation errors
            $response = [
                'success' => false,
                'message' => validation_errors()
            ];
        }

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function add_newsDept1()
    {
        // Existing validation and file upload checks
        $adder_id = $this->session->userdata['logged']['id'];
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        // Validation rules
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('content-fr', 'Contenu En Français', 'trim|regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');

        $response = ['success' => false, 'message' => ''];

        if ($this->form_validation->run()) {
            // Check file upload
            $soumissionFile = $_FILES['image'];
            if (empty($soumissionFile['name'])) {
                $response = [
                    'success' => false,
                    'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.'
                ];
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // File upload configuration
            $config = [
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 240000,
                'encrypt_name' => true // Generates a random encrypted filename
            ];
            $this->load->library('upload', $config);

            // Prepare insert data
            $insert_data = [
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),
                'etab_id' => $dept_id
            ];

            // Upload file
            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $insert_data['image'] = $upload_data['file_name'];

                // Save to database
                $success = $this->model_news->add_newsDept1($insert_data);

                if ($success) {
                    $response = [
                        'success' => true,
                        'message' => 'Ajouté avec succès'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Échec de l\'ajout'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => $this->upload->display_errors()
                ];
            }
        } else {
            // Validation errors
            $response = [
                'success' => false,
                'message' => validation_errors()
            ];
        }

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function createCompetitionDept()
    {
        // Initialize the response
        $validator = array('success' => false, 'messages' => array());

        // Validate inputs
        $this->form_validation->set_rules('nom', 'Nom Compétition', 'required');
        $this->form_validation->set_rules('date_debut', 'Date début', 'required');
        $this->form_validation->set_rules('date_fin', 'Date fin', 'required');

        if ($this->form_validation->run()) {
            // Check if a file is uploaded
            if (isset($_FILES['photo']) && !empty($_FILES['photo']['name'])) {
                // Configure file upload settings
                $upload_config = array(
                    'upload_path' => './assets/assets/images',
                    'allowed_types' => 'png|jpg|jpeg',
                    'max_size' => 4000,
                    'file_name' => uniqid() . '_' . $_FILES['photo']['name'] // Generate a unique file name
                );

                $this->load->library("upload", $upload_config);

                if ($this->upload->do_upload('photo')) {
                    // Get the uploaded file's data
                    $upload_data = $this->upload->data();
                    $photo = base_url('assets/assets/images/' . $upload_data['file_name']);

                    // Prepare the data to insert
                    $insert_data = array(
                        'nom' => $this->input->post('nom'),
                        'date_debut' => $this->input->post('date_debut'),
                        'date_fin' => $this->input->post('date_fin'),
                        'description' => $this->input->post('description'),
                        'photo' => $photo,
                        'created_at' => date("Y-m-d")
                    );

                    // Insert data into the database
                    $status = $this->model_news->createCompetitionDept($insert_data);

                    if ($status) {
                        $validator = array('success' => true, 'messages' => 'Compétition soumise avec succès');
                    } else {
                        $validator = array('success' => false, 'messages' => 'Erreur lors de la soumission de la compétition');
                    }
                } else {
                    // If the file upload fails, return the error message
                    $validator = array('success' => false, 'messages' => $this->upload->display_errors());
                }
            } else {
                // If no file is selected, return an error message
                $validator = array('success' => false, 'messages' => 'Veuillez sélectionner un fichier photo.');
            }
        } else {
            // If validation fails, return the validation errors
            $validator = array('success' => false, 'messages' => validation_errors());
        }

        // Return the response as JSON
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
        exit;  // Ensure no further code executes
    }


    public function fetchDataNews()
    {
        $moduleData = $this->model_news->fetchDataNews();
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function fetchDataNewsStr()
    {
        $moduleData = $this->model_news->fetchDataNewsStr();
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function fetchDataNewsDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $moduleData = $this->model_news->fetchDataNewsDept($dept_id);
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }

    public function get_news($id)
    {
        $news = $this->model_news->getNews($id);
        echo json_encode($news);
    }
    public function removeNews($id)
    {
        $is_deleted = $this->model_news->removeNews($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }
    public function update_news($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        // Utilisez la bibliothèque de validation CodeIgniter pour valider les données
        $this->form_validation->set_rules('edit_titre_fr', 'Titre', 'required');
        $this->form_validation->set_rules('edit_content_fr', 'Titre', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        // Ajoutez des règles de validation pour les autres champs si nécessaire

        if ($this->form_validation->run()) {
            $update_data = array(
                'titre' => $this->input->post('edit_titre_fr'),
                // 'titre-en' => $this->input->post('edit_titre_en'),
                'content' => $this->input->post('edit_content_fr'),
                // 'content-en' => $this->input->post('edit_titre_en'),


                //'Auteur2' => $this->input->post('edit_Auteur2'),
                // 'type' => $this->input->post('edit_typeselect'),
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['edit_image']['name'])) {
                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données
                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload
                $upload_path = './assets/assets/images';
                $config['allowed_types'] = 'png|jpg|jpeg';
                $config['upload_path'] = $upload_path;
                $config['max_size'] = 2048; // Taille maximale du fichier en kilo-octets

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('edit_image')) {
                    $upload_data = $this->upload->data();
                    $update_data['image'] = $upload_data['file_name'];
                } else {
                    $validator['message'] = $this->upload->display_errors();
                    echo json_encode($validator);
                    return;
                }
            }

            // Effectuez la mise à jour dans le modèle
            $update_result = $this->model_news->update_news($module_id, $update_data);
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
    public function get_others_sections($id)
    {
        $news = $this->model_news->get_others_sections($id);
        echo json_encode($news);
    }
    public function fetchDataNewsFront($page)
    {
        $limit = 10;
        $etab_id = $this->session->userdata('etab_id');
        if (isset($etab_id)) {
            $data = $this->model_news->fetchDataNewsFrontDept($page, $limit, $etab_id);
        } else {
            $data = $this->model_news->fetchDataNewsFront($page, $limit);
        }

        $result = $data['data'];
        $lang = $this->session->userdata('lang');
        $html = '';

        foreach ($result as $r) {
            // Determine description based on language and strip HTML tags
            $desc = $lang == 'en' ?
                substr(strip_tags($r['content-en']), 0, 200) :
                substr(strip_tags($r['content'] ?? ''), 0, 200);
            $desc = (strlen($desc) > 200) ? substr($desc, 0, 197) . '...' : $desc;

            $image = base_url('assets/assets/images/' . $r['image']); // Assume this holds the image path
            $title = $lang == 'en' ? $r['titre-en'] : $r['titre'];

            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';
            $html .= '<div class="blogarae__img__2" id="content">';
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
            $html .= '</div>';
            $html .= '<div class="blogarea__paragraph">';
            $html .= '<p>' . $desc . '</p>';
            $html .= '</div>';
            $html .= '<div class="blogarea__button__2">';
            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">
                        VOIR PLUS <i class="icofont-double-right"></i>
                    </button>';
            $html .= '</div>'; // Close blogarea__button__2
            $html .= '</div>'; // Close blogarea__text__wraper__2
            $html .= '</div>'; // Close blog__content__wraper__2
        }

        // Send the response as JSON
        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    public function getActualite($id)
    {
        $validator = array();
        $news = $this->model_news->getActualite($id);
        if ($news) {
            $validator['data'] = $news;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'News n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }

    public function getCondition($id)
    {
        $condition = $this->model_news->getCondition($id);

        echo json_encode($condition);
    }

    public function updateCondition($module_id)
    {
        $validator = array('success' => false, 'message' => '');

        $update_data_fr = array(
            'contenu' => $this->input->post('edit_contenu')
        );

        $update_data_en = array(
            'contenu' => $this->input->post('edit_contenu_en')
        );

        $update_result_fr = $this->model_news->updateCondition($module_id, $update_data_fr);
        $update_result_en = $this->model_news->updateCondition($module_id, $update_data_en);

        if ($update_result_fr || $update_result_en) {
            $validator['success'] = true;
            $validator['message'] = 'Succès';
        } else {
            $validator['success'] = false;
            $validator['message'] = 'Échoué';
        }

        echo json_encode($validator);
    }


    public function getEvenement($id)
    {
        $validator = array();
        $event = $this->model_news->getEvenement($id);
        if ($event) {
            $validator['data'] = $event;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'événement n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }

    public function fetchEvenementDispo($page)
    {
        $limit = 10;

        $data = $this->model_news->fetchEvenementDispo($page, $limit);

        $result = $data['data'];
        $lang = $this->session->userdata('lang');
        $html = '';

        foreach ($result as $r) {
            // Determine description based on language and strip HTML tags
            $desc = $lang == 'en' ?
                substr(strip_tags($r['description-en']), 0, 200) :
                substr(strip_tags($r['description'] ?? ''), 0, 200);
            $desc = (strlen($desc) > 200) ? substr($desc, 0, 197) . '...' : $desc;

            $image = $r['photo']; // Assume this holds the image path
            $title = $lang == 'en' ? $r['nom-en'] : $r['nom'];

            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';
            $html .= '<div class="blogarae__img__2" id="content">';
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
            $html .= '</div>';
            $html .= '<div class="blogarea__paragraph">';
            $html .= '<p>' . $desc . '</p>';
            $html .= '</div>';
            $html .= '<div class="blogarea__button__2">';
            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">
                        VOIR PLUS <i class="icofont-double-right"></i>
                    </button>';
            $html .= '</div>'; // Close blogarea__button__2
            $html .= '</div>'; // Close blogarea__text__wraper__2
            $html .= '</div>'; // Close blog__content__wraper__2
        }

        // Send the response as JSON
        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    public function createEvenement()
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

                // Insert into the database with validation
                $status = $this->model_news->createEvenement($photo);

                if ($status['success']) {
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

    public function createEvenementDept()
    {
        $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response
        $dept_id = $this->session->userdata()['logged']['etab_id'];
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

                // Insert into the database with validation
                $status = $this->model_news->createEvenementDept($dept_id, $photo);

                if ($status['success']) {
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


    public function fetchDataEvents()
    {
        $moduleData = $this->model_news->fetchDataEvents();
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
            </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['nom'],
                $button


            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchSubscribers($id)
    {
        $moduleData = $this->model_news->fetchSubscribers($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }

    public function update_events($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        $this->form_validation->set_rules('edit_lien_evenement_input', 'Lien', 'regex_match[/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\/([\da-z.-]+)(:[0-9]+)?(\/[\w.-]*)*(\?[\w=&%.-]*)?(#[\w.-]*)?$/]');

        if ($this->form_validation->run()) {
            $update_data = array(
                'nom' => $this->input->post('edit_nom'),
                'date_debut' => $this->input->post('edit_date_debut'),
                'date_fin' => $this->input->post('edit_date_fin'),
                'description' => $this->input->post('edit_description'),
                'lien_evenement_input' => $this->input->post('edit_lien_evenement_input')
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['edit_photo']['name'])) {
                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données
                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload
                $upload_path = './assets/assets/images';
                $config['upload_path'] = $upload_path;
                $config['allowed_types'] = 'png|jpg|jpeg';
                $config['max_size'] = 4000; // Taille maximale du fichier en kilo-octets

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('edit_photo')) {
                    $upload_data = $this->upload->data();
                    $update_data['photo'] = './assets/assets/images/' . $upload_data['file_name'];
                } else {
                    $validator['message'] = $this->upload->display_errors();
                    echo json_encode($validator);
                    return;
                }
            }

            // Effectuez la mise à jour dans le modèle
            $update_result = $this->model_news->update_events($module_id, $update_data);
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

    function subscribeMail()
    {
        $validator = array('success' => false, 'messages' => array());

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
            $id_evenement = $this->input->post('id_evenement');

            // Prepare data for database insertion
            $insert_data = array(
                'nom_prenom' => $nom,
                'email' => $email,
                'message' => $message,
                'id_evenement' => $id_evenement
            );


            $insert = $this->model_news->subscribeMail($insert_data);

            if ($insert) {
                // Configure and send email
                $this->email->set_mailtype('html');
                $this->email->from('votre@email.com', 'PEESO');
                $this->email->to($email);
                $this->email->subject('Événement 4CUSo');
                $this->email->message("<p>Bonjour " . $nom . ",<br>Merci pour votre inscription à l'événement<br><br>Cordialement,<br>4CUSo</p>");

                $this->email->send();
                $this->sendMailEventToAdministration($nom, $email, $id_evenement);

                $validator['success'] = true;
                $validator['messages'] = 'Envoyé avec succès';
            } else {
                $validator['messages'] = 'Échec de l\'envoi';
            }
        } else {
            // Collect validation errors to send back
            $validator['messages'] = validation_errors();
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }

    public function createCompetition()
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
                $status = $this->model_news->createCompetition($photo);

                if ($status['success']) {
                    $validator = ['success' => true, 'messages' => 'Compétition soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission de la compétition'];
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
    public function createProfiling()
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
                $status = $this->model_news->createProfiling($photo);

                if ($status['success']) {
                    $validator = ['success' => true, 'messages' => 'Profiling soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission du Profiling'];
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
    public function createProfilingDept()
    {
        $validator = ['success' => false, 'messages' => 'Aucun fichier n\'a été téléchargé']; // Default response
        $dept_id = $this->session->userdata()['logged']['etab_id'];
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
                $status = $this->model_news->createProfilingDept($photo, $dept_id);

                if ($status['success']) {
                    $validator = ['success' => true, 'messages' => 'Profiling soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission du Profiling'];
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

    function subscribeCompMail()
    {
        $validator = array('success' => false, 'messages' => array());

        if (
            isset($_FILES['pdf_cv']['name']) && $_FILES['pdf_cv']['name'] != '' &&
            isset($_FILES['signature']['name']) && $_FILES['signature']['name'] != ''
        ) {
            // Load upload library
            $this->load->library("upload");

            // Configure upload for the PDF file
            $pdf_config = array(
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'pdf',
                'max_size' => 4000
            );
            $this->upload->initialize($pdf_config);

            if (!$this->upload->do_upload('pdf_cv')) {
                $validator['messages'] = 'Erreur de téléchargement du fichier PDF : ' . $this->upload->display_errors('', '');
                echo json_encode($validator);
                return;
            }

            // Get PDF file data
            $pdf_data = $this->upload->data();
            $pdf = base_url('assets/assets/images/' . $pdf_data['file_name']);

            // Configure upload for the image file
            $image_config = array(
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size' => 4000
            );
            $this->upload->initialize($image_config);

            if (!$this->upload->do_upload('signature')) {
                $validator['messages'] = 'Erreur de téléchargement de l\'image : ' . $this->upload->display_errors('', '');
                echo json_encode($validator);
                return;
            }

            // Get image file data
            $image_data = $this->upload->data();
            $signature = base_url('assets/assets/images/' . $image_data['file_name']);

            // Validation rules
            $this->form_validation->set_rules('mail', 'Email *', 'trim|required|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]');
            $this->form_validation->set_rules('name', 'FullName *', 'trim|required|regex_match[/^[a-zA-ZÀ-ÿ\s\-\_\'\.]+$/u]');
            $this->form_validation->set_rules('message', 'Message *', 'trim|required|regex_match[/^[\p{L}\p{N}\s,.!?\'"-]+$/u]');

            if ($this->form_validation->run()) {
                // Gather form input
                $nom = $this->input->post('name');
                $email = $this->input->post('mail');
                $message = $this->input->post('message');
                $id_competition = $this->input->post('id_competition');

                // Prepare data for database
                $insert_data = array(
                    'nom_prenom' => $nom,
                    'email' => $email,
                    'message' => $message,
                    'cv' => $pdf,
                    'id_competition' => $id_competition,
                    'signature' => $signature,
                    'is_accepted' => 'en_attente'
                );


                $insert = $this->model_news->subscribeCompMail($insert_data);

                if ($insert) {
                    // Configure email
                    $this->load->library('email');
                    $this->email->set_mailtype('html');
                    $this->email->from('no-reply@uso.tn', 'PEESO');
                    $this->email->to($email);
                    $this->email->subject('Compétition 4CUSo');
                    $this->email->message(
                        "<p>Bonjour " . $nom . ",<br>Merci pour votre participation à la compétition.<br>
                    Nous somme entrain d'étudier votre condidature.<br>
                    Merci d'attendre notre réponse :)<br><br>
                    Cordialement,<br>
                    4CUSo</p>"
                    );

                    $this->email->send();
                    $this->sendMailCompetitionToAdministration($nom, $email, $id_competition);

                    $validator['success'] = true;
                    $validator['messages'] = 'Envoyé avec succès';
                } else {
                    $validator['messages'] = 'Échec de l\'envoi';
                }
            } else {
                $validator['messages'] = validation_errors();
            }
        } else {
            $validator['messages'] = 'Les fichiers PDF et signature sont obligatoires.';
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    function subscribeProfMail()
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
                $this->form_validation->set_rules('message', 'Message *', 'trim|required|regex_match[/^[\p{L}\p{N}\s\n\r,.!?\'"-]+$/u]');

                if ($this->form_validation->run()) {
                    // Load email library and gather input data
                    $this->load->library('email');
                    $nom = $this->input->post('name');
                    $email = $this->input->post('mail');
                    $message = $this->input->post('message');
                    $id_profiling = $this->input->post('id_profiling');
                    $signature = $this->input->post('signature');

                    // Prepare data for database insertion
                    $insert_data = array(
                        'nom_prenom' => $nom,
                        'email' => $email,
                        'message' => $message,
                        'cv' => $pdf,
                        'id_profiling' => $id_profiling,
                        'signature' => $signature,
                        'is_accepted' => 'en_attente'
                    );


                    $insert = $this->model_news->subscribeProfMail($insert_data);

                    if ($insert) {
                        // Configure and send email
                        $this->email->set_mailtype('html');
                        $this->email->from('no-reply@uso.tn', '4CUSo');
                        $this->email->to($email);
                        $this->email->subject('Profiling 4C');
                        $this->email->message(
                            "<p>Bonjour " . $nom . ",<br>Merci pour votre participation profiling.<br>
                                    Nous somme entrain d'étudier votre condidature.<br>
                                    Merci d'attendre notre réponse :)<br><br>
                                    Cordialement,<br>
                                    4cUSo</p>"
                        );

                        $this->email->send();
                        $this->sendMailProfilingToAdministration($nom, $email, $id_profiling);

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

    public function getCompetition($id)
    {
        $validator = array();
        $competition = $this->model_news->getCompetition($id);
        if ($competition) {
            $validator['data'] = $competition;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'Compétition n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }

    public function getProfiling($id)
    {
        $validator = array();
        $competition = $this->model_news->getProfiling($id);
        if ($competition) {
            $validator['data'] = $competition;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'Prfiling n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }


    public function fetchCompetitionDispo($page)
    {
        $limit = 10;
        $data = $this->model_news->fetchCompetitionDispo($page, $limit);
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
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '<div class="blogarea__date__2">';
            $html .= '<span style="font-weight:500">Date Fin:</span><span>' . $dateFin . '</span>';
            $html .= '<span class="blogarea__month">' . $monthFin . '</span>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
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

            $html .= '<a href="' . base_url("sinscrire_competition?id_competition=" . $r["id"]) . '">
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
    public function fetchProfilingDispo($page)
    {
        $limit = 10;
        $data = $this->model_news->fetchProfilingDispo($page, $limit);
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
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '<div class="blogarea__date__2">';
            $html .= '<span style="font-weight:500">Date Fin:</span><span>' . $dateFin . '</span>';
            $html .= '<span class="blogarea__month">' . $monthFin . '</span>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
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

            $html .= '<a href="' . base_url("sinscrire_profiling?id_profiling=" . $r["id"]) . '">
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

    public function fetchCompetitionSubscribers($id)
    {
        $moduleData = $this->model_news->fetchCompetitionSubscribers($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }

    public function fetchProfilingSubscribers($id)
    {
        $moduleData = $this->model_news->fetchProfilingSubscribers($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }

    public function fetchDataCompetitons()
    {
        $moduleData = $this->model_news->fetchDataCompetitons();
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
            </div>
        ';

            $uploadButton = '<button type="button" class="btn btn-sm btn-warning action-button" 
                    data-target="#UploadResultModal" onclick="uploadResults(' . $value['id'] . ')">
                    <i class="icofont-upload"></i>
                </button>';


            $subscribers = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersModal" onclick="ViewSubscribers(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';



            $result['data'][$key] = array(
                // $value['id'],
                //$nom . ' ' . $prenom,
                $value['nom'],
                $subscribers,
                $button,
                $uploadButton


            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchDataProfiling()
    {
        $moduleData = $this->model_news->fetchDataProfiling();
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
    public function fetchDataProfilingDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $moduleData = $this->model_news->fetchDataProfilingDept($dept_id);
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
    public function fetchDataCompetitonsDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        $moduleData = $this->model_news->fetchDataCompetitonsDept($dept_id);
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
    public function removeEvents($id)
    {
        $is_deleted = $this->model_news->removeEvents($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }
    public function removeCompetitions($id)
    {
        $is_deleted = $this->model_news->removeCompetitions($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }
    public function removeProfiling($id)
    {
        $is_deleted = $this->model_news->removeProfiling($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }

    public function update_competitions($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');

        if ($this->form_validation->run()) {
            $update_data = array(
                'nom' => $this->input->post('edit_nom'),
                'date_debut' => $this->input->post('edit_date_debut'),
                'date_fin' => $this->input->post('edit_date_fin'),
                'description' => $this->input->post('edit_description'),
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['photo']['name'])) {
                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données
                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload
                $upload_path = './assets/assets/images';
                $config['upload_path'] = $upload_path;
                $config['allowed_types'] = 'png|jpg|jpeg';
                $config['max_size'] = 4000; // Taille maximale du fichier en kilo-octets

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('photo')) {
                    $upload_data = $this->upload->data();
                    $update_data['photo'] = $upload_data['file_name'];
                } else {
                    $validator['message'] = $this->upload->display_errors();
                    echo json_encode($validator);
                    return;
                }
            }

            // Effectuez la mise à jour dans le modèle
            $update_result = $this->model_news->update_competitions($module_id, $update_data);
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
    public function update_profiling($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        $this->form_validation->set_rules('nom', 'Nom', 'regex_match[/^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/]+$/]');
        $this->form_validation->set_rules('description', 'Description', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');

        if ($this->form_validation->run()) {
            $update_data = array(
                'nom' => $this->input->post('edit_nom'),
                'date_debut' => $this->input->post('edit_date_debut'),
                'date_fin' => $this->input->post('edit_date_fin'),
                'description' => $this->input->post('edit_description'),
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['edit_cv']['name'])) {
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
            $update_result = $this->model_news->update_profiling($module_id, $update_data);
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

    public function getsubscriber($id)
    {
        $act = $this->model_news->getsubscriber($id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($act);
    }
    public function getsubscriberProfiling($id)
    {
        $act = $this->model_news->getsubscriberProfiling($id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($act);
    }

    public function accepteSub($id)
    {
        $validator = array('success' => false, 'message' => '');

        $update_data = array(
            'is_accepted' => 'oui'
        );
        $update = $this->model_news->accepteSub($id, $update_data);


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
    public function accepteSubProfiling($id)
    {
        $validator = array('success' => false, 'message' => '');

        $update_data = array(
            'is_accepted' => 'oui'
        );
        $update = $this->model_news->accepteSubProfiling($id, $update_data);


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
        $update = $this->model_news->refuseSub($id, $update_data);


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
    public function refuseSubProfiling($id)
    {
        $validator = array('success' => false, 'message' => '');

        $update_data = array(
            'is_accepted' => 'non'
        );
        $update = $this->model_news->refuseSubProfiling($id, $update_data);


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

    public function fetchDataInscrits()
    {
        $moduleData = $this->model_news->fetchDataCompetitons();
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {

            $info = '
               <div style="justify-content: center !important; display: flex;" class="actions">
                <button type="button" class="btn btn-sm btn-primary action-button" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                </button>
               </div>
            ';

            $subscribersAccepted = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersAcceptedModal" onclick="ViewSubscribersAccepted(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';

            $subscribersRefused = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersRefusedModal" onclick="ViewSubscribersRefused(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';



            $result['data'][$key] = array(

                $value['nom'],
                $subscribersAccepted,
                $subscribersRefused,
                $info


            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchDataInscritsProfiling()
    {
        $moduleData = $this->model_news->fetchDataProfiling();
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {

            $info = '
               <div style="justify-content: center !important; display: flex;" class="actions">
                <button type="button" class="btn btn-sm btn-primary action-button" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                </button>
               </div>
            ';

            $subscribersAccepted = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersAcceptedModal" onclick="ViewSubscribersAccepted(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';

            $subscribersRefused = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersRefusedModal" onclick="ViewSubscribersRefused(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';



            $result['data'][$key] = array(

                $value['nom'],
                $subscribersAccepted,
                $subscribersRefused,
                $info


            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }
    public function fetchDataInscritsDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        $moduleData = $this->model_news->Dept($dept_id);
        $result = array('data' => array());

        foreach ($moduleData as $key => $value) {

            $info = '
               <div style="justify-content: center !important; display: flex;" class="actions">
                <button type="button" class="btn btn-sm btn-primary action-button" data-target="#ViewSubjectModal" onclick="ViewSubject(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                </button>
               </div>
            ';

            $subscribersAccepted = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersAcceptedModal" onclick="ViewSubscribersAccepted(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';

            $subscribersRefused = ' <div style="justify-content: center !important; display: flex;">
                    <button type="button" class="btn btn-sm btn-info action-button" data-target="#ViewSubscribersRefusedModal" onclick="ViewSubscribersRefused(' . $value['id'] . ')" data-toggle="modal"><i class="icofont-eye"></i>
                    </button>
                </div>';



            $result['data'][$key] = array(

                $value['nom'],
                $subscribersAccepted,
                $subscribersRefused,
                $info


            );
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
    }

    public function fetchCompetitionSubscribersAccepted($id)
    {
        $moduleData = $this->model_news->fetchCompetitionSubscribersAccepted($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }
    public function fetchProfilingSubscribersAccepted($id)
    {
        $moduleData = $this->model_news->fetchProfilingSubscribersAccepted($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }

    public function fetchCompetitionSubscribersRefused($id)
    {
        $moduleData = $this->model_news->fetchCompetitionSubscribersRefused($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }
    public function fetchProfilingSubscribersRefused($id)
    {
        $moduleData = $this->model_news->fetchProfilingSubscribersRefused($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moduleData);
    }

    public function ResultCompetition($module_id)
    {
        $certif_result_exist = $this->model_news->getCompResult($module_id);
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
                    $status = $this->model_news->AddResultCompetition($module_id, $upload_data['file_name']);
                } else {
                    $status = $this->model_news->UpdateResultCompetition($module_id, $upload_data['file_name']);
                }

                // Insert into the database

                if ($status['success']) {
                    $validator = ['success' => true, 'messages' => 'Résultat de la compétition soumis avec succès'];
                } else {
                    $validator = ['success' => false, 'messages' => $status['message'] ?? 'Erreur lors de la soumission de résultat'];
                }
            } else {
                // File upload error
                $validator = ['success' => false, 'messages' => $this->upload->display_errors()];
            }
        } else {
            $validator = ['success' => false, 'messages' => 'Veuillez sélectionner un fichier.'];
        }

        // Return JSON response

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    public function fetchCompetitionResultat($page)
    {
        $limit = 10;
        $data = $this->model_news->fetchCompetitionResultat($page, $limit);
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
            $html .= '<a href="' .  base_url('assets/assets/images/' .  $pdf) . '" target="_blank">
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

    public function fetchSalonEmploi()
    {
        $moduleData = $this->model_news->fetchSalonEmploi();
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function fetchSalonEmploiDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $moduleData = $this->model_news->fetchSalonEmploiDept($dept_id);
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function get_salon_emploi($id)
    {
        $news = $this->model_news->get_salon_emploi($id);
        echo json_encode($news);
    }

    public function removeSalonEmploi($id)
    {
        $is_deleted = $this->model_news->removeSalonEmploi($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }

    public function update_salon_emploi($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        // Utilisez la bibliothèque de validation CodeIgniter pour valider les données
        $this->form_validation->set_rules('edit_titre_fr', 'Titre', 'required');
        $this->form_validation->set_rules('edit_content_fr', 'Titre', 'regex_match[#^[a-zA-ZÀ-ÖØ-öø-ÿ0-9_\.\'\-@:/,;!?\(\)\[\]\&\%\$\#\"\s\n\r]+$#]');
        // Ajoutez des règles de validation pour les autres champs si nécessaire

        if ($this->form_validation->run()) {
            $update_data = array(
                'titre' => $this->input->post('edit_titre_fr'),
                // 'titre-en' => $this->input->post('edit_titre_en'),
                'content' => $this->input->post('edit_content_fr'),
                // 'content-en' => $this->input->post('edit_titre_en'),


                //'Auteur2' => $this->input->post('edit_Auteur2'),
                // 'type' => $this->input->post('edit_typeselect'),
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['edit_image']['name'])) {
                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données
                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload
                $upload_path = './assets/assets/images';
                $config['allowed_types'] = 'png|jpg|jpeg';
                $config['upload_path'] = $upload_path;
                $config['max_size'] = 2048; // Taille maximale du fichier en kilo-octets

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('edit_image')) {
                    $upload_data = $this->upload->data();
                    $update_data['image'] = $upload_data['file_name'];
                } else {
                    $validator['message'] = $this->upload->display_errors();
                    echo json_encode($validator);
                    return;
                }
            }

            // Effectuez la mise à jour dans le modèle
            $update_result = $this->model_news->update_salon_emploi($module_id, $update_data);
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

    public function add_salon_emploi()
    {
        $adder_id = $this->session->userdata['logged']['id'];
        $soumissionFile = $_FILES['image'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);

        $validator = array('success' => false, 'message' => array());
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu En Français', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');


        if ($this->form_validation->run()) {
            $insert_data = array(
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),

            );

            // Upload the file
            if ($this->upload->do_upload('image')) {
                $insert_data['image'] = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }

            // Call the model to save the data in the database
            $success = $this->model_news->add_salon_emploi($insert_data);

            if ($success) {
                $validator = array(
                    'success' => true,
                    'message' => 'Ajouté avec succès',
                    //'redirect' => site_url('list_soumission'),
                );
            } else {
                $validator = array('success' => false, 'message' => 'Échec de l\'ajout');
            }
        } else {
            $validator = array('success' => false, 'message' => validation_errors());
        }


        // Encode the response as JSON
        header('Content-Type: application/json');
        echo json_encode($validator);
    }
    public function add_salon_emploi_dept()
    {
        // Existing validation and file upload checks
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        // Validation rules
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu En Français', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');

        $response = ['success' => false, 'message' => ''];

        if ($this->form_validation->run()) {
            // Check file upload
            var_dump($_FILES["image"]);
            $soumissionFile = $_FILES['image'];
            if (empty($soumissionFile['name'])) {
                $response = [
                    'success' => false,
                    'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.'
                ];
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // File upload configuration
            $config = [
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 240000,
                'encrypt_name' => true // Generates a random encrypted filename
            ];
            $this->load->library('upload', $config);

            // Prepare insert data
            $insert_data = [
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),
                'etab_id' => $dept_id
            ];

            // Upload file
            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $insert_data['image'] = $upload_data['file_name'];

                // Save to database
                $success = $this->model_news->add_salon_emploi($insert_data);

                if ($success) {
                    $response = [
                        'success' => true,
                        'message' => 'Ajouté avec succès'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Échec de l\'ajout'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => $this->upload->display_errors()
                ];
            }
        } else {
            // Validation errors
            $response = [
                'success' => false,
                'message' => validation_errors()
            ];
        }

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function getSalonEmploi($id)
    {
        $validator = array();
        $news = $this->model_news->getSalonEmploi($id);
        if ($news) {
            $validator['data'] = $news;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'Salon d\'emploi n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    public function fetchDataSalonEmploiFront($page)
    {
        $limit = 10;
        $etab_id = $this->session->userdata('etab_id');

        if (isset($etab_id)) {
            $data = $this->model_news->fetchDataSalonEmploiFrontDept($page, $limit, $etab_id);
        } else {
            $data = $this->model_news->fetchDataSalonEmploiFront($page, $limit);
        }

        $result = $data['data'];
        $lang = $this->session->userdata('lang');
        $html = '';

        foreach ($result as $r) {
            // Description
            $desc = $lang == 'en' ? substr(strip_tags($r['content-en'] ?? ''), 0, 200) : substr(strip_tags($r['content'] ?? ''), 0, 200);
            $desc = (strlen($desc) > 200) ? substr($desc, 0, 197) . '...' : $desc;

            // Image & title
            $image = base_url('assets/assets/images/' . $r['image']);
            $title = $lang == 'en' ? ($r['titre-en'] ?? '') : ($r['titre'] ?? '');

            // Offres pour ce salon
            $offres = $this->model_news->getOffresBySalon($r['id']);
            $offres_html = '';
            if (!empty($offres)) {
                $offres_html .= '<ul class="offres__list">';
                foreach ($offres as $offre) {
                    // $offres_html .= '<li><a href="' . base_url('offre/view/' . $offre['id']) . '">' . htmlspecialchars($offre['titre']) . '</a></li>';
                    $offres_html .= '<li>
    <a href="' . base_url('offre/view/' . $offre['id']) . '">' . htmlspecialchars($offre['titre']) . '</a>
    <small class="text-muted ms-2">(Publié le ' . date('d/m/Y', strtotime($offre['date_publication'])) . ')</small>
</li>';
                }
                $offres_html .= '</ul>';
            } else {
                $offres_html .= '<p>Aucune offre pour ce salon</p>';
            }

            // Construction HTML
            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';
            $html .= '<div class="blogarae__img__2" id="content">';
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . htmlspecialchars($title) . '</a></h3>';
            $html .= '</div>';
            $html .= '<div class="blogarea__paragraph"><p>' . $desc . '</p></div>';

            $html .= '<div class="blogarea__button__2">';
            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">
                    VOIR PLUS <i class="icofont-double-right"></i>
                  </button>';
            $html .= '<a href="' . base_url('offresSalon?idsalon=' . $r['id']) . '" 
          target="_blank"
          class="btn btn-primary btn-sm"
          style="background-color: transparent; color: blue; border: 1px solid blue; float: right;">
          VOIR TOUTES LES OFFRES <i class="icofont-double-right"></i>
        </a>';

            $html .= '</div>'; // blogarea__button__2
            $html .= '</div>'; // blogarea__text__wraper__2
            $html .= '</div>'; // blog__content__wraper__2
        }

        // Retour JSON
        echo json_encode([
            'html' => $html,
            'numberOfPages' => $data['numberOfPages'],
            'currentPage' => $data['page']
        ]);
    }


    public function fetchDataJourneeCarriere()
    {
        $moduleData = $this->model_news->fetchDataJourneeCarriere();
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function fetchDataJourneeCarriereDept()
    {
        $dept_id = $this->session->userdata()['logged']['etab_id'];
        $moduleData = $this->model_news->fetchDataJourneeCarriereDept($dept_id);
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
                </div>
            ';



            $result['data'][$key] = array(
                $value['id'],
                //$nom . ' ' . $prenom,
                $value['titre'],
                $button


            );
        }
        echo json_encode($result);
    }
    public function get_journee_carriere($id)
    {
        $news = $this->model_news->get_journee_carriere($id);
        echo json_encode($news);
    }

    public function removeJourneeCarriere($id)
    {
        $is_deleted = $this->model_news->removeJourneeCarriere($id);

        if ($is_deleted) {
            echo json_encode(['success' => true, 'messages' => 'supprimé avec success']);
        } else {
            echo json_encode(['success' => false, 'messages' => 'probleme de supprission']);
        }
    }

    public function update_journee_carriere($module_id)
    {

        $validator = array('success' => false, 'message' => '');

        // Utilisez la bibliothèque de validation CodeIgniter pour valider les données
        $this->form_validation->set_rules('edit_titre_fr', 'Titre', 'required');
        $this->form_validation->set_rules('edit_content_fr', 'Titre', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        // Ajoutez des règles de validation pour les autres champs si nécessaire

        if ($this->form_validation->run()) {
            $update_data = array(
                'titre' => $this->input->post('edit_titre_fr'),
                // 'titre-en' => $this->input->post('edit_titre_en'),
                'content' => $this->input->post('edit_content_fr'),
                // 'content-en' => $this->input->post('edit_titre_en'),


                //'Auteur2' => $this->input->post('edit_Auteur2'),
                // 'type' => $this->input->post('edit_typeselect'),
            );

            // Gérez le fichier de soumission s'il est présent dans la requête
            if (!empty($_FILES['edit_image']['name'])) {
                // Gérez l'upload du fichier ici et mettez à jour le chemin dans la base de données
                // Assurez-vous de vérifier la sécurité et le type de fichier pendant l'upload
                $upload_path = './assets/assets/images';
                $config['allowed_types'] = 'png|jpg|jpeg';
                $config['upload_path'] = $upload_path;
                $config['max_size'] = 2048; // Taille maximale du fichier en kilo-octets

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('edit_image')) {
                    $upload_data = $this->upload->data();
                    $update_data['image'] = $upload_data['file_name'];
                } else {
                    $validator['message'] = $this->upload->display_errors();
                    echo json_encode($validator);
                    return;
                }
            }

            // Effectuez la mise à jour dans le modèle
            $update_result = $this->model_news->update_journee_carriere($module_id, $update_data);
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

    public function add_journee_carriere()
    {
        $adder_id = $this->session->userdata['logged']['id'];
        $soumissionFile = $_FILES['image'];
        if (empty($soumissionFile['name'])) {
            $validator = array('success' => false, 'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.');
            echo json_encode($validator);
            return;
        }
        $bind = array(
            'upload_path' => './assets/assets/images',
            'allowed_types' => 'png|jpg|jpeg',
            'max_size' => 240000
        );
        $this->load->library("upload", $bind);

        $validator = array('success' => false, 'message' => array());
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu En Français', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');
        if ($this->form_validation->run()) {
            $insert_data = array(
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                // 'content-en' => $this->input->post('content-en'),
                'publie' => true,
                // 'titre-en' => $this->input->post('titre-en'),
                'created_at' => date("Y-m-d"),

            );

            // Upload the file
            if ($this->upload->do_upload('image')) {
                $insert_data['image'] = $this->upload->data('file_name');
            } else {
                $validator = array('success' => false, 'message' => $this->upload->display_errors());
                echo json_encode($validator);
                return;
            }

            // Call the model to save the data in the database
            $success = $this->model_news->add_journee_carriere($insert_data);

            if ($success) {
                $validator = array(
                    'success' => true,
                    'message' => 'Ajouté avec succès',
                    //'redirect' => site_url('list_soumission'),
                );
            } else {
                $validator = array('success' => false, 'message' => 'Échec de l\'ajout');
            }
        } else {
            $validator = array('success' => false, 'message' => validation_errors());
        }


        // Encode the response as JSON
        header('Content-Type: application/json');
        echo json_encode($validator);
    }
    public function add_journee_carriere_dept()
    {
        // Existing validation and file upload checks
        $dept_id = $this->session->userdata()['logged']['etab_id'];

        // Validation rules
        $this->form_validation->set_rules('titre-fr', 'Titre En Français', 'regex_match[/^[a-zA-ZÀ-ÿ0-9\s!,?@:;.*()"\'\/]+$/u]');
        $this->form_validation->set_rules('content-fr', 'Contenu En Français', 'regex_match[#^[\p{L}\p{N}\p{P}\p{S}\p{Z}\r\n]+$#u]');

        $response = ['success' => false, 'message' => ''];

        if ($this->form_validation->run()) {
            // Check file upload
            var_dump($_FILES["image"]);
            $soumissionFile = $_FILES['image'];
            if (empty($soumissionFile['name'])) {
                $response = [
                    'success' => false,
                    'message' => 'Vous n\'avez pas sélectionné de fichier à télécharger.'
                ];
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // File upload configuration
            $config = [
                'upload_path' => './assets/assets/images',
                'allowed_types' => 'png|jpg|jpeg',
                'max_size' => 240000,
                'encrypt_name' => true // Generates a random encrypted filename
            ];
            $this->load->library('upload', $config);

            // Prepare insert data
            $insert_data = [
                'content' => $this->input->post('content-fr'),
                'titre' => $this->input->post('titre-fr'),
                'publie' => true,
                'created_at' => date("Y-m-d"),
                'etab_id' => $dept_id
            ];

            // Upload file
            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $insert_data['image'] = $upload_data['file_name'];

                // Save to database
                $success = $this->model_news->add_journee_carriere($insert_data);

                if ($success) {
                    $response = [
                        'success' => true,
                        'message' => 'Ajouté avec succès'
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Échec de l\'ajout'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => $this->upload->display_errors()
                ];
            }
        } else {
            // Validation errors
            $response = [
                'success' => false,
                'message' => validation_errors()
            ];
        }

        // Send JSON response
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function getJourneeCarriere($id)
    {
        $validator = array();
        $news = $this->model_news->getJourneeCarriere($id);
        if ($news) {
            $validator['data'] = $news;
            $validator['success'] = true;
        } else {
            $validator['message'] = 'Salon d\'emploi n\'existe pas';
            $validator['success'] = false;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($validator);
    }
    public function fetchDataJourneeCarriereFront($page)
    {
        $limit = 10;
        $etab_id = $this->session->userdata('etab_id');
        if (isset($etab_id)) {
            $data = $this->model_news->fetchDataJourneeCarriereFrontDept($page, $limit, $etab_id);
        } else {
            $data = $this->model_news->fetchDataJourneeCarriereFront($page, $limit);
        }

        $result = $data['data'];
        $lang = $this->session->userdata('lang');
        $html = '';




        foreach ($result as $r) {
            // Determine description based on language and strip HTML tags
            $desc = $lang == 'en' ?
                substr(strip_tags($r['content-en']), 0, 200) :
                substr(strip_tags($r['content'] ?? ''), 0, 200);
            $desc = (strlen($desc) > 200) ? substr($desc, 0, 197) . '...' : $desc;

            $image = base_url('assets/assets/images/' . $r['image']); // Assume this holds the image path
            $title = $lang == 'en' ? $r['titre-en'] : $r['titre'];
            // Offres pour ce salon
            $offres = $this->model_news->getOffresByJourneeCarriere($r['id']);
            $offres_html = '';
            if (!empty($offres)) {
                $offres_html .= '<ul class="offres__list">';
                foreach ($offres as $offre) {
                    $offres_html .= '<li>
    <a href="' . base_url('offre/view/' . $offre['id']) . '">' . htmlspecialchars($offre['titre']) . '</a>
    <small class="text-muted ms-2">(Publié le ' . date('d/m/Y', strtotime($offre['date_publication'])) . ')</small>
</li>';
                }
                $offres_html .= '</ul>';
            } else {
                $offres_html .= '<p>Aucune offre pour ce Journee</p>';
            }

            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';
            $html .= '<div class="blogarae__img__2" id="content">';
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
            $html .= '</div>';
            $html .= '<div class="blogarea__paragraph">';
            $html .= '<p>' . $desc . '</p>';
            $html .= '</div>';

            $html .= '<div class="blogarea__button__2">';
            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">
                        VOIR PLUS <i class="icofont-double-right"></i>
                    </button>';
            $html .= '<a href="' . base_url('offresJourneeCar?idjourneeCar=' . $r['id']) . '" 
          target="_blank"
          class="btn btn-primary btn-sm"
          style="background-color: transparent; color: blue; border: 1px solid blue; float: right;">
          VOIR TOUTES LES OFFRES <i class="icofont-double-right"></i>
        </a>';
            $html .= '</div>'; // Close blogarea__button__2
            $html .= '</div>'; // Close blogarea__text__wraper__2
            $html .= '</div>'; // Close blog__content__wraper__2
        }

        // Send the response as JSON
        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    public function fetchDataNewsStrFront($page)
    {
        $limit = 10;

        $data = $this->model_news->fetchDataNewsStrFront($page, $limit);


        $result = $data['data'];
        $lang = $this->session->userdata('lang');
        $html = '';

        foreach ($result as $r) {
            // Determine description based on language and strip HTML tags
            $desc = $lang == 'en' ?
                substr(strip_tags($r['content-en']), 0, 200) :
                substr(strip_tags($r['content'] ?? ''), 0, 200);
            $desc = (strlen($desc) > 200) ? substr($desc, 0, 197) . '...' : $desc;

            $image = base_url('assets/assets/images/' . $r['image']); // Assume this holds the image path
            $title = $lang == 'en' ? $r['titre-en'] : $r['titre'];

            $html .= '<div class="blog__content__wraper__2" data-aos="fade-up">';
            $html .= '<div class="blogarae__img__2" id="content">';
            $html .= '<img loading="lazy" src="' . $image . '" alt="blog">';
            $html .= '</div>';
            $html .= '<div class="blogarea__text__wraper__2">';
            $html .= '<div class="blogarea__heading__2">';
            $html .= '<h3><a href="javascript:void(0)" onclick="readMore(' . $r['id'] . ')">' . $title . '</a></h3>';
            $html .= '</div>';
            $html .= '<div class="blogarea__paragraph">';
            $html .= '<p>' . $desc . '</p>';
            $html .= '</div>';
            $html .= '<div class="blogarea__button__2">';
            $html .= '<button onclick="readMore(' . $r['id'] . ')" style="color:blue; background-color: transparent; border: 1px solid transparent;">
                        VOIR PLUS <i class="icofont-double-right"></i>
                    </button>';
            $html .= '</div>'; // Close blogarea__button__2
            $html .= '</div>'; // Close blogarea__text__wraper__2
            $html .= '</div>'; // Close blog__content__wraper__2
        }

        // Send the response as JSON
        echo json_encode(['html' => $html, 'numberOfPages' => $data['numberOfPages'], 'currentPage' => $data['page']]);
    }

    private function sendMailEventToAdministration($nom, $email, $event_id)
    {
        $event_info = $this->db->where('id', $event_id)->get('evenement')->row_array();
        $email_administration = "4c.univ.sousse@gmail.com";

        $base_url = base_url();
        $this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
        $this->email->from('no-reply@uso.tn', '4CUSo');
        $this->email->to($email_administration);
        $this->email->subject('Inscription à un événement');

        // Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
        $this->email->message(
            "<html>
                <body style='font-family: Arial, sans-serif; background-color:#f5f5f5; padding:20px;'>
                
                    <div style='max-width:600px; margin:0 auto; background:white; padding:25px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                        
                        <h2 style='text-align:center; color:#333; margin-bottom:25px;'>
                            Nouvelle Demande d'Inscription à un événement
                        </h2>

                        <p style='font-size:16px; color:#444;'>
                            Bonjour,
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            Un étudiant vient de soumettre une demande d'inscription à l'événement' :
                        </p>

                        <div style='background:#f0f4ff; padding:15px; border-left:4px solid #007bff; margin:20px 0; border-radius:5px;'>
                            <p style='margin:0; font-size:16px;'>
                                <b>Intitulé de l'événement :</b> " . htmlspecialchars($event_info['nom']) . "<br>
                                <b>ID de l'événement :</b> $event_id
                            </p>
                        </div>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            <b>Informations de l'étudiant :</b><br>
                            • <b>Nom et prénom :</b> " . $nom . "<br>
                            • <b>Email :</b> " . $email . "
                        </p>

                        <p style='text-align:center; margin:30px 0;'>
                            <a href='$base_url' 
                                style='background:#007bff; color:white; padding:12px 20px; 
                                border-radius:5px; text-decoration:none; font-size:16px; display:inline-block;'>
                                Accéder à la plateforme 4CUSo
                            </a>
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.5;'>
                            Cordialement,<br>
                            <b>Équipe 4CUSo</b>
                        </p>

                    </div>

                </body>
            </html>"
        );




        return $this->email->send();
    }

    private function sendMailCompetitionToAdministration($nom, $email, $id_competition)
    {
        $competition_info = $this->db->where('id', $id_competition)->get('competition')->row_array();
        $email_administration = "4c.univ.sousse@gmail.com";

        $base_url = base_url();
        $this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
        $this->email->from('no-reply@uso.tn', '4CUSo');
        $this->email->to($email_administration);
        $this->email->subject('Inscription à une compétition');

        // Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
        $this->email->message(
            "<html>
                <body style='font-family: Arial, sans-serif; background-color:#f5f5f5; padding:20px;'>
                
                    <div style='max-width:600px; margin:0 auto; background:white; padding:25px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                        
                        <h2 style='text-align:center; color:#333; margin-bottom:25px;'>
                            Nouvelle Demande d'Inscription à une compétition
                        </h2>

                        <p style='font-size:16px; color:#444;'>
                            Bonjour,
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            Un étudiant vient de soumettre une demande d'inscription à la compétition :
                        </p>

                        <div style='background:#f0f4ff; padding:15px; border-left:4px solid #007bff; margin:20px 0; border-radius:5px;'>
                            <p style='margin:0; font-size:16px;'>
                                <b>Intitulé de l'événement :</b> " . htmlspecialchars($competition_info['nom']) . "<br>
                                <b>ID de l'événement :</b> $id_competition
                            </p>
                        </div>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            <b>Informations de l'étudiant :</b><br>
                            • <b>Nom et prénom :</b> " . $nom . "<br>
                            • <b>Email :</b> " . $email . "
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6; margin-top:25px;'>
                            La demande est en attente de validation.  
                            Vous pouvez consulter et gérer cette inscription depuis votre espace administrateur.
                        </p>

                        <p style='text-align:center; margin:30px 0;'>
                            <a href='$base_url' 
                                style='background:#007bff; color:white; padding:12px 20px; 
                                border-radius:5px; text-decoration:none; font-size:16px; display:inline-block;'>
                                Accéder à la plateforme 4CUSo
                            </a>
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.5;'>
                            Cordialement,<br>
                            <b>Équipe 4CUSo</b>
                        </p>

                    </div>

                </body>
            </html>"
        );




        return $this->email->send();
    }

     private function sendMailProfilingToAdministration($nom, $email, $id_profiling)
    {
        $profiling_info = $this->db->where('id', $id_profiling)->get('profiling')->row_array();
        $email_administration = "4c.univ.sousse@gmail.com";

        $base_url = base_url();
        $this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
        $this->email->from('no-reply@uso.tn', '4CUSo');
        $this->email->to($email_administration);
        $this->email->subject('Inscription au profiling');

        // Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
        $this->email->message(
            "<html>
                <body style='font-family: Arial, sans-serif; background-color:#f5f5f5; padding:20px;'>
                
                    <div style='max-width:600px; margin:0 auto; background:white; padding:25px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                        
                        <h2 style='text-align:center; color:#333; margin-bottom:25px;'>
                            Nouvelle Demande d'Inscription au profiling
                        </h2>

                        <p style='font-size:16px; color:#444;'>
                            Bonjour,
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            Un étudiant vient de soumettre une demande d'inscription au profiling :
                        </p>

                        <div style='background:#f0f4ff; padding:15px; border-left:4px solid #007bff; margin:20px 0; border-radius:5px;'>
                            <p style='margin:0; font-size:16px;'>
                                <b>Intitulé du profiling :</b> " . htmlspecialchars($profiling_info['nom']) . "<br>
                                <b>ID du profiling :</b> $id_profiling
                            </p>
                        </div>

                        <p style='font-size:16px; color:#444; line-height:1.6;'>
                            <b>Informations de l'étudiant :</b><br>
                            • <b>Nom et prénom :</b> " . $nom . "<br>
                            • <b>Email :</b> " . $email . "
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.6; margin-top:25px;'>
                            La demande est en attente de validation.  
                            Vous pouvez consulter et gérer cette inscription depuis votre espace administrateur.
                        </p>

                        <p style='text-align:center; margin:30px 0;'>
                            <a href='$base_url' 
                                style='background:#007bff; color:white; padding:12px 20px; 
                                border-radius:5px; text-decoration:none; font-size:16px; display:inline-block;'>
                                Accéder à la plateforme 4CUSo
                            </a>
                        </p>

                        <p style='font-size:16px; color:#444; line-height:1.5;'>
                            Cordialement,<br>
                            <b>Équipe 4CUSo</b>
                        </p>

                    </div>

                </body>
            </html>"
        );




        return $this->email->send();
    }
}
