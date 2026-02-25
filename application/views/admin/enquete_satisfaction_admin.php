<style>
   
</style>
<div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper">
                                 <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
                                    <h4>Les Enquetes De Satisfactions</h4>
                                </div>

                                
                                <hr class="mt-40">
                              <div class="row">
                                
                                <div class="col-xl-12">
                                    <div class="dashboard__table table-responsive">
                                        <table id="manageModuleTable">
                                            <thead>
                                                <tr>
                                                    <th>nom</th>
                                                    <th>Adresse email</th>
                                                    <th>Numéro De Téléphone</th>
                                                    <th>Envoyé Le</th>
                                                    <th>Détails</th>
                                                        
                                                </tr>
                                            </thead>
                                      </table>
                                    </div>
                                </div>
                              </div>
                            </div>
                    
                        </div>
                        
              
    
 <script>
    
             var manageModuleTable;
    
window.addEventListener('load',function() {

    manageModuleTable = $("#manageModuleTable").DataTable({
        columns: [{ width: '20%' },{ width: '20%' }, { width: '20%' },{ width: '20%' },{ width: '20%' }],
        'ajax': 'Enquete_satisfaction/fetchEnquetesSatisfaction',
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
function updateStructureAppuie(id){
    let updateReferentForm
    overlayOn()
    

    $('#updateStructureAppuieModalContent').load('<?=base_url()?>admin/prepareFormUpdateStructureAppuie/'+id,(complete)=>{
       
        setTimeout(()=>{
         
            $('#updateStructureAppuieModal').modal('show')
            overlayOff()

            $('#updateStuctureAppuiesForm').unbind('submit').on('submit',function(e){
                e.preventDefault()
                overlayOn()
                const action  = $('#updateStuctureAppuiesForm').attr('action')
                const formData = new FormData(this)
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
                    overlayOff()
                })

            })
        },2000)
    })
    }
    function updateConfigurationMailing(id){
        overlayOn()
        fetch('admin/findConfigMail/'+id).then(data=>{
            return data.json()
        }).then(data=>{
            overlayOff()
            $('#email_contact').val(data['email_contact'])
            $('#email_reclamation').val(data['email_contact'])
            $('#updateConfigModal').modal('show')
            $('#updateConfigForm').unbind('submit').on('submit',function(e){
                e.preventDefault()
                const action = $('#updateConfigForm').attr('action')
                const formData = new FormData(this)
                fetch(`${action}/${id}`,{
                    method:'POST',
                    body:formData
                }).then(data=>{
                    return data.json()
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
                    overlayOff()
                })


            })

        })


    }

 </script>                       