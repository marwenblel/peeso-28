<?php
$id_offre = isset($_GET['id_offre']) ? intval($_GET['id_offre']) : 0;

// Inclure le modèle directement
require_once APPPATH . 'models/Model_news.php';
$model_news = new Model_news();

// Récupérer les données
$salons = $model_news->fetchSalonEmploi();
$carrieres = $model_news->fetchDataJourneeCarriere();
?>


<style>
    .modal {
        --bs-modal-width: 800px !important;
    }
</style>
<div class="col-xl-9 col-lg-9 col-md-12">
    <div class="dashboard__content__wraper">
        <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
            <h4>Liste des Candidatures </h4>

        </div>


        <hr class="mt-40">
        <div class="row">

            <div class="col-xl-12">
                <div class="dashboard__table table-responsive">
                    <table id="manageModuleTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>N° de Téléphone</th>
                                <th>Cv / Autre documents</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>


</div>



<!-- view modal start -->
<div class="modal login-pupup-modal fade" id="ViewSubjectModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="transform: none; width: 850px;">
            <div class="modal-header">

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="transform: none;">
                <div id="result1"></div>
                <div class="modal-footer">
                    <button type="button" style="color:white;"
                        class="btn  btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20"
                        data-bs-dismiss="modal" aria-label="Close">Fermer</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- view modal end -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Sélection des éléments
    const radioSalon = document.getElementById('salon');
    const radioCarriere = document.getElementById('carriere');
    const selectSalon = document.getElementById('selectSalon');
    const selectCarriere = document.getElementById('selectCarriere');

    // Gestion des clics sur les boutons radio
    radioSalon.addEventListener('change', () => {
        if (radioSalon.checked) {
            selectSalon.style.display = 'block';
            selectCarriere.style.display = 'none';
        }
    });

    radioCarriere.addEventListener('change', () => {
        if (radioCarriere.checked) {
            selectCarriere.style.display = 'block';
            selectSalon.style.display = 'none';
        }
    });
</script>
<script>
    var manageModuleTable;

    window.addEventListener('load', function() {


        manageModuleTable = $("#manageModuleTable").DataTable({
            columns: [{
                width: '5%'
            }, {
                width: '15%'
            }, {
                width: '15%'
            }, {
                width: '35%'
            }, {
                width: '15%'
            }, {
                width: '15%'
            }],
            'ajax': {
                'url': 'emploiStage/fetchCandidatureData',
                'data': function(d) {
                    d.id_offre = <?php echo $id_offre; ?>;
                }
            },
            "bLengthChange": false, //thought this line could hide the LengthMenu
            "bInfo": false,

            dom: "<'row'<'col-sm-12 col-md-6'l>>" +
                "<'calender-and-tab-btn-between'<'nav nav-tabs'B><''f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            order: [
                ['0', 'DESC']
            ],
            language: {
                searchPlaceholder: 'Recherche...',
                sSearch: '',
                Processing: "Traitement en cours...",
                sLengthMenu: "Afficher _MENU_ éléments",
                sInfo: "Affichage de l'élément _START_ à _END_ sur _TOTAL_ éléments",
                sInfoEmpty: "Affichage de l'élément 0 à 0 sur 0 élément",
                sInfoFiltered: "(filtré de _MAX_ éléments au total)",
                sInfoPostFix: "",
                sLoadingRecords: "Chargement en cours...",
                sZeroRecords: "Aucun élément à afficher",
                sEmptyTable: "Aucune donnée disponible dans le tableau",
                oPaginate: {
                    "sFirst": "<i class='icofont-double-right'></i>",
                    "sPrevious": "<i class='icofont-rounded-left'></i>",
                    "sNext": "<i class='icofont-rounded-right'></i>",
                    "sLast": "<i class='icofont-double-left'></i>"
                },

                oAria: {
                    "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                    "sSortDescending": ": activer pour trier la colonne par ordre décroissant"
                },

            }
        });

        $('#offerTypeFilter').on('change', function() {
            manageModuleTable.ajax.reload();
        });
    });

    function ViewSubject(poster_id = null, offer_id = null) {

        $("#ViewSubjectModal").modal('show');

        fetch(`emploiStage/getOffreFiles/${poster_id}/${offer_id}`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(jsonObject => {

                console.log(jsonObject);

                let result = `
            <h6 style='color:#40a4dd; text-align: center;'>CV / Autre documents</h6>
            <br><br>
            <table class="table table-striped dt-responsive nowrap" style="width: 100%;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom du fichier</th>
                        <th>Date d'upload</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
        `;

                if (jsonObject.length > 0) {

                    jsonObject.forEach((file, index) => {

                        let fileUrl = `assets/assets/cv/${file.file_name}`;

                        result += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${file.file_name}</td>
                        <td>${file.uploaded_at}</td>
                        <td>
                            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm">
                                Voir / Télécharger
                            </a>
                        </td>
                    </tr>
                `;
                    });

                } else {
                    result += `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        Aucun fichier trouvé pour cette offre.
                    </td>
                </tr>
            `;
                }

                result += `
                </tbody>
            </table>
        `;

                $("#result1").html(result);
            })
            .catch(error => {
                console.error("Error fetching files:", error);
                $("#result1").html("<p style='color:red;'>Erreur lors de la récupération des données.</p>");
            });
    }
</script>