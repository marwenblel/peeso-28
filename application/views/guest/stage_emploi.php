<?php
$etab_id = $this->session->userdata('etab_id');

if (isset($etab_id)) {
    $offres = $this->model_emploi_stage->getAllOffresDept($etab_id);
} else {
    $offres = $this->model_emploi_stage->getAllOffres();
}
?>
<style>
    .card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin: 15px 0;
        overflow: hidden;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card-body {
        padding: 20px;
        text-align: center;
    }

    .card-title {
        font-size: 1.5em;
        margin-bottom: 10px;
    }

    .card-text {
        color: #555;
        margin-bottom: 15px;
    }

    .btn {
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #0056b3;
    }

    .shape__icon__2 .shape__icon__img__5 {
        bottom: 45%;
        right: 5%;
    }
</style>
<!-- theme fixed shadow -->
<div>
    <div class="theme__shadow__circle"></div>
    <div class="theme__shadow__circle shadow__right"></div>
</div>
<!-- theme fixed shadow -->
<!-- breadcrumbarea__section__start -->

<div class="breadcrumbarea">

    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Offres Stage & Emploi & PFE</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?= base_url() ?>">Home</a></li>
                            <li>Offres Stage & Emploi & PFE</li>
                        </ul>
                    </div>
                </div>



            </div>
        </div>
    </div>

    <div class="shape__icon__2">
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__1" src="<?= base_url() ?>public/new/img/herobanner/Logo_4CUSo.png"height="100" width="120" alt="photo"> -->
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__2" src="<?= base_url() ?>public/new/img/herobanner/herobanner__2.png" alt="photo"> -->
        <img loading="lazy" class=" shape__icon__img shape__icon__img__3" src="<?= base_url() ?>public/new/img/herobanner/herobanner__3.png" alt="photo">
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__4" src="<?= base_url() ?>public/new/img/herobanner/herobanner__5.png" alt="photo"> -->
        <img loading="lazy" class=" shape__icon__img shape__icon__img__5" src="<?= $qrCode ?>" width="80" height="100" alt="qrcode">
    </div>

</div>
<!-- breadcrumbarea__section__end-->


<!-- start -->
<div class="body_card">
    <div class="container">

        <div class="row">
            <select id="offerTypeFilter" class="form-control" style="margin-top: 20px;">
                <option value="">Filtrez par type d'offre (Emploi / Stage / PFE)</option>
                <option value="stage">Stage</option>
                <option value="emploi">Emploi</option>
                <option value="PFE">PFE</option>
            </select>
            <select id="mobiliteTypeFilter" class="form-control" style="margin-top: 20px;">
                <option value="">Filtrez par emplacement d'offre (Local / Étranger)</option>
                <option value="0">Local</option>
                <option value="1">Étranger</option>
            </select>
            <!-- Card -->
            <?php foreach ($offres as $offre): ?>
                <div class="col-md-4 filter"
                    data-type="<?= $offre['type']; ?>"
                    data-mobilite="<?= $offre['mobilite']; ?>">
                    <div class="card">
                        <p style="font-weight: bold; background-color:bisque; text-align:center;"><?= $offre['titre'] ?></p>
                        <div class="card-body">
                            <p style="font-weight: bold"><?= $offre['date_publication'] ?></p>
                            <p class="card-text"><?= $offre['description'] ?></p>
                            <button onclick="viewSubject(<?= $offre['id'] ?>)" class="btn btn-primary mt-2" style="font-size: small;">Voir plus</button>
                            <button type="button" class="btn btn-primary mt-2" style="background: darkgrey;font-size: small;"
                                data-bs-toggle="modal"
                                data-bs-target="#postulerModal"
                                data-offre="<?php echo htmlspecialchars($offre['titre']); ?>"
                                data-id="<?php echo $offre['id']; ?>">
                                Postuler
                            </button>
                            <a href="<?= base_url('uploads/') . $offre['file_offre'] ?>" target="_blank" class="btn btn-primary mt-2" style="background: #37942ac7;font-size: small;">Télécharger l'offre</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- end -->

<!-- view modal start -->
<div id="exampleModal-login" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Titre de l'entreprise</h5>

            </div>
            <div class="modal-body">
                <p><strong>Date Publication:</strong> <span id="date_publication">Date Publication</span></p>
                <p><strong>Titre de l'offre:</strong> <span id="titre">Titre de l'offre</span></p>
                <p><strong>Description:</strong> <span id="extract">Description de l'offre</span></p>
                <p><strong>Type d'offre:</strong> <span id="type">Type de l'offre</span></p>
                <p>
                    <strong>Lien de l'offre:</strong>
                    <a id="url" href="#" target="_blank">Lien de l'offre</a>
                </p>

                <!-- Conditional structure info -->
                <div id="structure-info" style="display: none;">
                    <p><strong>Nom de la structure d'appuie:</strong> <span id="nom_str">Nom</span></p>
                    <p><strong>Email de la structure d'appuie:</strong> <span id="email_str">Email</span></p>
                    <p><strong>Téléphone:</strong> <span id="phone_str">Téléphone</span></p>

                </div>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="postulerModal" tabindex="-1" aria-labelledby="postulerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="postulerForm" enctype="multipart/form-data" action="EmploiStage/postuler" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="postulerModalLabel">Postuler à l'offre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="offre_id" id="offre_id">

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" name="nom" id="nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" name="prenom" id="prenom" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="tel" class="form-label">Téléphone</label>
                        <input type="number" class="form-control" name="tel" id="tel" required>
                    </div>
                    <div class="mb-3">
                        <label for="cv" class="form-label">CV / Autre documents</label>
                        <input type="file" class="form-control" name="cv[]" id="cv" accept=".pdf,.doc,.docx" required multiple>
                        <span style="color: red;">NB: Vous pouvez télécharger plusieurs fichiers à la fois</span>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                </div>
            </form>
            <div id="messages_add"></div>
        </div>
    </div>
</div>

<script>
    /*document.addEventListener('DOMContentLoaded', function() {
    // Sélectionne les boutons qui ouvrent le modal
    const postulerButtons = document.querySelectorAll('[data-bs-target="#postulerModal"]');

    postulerButtons.forEach(button => {
        button.addEventListener('click', function() {
            const offreId = this.getAttribute('data-id');
            document.getElementById('offre_id').value = offreId;
        });
    });
});


$("#postulerForm").unbind("submit").bind("submit", function (event) {
    event.preventDefault();

    var form = $(this)[0];
    var formData = new FormData(form);
    var url = $(this).attr("action");
    var type = $(this).attr("method");

    $.ajax({
        url: url,
        type: type,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function (response) {
            console.log(response);
            if (response.success === true) {
                alert("Candidature envoyée avec succès !");
                $("#postulerModal").modal('hide');
                form.reset();
            } else {
                alert("Erreur : " + (response.messages || "Veuillez vérifier les champs."));
            }
        },
        error: function(xhr, status, error) {
            console.error("Erreur AJAX:", error);
            alert("Une erreur est survenue. Vérifie la console pour plus de détails.");
        }
    });
});*/
    document.addEventListener('DOMContentLoaded', function() {
        const postulerForm = document.getElementById('postulerForm');

        postulerForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Bloque le comportement classique

            let formData = new FormData(this);
            let url = this.getAttribute('action');
            let type = this.getAttribute('method');

            $.ajax({
                url: url,
                type: type,
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(response) {
                    if (response.success === true) {
                        $("#messages_add").html(
                            '<div class="alert alert-success alert-dismissible" role="alert">' +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
                            response.messages +
                            "</div>"
                        ); // Fermer le modal Bootstrap 5
                        let modalEl = document.getElementById('postulerModal');
                        let modal = bootstrap.Modal.getInstance(modalEl);
                        modal.hide();
                        postulerForm.reset();
                    } else {
                        alert("Erreur : " + (response.messages || "Veuillez vérifier les champs."));
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Erreur AJAX:", error);
                    alert("Une erreur est survenue. Vérifie la console pour plus de détails.");
                }
            });
        });

        // Remplir l'ID de l'offre au clic sur un bouton
        const postulerButtons = document.querySelectorAll('[data-bs-target="#postulerModal"]');
        postulerButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('offre_id').value = this.getAttribute('data-id');
            });
        });
    });
</script>

<!-- view modal end -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Function to filter cards based on selected values
        function filterCards() {
            var selectedOfferType = document.getElementById('offerTypeFilter').value;
            var selectedMobiliteType = document.getElementById('mobiliteTypeFilter').value;

            var offerCards = document.querySelectorAll('.filter');

            offerCards.forEach(function(card) {
                var cardType = card.getAttribute('data-type');
                var cardMobilite = card.getAttribute('data-mobilite');

                var matchOfferType = (selectedOfferType === "" || cardType === selectedOfferType);
                var matchMobiliteType = (selectedMobiliteType === "" || cardMobilite === selectedMobiliteType);

                // Show card only if both filters match
                if (matchOfferType && matchMobiliteType) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Listen for changes on both filters
        document.getElementById('offerTypeFilter').addEventListener('change', filterCards);
        document.getElementById('mobiliteTypeFilter').addEventListener('change', filterCards);

    });

    function viewSubject(offre_id) {
        // Show the modal
        $("#exampleModal-login").modal('show');

        fetch(`emploiStage/getOffreFront/${offre_id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(response => {
                const {
                    entreprise,
                    titre,
                    description,
                    type,
                    email,
                    phone,
                    nom,
                    structure_appuie_id,
                    date_publication,
                    url
                } = response;

                console.log(response);

                // Update modal content
                $('#title').html(entreprise);
                $('#titre').html(titre);
                $('#extract').html(description);
                $('#type').html(type);
                $('#date_publication').html(date_publication);

                $('#url')
                    .html(url)
                    .attr('href', url)
                    .attr('target', '_blank');

                if (structure_appuie_id != 0) {
                    $('#structure-info').show();
                    $('#nom_str').html(nom);
                    $('#email_str').html(email);
                    $('#phone_str').html(phone);
                } else {
                    $('#structure-info').hide();
                }
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
            });
    }
</script>