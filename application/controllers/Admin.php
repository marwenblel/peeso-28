<?php



defined('BASEPATH') or exit('No direct script access allowed');

error_reporting(0);

class Admin extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('email');
		$this->load->model('model_admin');
		$this->load->database();
	}


	public function updateProfile()
	{
		$this->load->library('session');

		$userId = $this->session->userdata['logged']['id'];
		$response = array('success' => false, 'message' => '');

		$this->form_validation->set_rules('username', 'Username *', 'trim|required|regex_match[/^[a-zA-Z0-9._@-]+$/]');


		if ($this->form_validation->run() === true) {
			// Debugging output
			error_log("Validation successful");

			$update = $this->model_admin->updateProfile($userId);

			// Debugging output
			error_log("Update result: " . json_encode($update));

			$user_data = $this->session->userdata()['logged'];
			$user_data['username'] = htmlspecialchars($this->input->post('username'), ENT_QUOTES, 'UTF-8');
			$user_data['password'] = htmlspecialchars($this->session->userdata()['logged']['password'], ENT_QUOTES, 'UTF-8');
			$user_data['photo'] = htmlspecialchars($this->session->userdata()['logged']['photo'], ENT_QUOTES, 'UTF-8');



			$this->session->set_userdata('logged', $user_data);
			if ($update) {
				$response['success'] = $userId;
				$response['message'] = "Modifié avec succès";
			} else {
				$response['message'] = "Erreur lors de la mise à jour du profil.";
			}
		} else {
			$response['message'] = "Erreurs de validation.";
			$response['errors'] = array(
				'username' => form_error('username'),
			);
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}


	public function changePhoto($userId = null, $photo = null)
	{
		$userId = $_SESSION['logged']['id'];

		if ($userId) {
			if ($_FILES['photo']['name']) {
				$upload_config = array(
					'upload_path' => './assets/assets/images',
					'allowed_types' => 'png|jpg|jpeg',
					'max_size' => 4000
				);

				$this->load->library("upload", $upload_config);

				if ($this->upload->do_upload('photo')) {
					$upload_data = $this->upload->data();
					$photo = $upload_data['file_name'];

					// Resize the uploaded image to the desired dimensions
					$this->resizeImage($photo, 200, 200); // Adjust dimensions as needed

					// Now, update the user's photo in the database
					$status = $this->model_admin->changePhoto($userId, $photo);

					if ($status) {
						$response['success'] = true;
						$response['message'] = "Modifié avec succès";
						$_SESSION['user_photo'] = base_url('assets/assets/images/' . $res[0]->photo);
						echo json_encode($response);
					} else {
						$response['success'] = false;
						$response['message'] = "Erreur lors de la mise à jour de la photo.";
						echo json_encode($response);
					}
				} else {
					$response['message'] = 'Erreur lors du téléchargement de la photo : ' . $this->upload->display_errors();
				}
			}
		}
		$_SESSION['user_photo'] = base_url('assets/assets/images/' . $photo);

		header('Content-Type: application/json');
		echo json_encode($response);
	}

	public function changePassword()
	{


		$user_id = $this->session->userdata['logged']['id'];


		// $this->form_validation->set_rules('old_password', 'Mot de passe actuel', 'required|callback_validate_current_password');
		$this->form_validation->set_rules('newPassword', 'Nouveau mot de passe', 'required|callback_password_complexity');
		$this->form_validation->set_rules('confirmPassword', 'Confirmez le mot de passe', 'required|matches[newPassword]');

		$validator = array(); // Créez un tableau pour stocker les messages de validation

		if ($this->form_validation->run() === true) {

			$update = $this->model_admin->changePassword($user_id);

			if ($update) {
				$this->session->userdata['logged']['password'] = $this->input->post('newPassword');
				$validator['success'] = true;
				$validator['messages'] = "Modifié avec succès";
			} else {
				$validator['success'] = false;
				$validator['messages'] = 'Erreur lors de la modification';
			}
		} else {
			$validator['success'] = false;
			$validator['messages'] = strip_tags(validation_errors());  // Utilisez la fonction validation_errors() pour obtenir les erreurs de validation du formulaire
		}

		echo json_encode($validator);
	}

	public function validate_current_password($password)
	{

		// Check if the password contains any disallowed characters or scripts
		if (preg_match('/[<">]/', $password) || stripos($password, 'script') !== false) {
			$this->form_validation->set_message('validate_current_password', 'Le champ Mot de passe contient des caractères non autorisés.');
			return false;
		}

		$user_id = $this->session->userdata['logged']['id'];
		$stored_password = $this->model_admin->getStoredPassword($user_id);

		if ($password === $stored_password) {
			// Les mots de passe correspondent
			return true;
		} else {
			// Les mots de passe ne correspondent pas
			$this->form_validation->set_message('validate_current_password', 'Le champ Mot de passe actuel est incorrect');
			return false;
		}
	}

	public function password_complexity($password)
	{
		if (strlen($password) < 8) {
			$this->form_validation->set_message('password_complexity', 'Le mot de passe doit contenir au moins 8 caractères.');
			return false;
		}
		if (!preg_match('/[a-z]/', $password)) {
			$this->form_validation->set_message('password_complexity', 'Le mot de passe doit contenir au moins une lettre minuscule.');
			return false;
		}
		if (!preg_match('/[A-Z]/', $password)) {
			$this->form_validation->set_message('password_complexity', 'Le mot de passe doit contenir au moins une majuscule.');
			return false;
		}

		if (!preg_match('/[!@#$%^&*]/', $password)) {
			$this->form_validation->set_message('password_complexity', 'Le mot de passe doit contenir au moins un caractère spécial.');
			return false;
		}
		if (!preg_match('/[1-8]/', $password)) {
			$this->form_validation->set_message('password_complexity', 'Le mot de passe doit contenir au moins un chiffre.');
			return false;
		}

		return true;
	}

	private function resizeImage($filename, $width, $height)
	{
		$config['image_library'] = 'gd2';
		$config['source_image'] = './assets/assets/images/' . $filename;
		$config['maintain_ratio'] = FALSE;
		$config['width'] = $width;
		$config['height'] = $height;

		$this->load->library('image_lib', $config);
		$this->image_lib->resize();
		$this->image_lib->clear();
	}
	public function getUserCreationRequestsForStructureAppuie()
	{
		$structuresAppuies = $this->model_admin->getUserCreationRequestsForStructureAppuie();
		$result = array('data' => array());

		foreach ($structuresAppuies as $key => $value) {

			$validateStudent = '<div>
													   <button class="action-button btn btn-success" onclick="validerCompte(' . $value['user_id'] . ')" href="#">
																								  <i class="icofont-check"></i>   </button></div>	 
																								  ';

			// $deletebutton = ' <div class="actions"> 
			//                 <button type="button" class="btn btn-sm btn-danger action-button" data-toggle="modal" data-target="#removeSubjectModal" onclick="removeSubject(' . $value['id'] . ')"><i class="far fa-trash-alt"></i>
			//                 </button>
			//             </div>';
			// if($value['1er_validation']==0){
			//     $etatButton = '<button class="btn btn-sm btn-danger action-button" disabled style="pointer-events: none; opacity: 1 !important;"><i class="fas fa-close"></i></button>';
			// }
			// else{
			//     $etatButton = '<button class="btn btn-sm btn-success action-button" disabled style="pointer-events: none; opacity: 1 !important;"><i class="fas fa-check"></i></button>';
			// }

			$result['data'][$key] = array(
				$value['nom'],
				$value['type_etablissement'],
				$value['phone'],
				$validateStudent
				// $deletebutton
			);
		} // /froeach

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($result);
	}
	public function validateStructure($userId)
	{
		$validated = $this->model_admin->validateUser($userId);
		if ($validated) {
			$mailSent = $this->StructureValidationMail($userId);
			if ($mailSent) {
				echo json_encode([
					'success' => true,
					'message' => 'Compte Structure d\'appuie validé'
				]);
			} else {
				echo json_encode([
					'success' => false,
					'message' => 'Echec De l`\'envoie  de l\'email'
				]);
			}
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'Echec De l`\'opération veuiller Réeessayer '
			]);
		}
	}
	private function StructureValidationMail($userId)
	{
		$student = $this->model_admin->getStructureapuieByUserId($userId);
		if (!$student) {
			return false;
		} else {
			$email = $student['email'];
			$this->load->library('email');
			$this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
			$this->email->from('4CUSo');
			$this->email->to($email);
			$this->email->subject('Validation Compte Stucture D\'appuie');

			// Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
			$this->email->message(
				"<html><body style='text-align:center;font-family: Arial, sans-serif;'>
				<p style='font-weight:bold;font-size:18px;'>Validation De Compte</p>
				<p>Bonjour " . $student['nom'] . " " . $student['prenom'] . ",</p>
				<p>Votre Demande d'inscription est  acceptée avec succés .</p>
				<p><a href='" . base_url() . "logged'>Cliquez ici pour accéder à la plateforme</a></p>
				</body></html>"
			);

			return $this->email->send();
		}
	}

	public function createStructureAppuie()
	{
		$validator = array('success' => false, 'messages' => array());
		$validate_data = array(
			array(
				'field' => 'nom',
				'label' => 'Nom',
				'rules' => 'required'
			),
			array(
				'field' => 'type_etablissement',
				'label' => 'Type D\'établissement',
				'rules' => 'required'
			),
			array(
				'field' => 'email',
				'label' => 'Email',
				'rules' => 'required'
			),
			array(
				'field' => 'phone',
				'label' => 'Numéro De Téléphone',
				'rules' => 'required'
			),
			array(
				'field' => 'raison_social',
				'label' => 'username',
				'rules' => 'required'
			),
			array(
				'field' => 'password',
				'label' => 'Mot de passe',
				'rules' => 'required|min_length[6]'
			),
			array(
				'field' => 'confirmpassword',
				'label' => 'Confirm Password',
				'rules' => 'required|matches[password]',
				'errors' => array(
					'required' => 'le champ "confirmez le mot de passe" est requis',
					'matches' => 'le champ" confirmez le mot de passe" doit etre le même que le mot de passe'
				)

			)
		);



		$this->form_validation->set_rules($validate_data);


		if ($this->form_validation->run()) {

			$attendance = $this->model_admin->createStructureAppuie([
				'nom' => $this->input->post('nom'),
				'type_etablissement' => $this->input->post('type_etablissement'),
				'email' => $this->input->post('email'),
				'phone' => $this->input->post('phone'),
				'raison_social' => $this->input->post('raison_social'),
			]);
			if ($attendance == true) {
				$validator['success'] = true;
				$validator['message'] = 'Compte ajouté avec succès';


				$mpd = htmlspecialchars($this->input->post('password'), ENT_QUOTES, 'UTF-8');
				$email1 = htmlspecialchars($this->input->post('email'), ENT_QUOTES, 'UTF-8');



				$base_url = base_url('logged');


				$this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
				$this->email->from('no-reply@peeso.tn', '4CUSo');
				$this->email->to($email1);
				$this->email->subject('Inscription compte Structure D\'Appuie');

				// Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
				$this->email->message(
					"<html><body style='text-align:center;font-family: Arial, sans-serif;'>
                    <p style='font-weight:bold;font-size:18px;'>INSCRIPTION</p>
                    <p>Bonjour " . $this->input->post('nom') . ",</p>
                    <p>Votre inscription est enregistrée sur la plateforme 4C.</p>
                    <p>Utilisez le Nom d'Utilisateur et le Mot de Passe ci-dessous pour vous connecter <a href='$base_url'>à la plateforme 4C :</a></p>
                    <p style='font-weight:bold;'>Nom d'Utilisateur : $email1</p>
                    <p style='font-weight:bold;'>Mot de passe : $mpd</p>
                    <p><a href='$base_url'>Cliquez ici pour accéder à la plateforme</a></p>
                    </body></html>"
				);


				if ($this->email->send()) {
					// L'e-mail a été envoyé avec succès
					$validator['message'] = 'Un mail a été envoyé avec succès. Les informations de connexion ont été incluses.';
					$this->sendMailToAdministration($this->input->post('nom', true), $email1, 'Inscription compte Structure D\'Appuie');
				} else {
					// Erreur lors de l'envoi de l'e-mail
					$validator['message'] = 'Erreur lors de l\'envoi du mail.';
				}
			} else {
				$validator['success'] = false;
				$validator['message'] = 'Erreur lors de l\'ajout';
			}
		} else {
			$validator['success'] = false;
			foreach ($_POST as $key => $value) {
				$validator['message'] = form_error($key);
			}
		}

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($validator);
	}
	public function fetchStructureAppuieData()
	{
		$moduleData = $this->model_admin->fetchStructureAppuieData();
		$result = array('data' => array());
		$x = 1;
		foreach ($moduleData as $key => $value) {

			$actionButtons = '    
           <div class="dashboard__button__group">
                                                        <button onclick="updateStructureAppuie(' . $value['id'] . ')"  class="dashboard__small__btn__2" href="#">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Modifier</button>
                    <button onclick="deleteStructureAppuie(' . $value['id'] . ')" class="dashboard__small__btn__2 dashboard__small__btn__3" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Supprimer</button>
                </div>

            ';




			$result['data'][$key] = array(

				$value['nom'],
				$value['type_etablissement'],
				$value['phone'],
				$value['email'],
				$actionButtons
			);
		} // /froeach

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($result);
	}
	public function prepareFormUpdateStructureAppuie($id)
	{
		$this->load->view('admin/gestion_structure/update_structure', [
			'info' => $this->model_admin->prepareUpdateStuctureAppuie($id)
		]);
	}
	public function updateStructureAppuie($id)
	{
		$validator = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules(array(
			array(
				'field' => 'edit_nom',
				'label' => 'Nom',
				'rules' => 'required'
			),
			array(
				'field' => 'edit_type_etablissement',
				'label' => 'Type D\'établissement',
				'rules' => 'required'
			),
			array(
				'field' => 'edit_email',
				'label' => 'Email',
				'rules' => 'required|valid_email'
			),
			array(
				'field' => 'edit_phone',
				'label' => 'Numéro De Téléphone',
				'rules' => 'required|numeric'
			),
			array(
				'field' => 'edit_raison_social',
				'label' => 'Raison Sociale',
				'rules' => 'required'
			),
			array(
				'field' => 'edit_password',
				'label' => 'Mot de passe',
				'rules' => 'required|min_length[6]'
			),
			array(
				'field' => 'edit_confirmpassword',
				'label' => 'Confirmez le mot de passe',
				'rules' => 'required|matches[edit_password]',
				'errors' => array(
					'required' => 'Le champ "Confirmez le mot de passe" est requis',
					'matches' => 'Le champ "Confirmez le mot de passe" doit être le même que le mot de passe'
				)
			)
		));

		if ($this->form_validation->run()) {
			$updateData = array(
				'nom' => $this->input->post('edit_nom'),
				'type_etablissement' => $this->input->post('edit_type_etablissement'),
				'email' => $this->input->post('edit_email'),
				'phone' => $this->input->post('edit_phone'),
				'raison_social' => $this->input->post('edit_raison_social')
			);

			$updateUser = array(
				'username' => $this->input->post('edit_email'),
				'password' => $this->input->post('edit_password'),
			);

			$updated = $this->model_admin->updateStructure($id, $updateData, $updateUser);

			if ($updated) {
				$validator['success'] = true;
				$validator['message'] = 'Compte modifié avec succès';
			} else {
				$validator['success'] = false;
				$validator['message'] = 'Erreur lors de la modification';
			}
		} else {
			$validator['success'] = false;
			$validator['messages'] = $this->form_validation->error_array();
		}

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($validator);
	}


	public function deleteStructureAppuie($id)
	{
		$delete = $this->model_admin->deleteStructureAppuie($id);
		$validator = [
			'success' => $delete ? true : false,
			'message' => $delete ? 'Structure d\'appuie supprimée avec succès' : 'Erreur lors de la suppression'
		];

		// Set JSON header and return the response
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($validator);
	}

	private function sendMailToAdministration($nom, $username, $subject)
	{
		$email_administration = "4c.univ.sousse@gmail.com";
		$base_url = base_url();
		$this->email->set_mailtype('html'); // Définir le type de contenu comme HTML
		$this->email->from('no-reply@uso.tn', '4CUSo');
		$this->email->to($email_administration);
		$this->email->subject($subject);

		// Utilisez des styles CSS pour personnaliser le style d'écriture et centrer le contenu
		$this->email->message(
			"<html>
				<body style='font-family: Arial, sans-serif; background-color:#f5f5f5; padding:20px;'>
				
					<div style='max-width:600px; margin:0 auto; background:white; padding:25px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
						
						<h2 style='text-align:center; color:#333; margin-bottom:20px;'>Nouvelle Inscription</h2>

						<p style='font-size:16px; color:#444;'>
							Bonjour,
						</p>

						<p style='font-size:16px; color:#444; line-height:1.6;'>
							Un nouveau compte <b>Structure d'appui</b> a été créé avec succès.
						</p>

						<p style='font-size:16px; color:#444; line-height:1.6;'>
							• <b>Nom :</b> $nom <br>
							• <b>Nom d'utilisateur :</b> $username
						</p>

						<p style='text-align:center; margin:30px 0;'>
							<a href='$base_url' 
								style='background:#007bff; color:white; padding:12px 20px; 
								border-radius:5px; text-decoration:none; font-size:16px;'>
								Accéder à la plateforme
							</a>
						</p>

						<p style='font-size:16px; color:#444; line-height:1.5;'>
							Cordialement,<br>
							<b>4CUSo</b>
						</p>

					</div>

				</body>
			</html>"
		);



		return $this->email->send();
	}
}
