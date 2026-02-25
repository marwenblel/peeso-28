<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<div class="col-xl-9 col-lg-9 col-md-12">
    <div class="dashboard__content__wraper">
        <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
            <h4>Ajout Événement</h4>
        </div>

        
        <hr class="mt-40"> 
        <div class="col-xl-12">
        <form class="form-horizontal" enctype="multipart/form-data" id="addEventForm">
            <div class="row">
                <div class="col-xl-12">
                    <div class="contact__input__wraper">
                        <input type="text" id="nom" name="nom" placeholder="Titre de l'événement">
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="contact__input__wraper">
                        <label class="form-control-label" for="real-file">Photo de l'événement: </label>
                        <div style="
                            border: 0.1px solid #dddddd;
                            margin: 0 0 30px 0;
                            border-radius: 5px;
                            padding: 20px;
                        ">
                            <div class="course-thumbnail-upload-area">
                                <div class="thumbnail-area" style="height:100px">
                                    <img id="compétiton-photo" style="max-height:100%" src="<?= base_url()."public/new/images/dashboard/05.png" ?>" alt="photo">
                                </div>
                                <div class="information">
                                    <span>Size: 700 X 430 Pixels</span> <br>
                                    <span>File Support: PNG, JPG, JPEG</span>
                                    <div class="input-file-type-btn">
                                        <input type="file" id="real-file" name="photo" hidden />
                                        <button type="button" class="btn btn-primary" id="custom-button">Choisir Un Fichier</button>
                                        <span id="custom-text">Aucun fichier choisi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="contact__input__wraper">
                        <input type="date" id="date_debut" name="date_debut">
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="contact__input__wraper">
                        <input type="date" id="date_fin" name="date_fin">
                    </div>
                </div>
                <div class="col-xl-12" style="margin-bottom:20px;">
                    <label class="form-control-label" for="description">Description : </label>
                    <div class="contact__input__wraper">
                        <textarea name="description" id="description" cols="30" rows="10" placeholder="Description de l'événement"></textarea>
                    </div>
                    <div class="form__check">
                        <input id="lien_evenement" type="checkbox" name="lien_evenement" value="">
                        <label for="lien_evenement">Avec Lien ?</label>
                    </div>
                    <div id="lien_evenement_container" style="display: none;">
                        <input id="lien_evenement_input" name="lien_evenement_input" type="text" placeholder="  Entrez Votre Lien " style="width: -webkit-fill-available;"/>
                    </div>
                </div>
            </div>
            <div id="messageContainer" class="messages"></div>
            <center>
                <button type="submit" class="btn btn-primary">Soumettre</button>
            </center>
        </form>


        </div>
    </div>
</div>
<!-- Include the Quill library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
document.getElementById("lien_evenement").addEventListener('change',e => {
    const checkInput = document.querySelector('#lien_evenement');
    const inputContainer = document.getElementById('lien_evenement_container');

    if (checkInput.checked) {
        $(inputContainer).css('display', 'block');
    } else {
        $(inputContainer).css('display', 'none');
    }
});
document.getElementById("addEventForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the default form submission

    const addEventForm = document.getElementById("addEventForm");
    const formData = new FormData(this); // Gather form data, including the file

    // Make an AJAX request using jQuery
    $.ajax({
        url: '<?= base_url() ?>news/createEvenementDept', // Your endpoint to handle the request
        type: 'POST',
        data: formData,
        contentType: false,  // Don't set content type for FormData
        processData: false,  // Don't process the data
        success: function(response) {
            afficherMessage(response.success, response.message);
            if (response.success) {
                addEventForm.reset(); // Reset the form
                // Optional: Redirect or handle success (e.g., reload part of the page)
                console.log("Success:", response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur:', error);
            afficherMessage(false, 'Une erreur s\'est produite lors de la soumission.');
        }
    });
});

// Function to display messages
function afficherMessage(success, message) {
    const messageContainer = document.getElementById("messageContainer");
    const messageDiv = document.createElement('div');
    messageDiv.className = success ? 'alert alert-success' : 'alert alert-danger';
    messageDiv.textContent = message;
    messageContainer.innerHTML = ''; // Clear previous messages
    messageContainer.appendChild(messageDiv);

    // Optional: Auto-hide the message after 5 seconds
    if (success) {
        setTimeout(() => {
            messageContainer.innerHTML = '';
        }, 5000);
    }
}

document.addEventListener("DOMContentLoaded", function () {
        const realFileInput = document.getElementById("real-file");
        const customButton = document.getElementById("custom-button");
        const customText = document.getElementById("custom-text");

        // Open file input when custom button is clicked
        customButton.addEventListener("click", function () {
            realFileInput.click();
        });

        // Update the text when a file is selected
        realFileInput.addEventListener("change", function () {
            if (realFileInput.files.length > 0) {
                customText.textContent = realFileInput.files[0].name; // Show the selected file name
            } else {
                customText.textContent = "Aucun fichier choisi";
            }
        });
    });
</script>
    