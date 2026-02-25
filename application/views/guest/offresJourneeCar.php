<?php
// Récupérer l'ID depuis la query string de façon sécurisée
$idjourneeCar = isset($_GET['idjourneeCar']) ? intval($_GET['idjourneeCar']) : 0;

// Charger le modèle si ce n’est pas déjà fait
require_once APPPATH.'models/Model_news.php';
$model_news = new Model_news();


// Récupérer les offres pour cette formation/journeeCar
$offres = $idjourneeCar ? $model_news->getOffresByJourneeCarriere($idjourneeCar) : [];
$journeeCar = $idjourneeCar ? $model_news->getJourneeCarriere($idjourneeCar) : [];

?>
   <style>
            @media (min-width: 576px) {
                #exampleModal-login {
                    top: 10%;
                    z-index: 1700;
                }
            }
            .modal{
                --bs-modal-width : 800px;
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
                           <h2 class="heading">Les offres de <?php echo htmlspecialchars($journeeCar['titre']); ?></h2>

                            </div>
                            <div class="breadcrumb__inner">
                                <ul>
                                    <li><a href="<?= base_url() ?>">Home</a></li>
                                    <li>Les offres</li>
                                </ul>
                            </div>
                        </div>



                    </div>
                </div>
            </div>

            <div class="shape__icon__2">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__1" src="<?= base_url() ?>public/new/img/herobanner/Logo_4CUSo.png"height="100" width="120" alt="photo"> -->
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__2" src="<?= base_url() ?>public/new/img/herobanner/herobanner__2.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__3" src="<?= base_url() ?>public/new/img/herobanner/herobanner__3.png" alt="photo">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__4" src="<?= base_url() ?>public/new/img/herobanner/herobanner__5.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__5" src="<?=$qrCode?>" width="80" height="100" alt="qrcode">
            </div>

        </div>
            <div class="shape__icon__2">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__1" src="<?= base_url() ?>public/new/img/herobanner/Logo_4CUSo.png"height="100" width="120" alt="photo"> -->
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__2" src="<?= base_url() ?>public/new/img/herobanner/herobanner__2.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__3" src="<?= base_url() ?>public/new/img/herobanner/herobanner__3.png" alt="photo">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__4" src="<?= base_url() ?>public/new/img/herobanner/herobanner__5.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__5" src="<?=$qrCode?>" width="80" height="100" alt="qrcode">
            </div>

        </div>

<style>
/* Centrer les cards et espacer correctement */
.cards-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center; /* centre les cards */
    gap: 20px; /* espace entre les cards */
    margin-top: 20px;
    margin-bottom: 20px;
}

.card-header-orange {
    width: 100%;
    height: 8px; /* épaisseur du bandeau */
    background-color: orange;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}
/* Style de chaque card */
.card-custom {
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
</style>

<?php if (!empty($offres)): ?>
    <div class="cards-container" style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">
        <?php foreach ($offres as $offre): ?>
            <div class="card" style="width: 320px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:0.3s;">
                    <div class="card-header-orange"></div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($offre['titre']); ?></h5>
                    <p class="card-text"><strong>Entreprise :</strong> <?php echo htmlspecialchars($offre['entreprise']); ?></p>
                    <p class="card-text"><strong>Adresse :</strong> <?php echo htmlspecialchars($offre['adresse']); ?></p>
                    <p class="card-text"><strong>Date de publication :</strong> <?php echo date('d/m/Y', strtotime($offre['date_publication'])); ?></p>
                    <p class="card-text"><strong>Description :</strong> <?php echo htmlspecialchars($offre['description']); ?></p>
                    <p class="card-text"><strong>Type :</strong> <?php echo htmlspecialchars($offre['type']); ?></p>
<p class="card-text">
    <strong>Mobilité :</strong> <?php echo $offre['mobilite'] == 1 ? 'Étranger' : 'Local'; ?>
</p>
                 
 <button type="button" class="btn btn-warning mt-2" 
            data-bs-toggle="modal" 
            data-bs-target="#postulerModal" 
            data-offre="<?php echo htmlspecialchars($offre['titre']); ?>"
            data-id="<?php echo $offre['id']; ?>">
        Postuler
    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Aucune offre pour cette journée carrière.</p>
<?php endif; ?>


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
            <label for="cv" class="form-label">CV</label>
            <input type="file" class="form-control" name="cv" id="cv" accept=".pdf,.doc,.docx" required>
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
                        );                    // Fermer le modal Bootstrap 5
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

