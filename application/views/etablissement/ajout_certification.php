<div class="col-xl-9 col-lg-9 col-md-12">
    <div class="dashboard__content__wraper">
        <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
            <h4>Ajouter Certification</h4>
        </div>


        <hr class="mt-40">
        <div class="col-xl-12">
            <form class="form-horizontal" enctype="multipart/form-data" method="post" id="AddCertificaiton">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="contact__input__wraper">
                            <input type="text" name="nom" id="nom" placeholder="Nom Certification">
                        </div>
                    </div>
                    <div class="col-xl-12"> 

                        <div class="contact__input__wraper">
                            <label class="form-control-label" for="real-file">Photo de la Certification: </label>
                            <div style="
                                border: 0.1px solid #dddddd;
                                margin: 0 0 30px 0;
                                border-radius: 5px;
                                padding: 20px;
                            ">
                                <div class="course-thumbnail-upload-area">
                                    <div class="thumbnail-area" style="height:100px">
                                        <img id="compétiton-photo" style="max-height:100%" src="<?= base_url() . "public/new/images/dashboard/05.png" ?>" alt="appel">
                                    </div>
                                    <div class="information">
                                        <span>Size: 700 X 430 Pixels</span>
                                        <span>File Support: Pdf, docx, doc</span>
                                        <div class="input-file-type-btn">
                                            <input type="file" id="real-file" name="photo" hidden />
                                            <button type="button" class="btn btn-primary" id="custom-button">Choisir Un Fichier</button>
                                            <span id="custom-text">Aucun fichier choisit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact__input__wraper">
                            <label class="form-control-label" for="date_debut">Date début: </label>
                            <input type="date" name="date_debut" id="date_debut">
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact__input__wraper">
                            <label class="form-control-label" for="date_fin">Date fin: </label>
                            <input type="date" name="date_fin" id="date_fin">
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="contact__input__wraper">
                            <textarea name="description" id="description" cols="30" rows="10" placeholder="Entrez votre description de la compétition ici"></textarea>
                        </div>
                    </div>
                </div>
                <div class="messages"></div>
                <center>
                    <button type="submit" class="btn btn-primary">Soumettre</button>
                </center>
            </form>
        </div>
    </div>
</div>
<script>
        document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('AddCertificaiton');
        const messageContainer = document.querySelector('.messages');

        // Function to display messages
        function afficherMessage(success, message) {
            const messageDiv = document.createElement('div');
            messageDiv.className = success ? 'alert alert-success' : 'alert alert-danger';
            messageDiv.textContent = message;
            messageContainer.innerHTML = ''; // Clear previous messages
            messageContainer.appendChild(messageDiv);
        }
        const realFileInput = document.getElementById("real-file");
        const customButton = document.getElementById("custom-button");
        const customText = document.getElementById("custom-text");

        // Open file input when custom button is clicked
        customButton.addEventListener("click", function() {
            realFileInput.click();
        });

        // Update the text when a file is selected
        realFileInput.addEventListener("change", function() {
            if (realFileInput.files.length > 0) {
                customText.textContent = realFileInput.files[0].name; // Show the selected file name
            } else {
                customText.textContent = "Aucun fichier choisi";
            }
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            // Validate form fields
            const nom = document.getElementById('nom').value.trim();
            const real_file = document.getElementById('real-file').value.trim();
            const date_debut = document.getElementById('date_debut').value;
            const date_fin = document.getElementById('date_fin').value;
            const description = document.getElementById('description').value;


            if (!nom || !real_file || !date_debut || !date_fin || !description ){
                afficherMessage(false, 'Tous les champs sont obligatoires.');
                return;
            }

            // Prepare form data
            const formData = new FormData(form);

            // Send AJAX request
            $.ajax({
                url: 'Certificats/createCertificats',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    if (data.success) {
                        afficherMessage(true, data.message);
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    } else {
                        afficherMessage(false, data.message);
                    }
                },
                error: function () {
                    afficherMessage(false, 'Une erreur s\'est produite lors de la soumission.');
                }
            });
        });
    
    });
    
   
    

   
</script>