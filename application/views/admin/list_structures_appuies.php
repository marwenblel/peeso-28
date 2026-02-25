<style>
   
</style>
<div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper">
                                 <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
                                    <h4>Liste Des Structures D'appui</h4>
                                    <button class="default__button" onclick="addStructure()" href="#">Ajouter Une Structure D'Appui</button>
                                </div>

                                
                                <hr class="mt-40">
                              <div class="row">
                                
                                <div class="col-xl-12">
                                    <div class="dashboard__table table-responsive">
                                        <table id="manageModuleTable">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                   
                                                    <th>Type D'établissement</th>
                                                    <th>Numéro De Téléphone</th>
                                                    <th>Email</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                      </table>
                                    </div>
                                </div>
                              </div>
                            </div>
                    
                        </div>
                        <div id="addStuctureAppuiesModal" class="modal fade">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
            <div class="modal-header login__heading">
                                <h5 class="login__title">Ajouter Une Structure D'appui</h5>
            </div>
          
            <form method="post" id="addStuctureAppuiesForm" action="<?=base_url()?>admin/createStructureAppuie" enctype="multipart/form-data" accept-charset="utf-8">
                <div class="row">
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Nom</label>
                                <input class="common__login__input" type="text" name="nom" id="nom" placeholder="Nom">

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Type D établissement</label>
                                <select class="common__login__input" name="type_etablissement" id="">
                                        <option value="Privé">
                                            Etablissement Privé
                                        </option>
                                        <option value="Public">
                                            Etablissement Public
                                        </option>

                                </select>

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Adesse Email</label>
                                <input class="common__login__input" type="text" name="email" id="email" placeholder="Adesse Email">

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Numero De Téléphone</label>
                                <input class="common__login__input" type="text" name="phone" id="phone" placeholder="Numero De Téléphone">

                            </div>
                        </div>  
                       
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Raison Sociale</label>
                                <input class="common__login__input" type="text" name="raison_social" id="raison_social" placeholder="Raison Sociale">

                            </div>
                        </div> 
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Mot De Passe</label>
                                <input class="common__login__input" type="password" name="password" id="password" placeholder="Mot De Passe">

                            </div>
                        </div>  
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Confirmer Mot De Passe</label>
                                <input class="common__login__input" type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirmer Mot De Passe">

                            </div>
                        </div>  
                        
                </div>
                <div class="login__button">
                                            <button class="default__button" >Ajouter</button>
                 </div>
            
            

            
           
           </form> 

          
          



          <div class="modal-footer">
            <button type="button" style="color: white;" class="btn  btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
          </div>
        </div>
      </div>
    </div>
    <div id="updateStructureAppuieModal" class="modal fade">
      <div class="modal-dialog modal-lg" id="updateStructureAppuieModalContent" role="document">
      </div>
    </div>                    
 <script>
    function addStructure(){
       $('#addStuctureAppuiesModal').modal('show');
       $('#addStuctureAppuiesForm').unbind('submit').on('submit',function(e){
                e.preventDefault()
                const action  = $('#addStuctureAppuiesForm').attr('action')
                const formData = new FormData(this)
                overlayOn()
                fetch(action,{
                    body:formData,
                    method:'POST',

                }).then(d=>{
                    return d.json()
                }).then(data=>{
                    if(data.success){
                        Swal.fire({
                                icon:'success' ,
                                title: 'Succés',
                                text: data.message
                        });  
                        manageModuleTable.ajax.reload(null, false);
                    }
                    else{
                        Swal.fire({
                                icon:'error' ,
                                title: 'Erreur',
                                text: data.message
                        });  
                    }
                    overlayOff()
                }).catch(e=>{
                    alert(e.message)
                })
       })

    }
             var manageModuleTable;
    
window.addEventListener('load',function() {

    manageModuleTable = $("#manageModuleTable").DataTable({
        columns: [{ width: '20%' },{ width: '20%' }, { width: '20%' },{ width: '20%' },{ width: '20%' }],
        'ajax': 'admin/fetchStructureAppuieData',
        "bLengthChange" : false, //thought this line could hide the LengthMenu
        "bInfo":false,  
       
        dom: 
            "<'row'<'col-sm-12 col-md-6'l>>" +
            "<'calender-and-tab-btn-between'<'nav nav-tabs'B><''f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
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

});
function updateStructureAppuie(id) {
    overlayOn();

    $('#updateStructureAppuieModalContent').load(
        '<?= base_url() ?>admin/prepareFormUpdateStructureAppuie/' + id, 
        () => {
            setTimeout(() => {
                $('#updateStructureAppuieModal').modal('show');
                overlayOff();

                $('#updateStuctureAppuiesForm').unbind('submit').on('submit', function(e) {
                    e.preventDefault();
                    overlayOn();

                    const action = $(this).attr('action');
                    const formData = new FormData(this);

                    fetch(action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: data.message
                            });
                            
                            setTimeout(function(){
                                $('#updateStructureAppuieModal').modal('hide');
                            },1000);
                            
                            manageModuleTable.ajax.reload(null, false);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: Object.values(data.messages).join(', ')
                            });
                        }
                        overlayOff();
                    })
                    .catch(error => {
                        alert('Erreur: ' + error.message);
                        overlayOff();
                    });
                });
            }, 2000);
        }
    );
}

    function deleteStructureAppuie(id) {
        Swal.fire({
            icon: 'info',
            title: 'Voulez-vous supprimer?',
            showCancelButton: true,
            confirmButtonText: 'Oui',
            cancelButtonText: 'Non',
        }).then((result) => {
            if (result.isConfirmed) {
                // Show overlay
                overlayOn();

                fetch('<?= base_url() ?>admin/deleteStructureAppuie/' + id)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: data.message,
                            });
                            manageModuleTable.ajax.reload(null, false);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: data.message,
                            });
                        }
                        // Hide overlay
                        overlayOff();
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue: ' + error.message,
                        });
                        // Hide overlay
                        overlayOff();
                    });
            }
        });
    }



 </script>                       