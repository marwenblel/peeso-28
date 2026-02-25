
<style>
      .course-thumbnail-upload-area {
        display: flex;
        align-items: center;
        gap: 30px;
    }
    .course-thumbnail-upload-area .information .input-file-type-btn {
    position: relative;
    margin-top: 10px;
    }
    .course-thumbnail-upload-area .information input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        left: 0;
        top: 0;
        cursor: pointer;
    }
    .course-thumbnail-upload-area .information button {
        padding: 13px 25px;
    }
   .service-image-wrapper{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
   }
   .service-image-wrapper img{
        height: 52px;
        cursor: pointer;
   }
                                                        
</style>
 <div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper loginarea__wraper">
                                <div class="dashboard__section__title" style="display: flex;align-items:center;justify-content:space-between;">
                                    <h4>Ajouter Votre Projet</h4>
                                </div>
   
                                    <form method="post" id="createProjetForm" action="<?=base_url()?>projet/add_project" enctype="multipart/form-data" accept-charset="utf-8">
                                            <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Nom De La Societé</label>
                                                            <input class="common__login__input" type="text"  name="nom" id="nom">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Nature du Projet</label>
                                                            <input class="common__login__input" type="text"  name="nature_du_projet" id="nature_du_projet">

                                                        </div>
                                                    </div>  
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Secteur d’activité:</label>
                                                            <input class="common__login__input" type="text"  name="secteur_activite" id="secteur_activite">

                                                        </div>
                                                    </div>
                                                      
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Branche:</label>
                                                            <input class="common__login__input" type="text"  name="branche" id="branche">

                                                        </div>
                                                    </div>  
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Raison Sociale:</label>
                                                            <input class="common__login__input" type="text"  name="raison_sociale" id="raison_sociale">

                                                        </div>
                                                    </div> 
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Adresse De La Societé:</label>
                                                            <input class="common__login__input" type="text"  name="adresse" id="adresse">

                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Forme Juridique: </label>
                                                            <select class="common__login__input" name="forme_juridique" id="forme_juridique">
                                                                    <option value="SARL">SARL</option>    
                                                                    <option value="SA">SA</option>    
                                                                    <option value="SUARL">SUARL</option>   
                                                            </select>
                                                        
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Siège Social:</label>
                                                            <input class="common__login__input" type="text"  name="siege_sociale" id="siege_sociale">

                                                        </div>
                                                    </div> 
                                                   
                                                    
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos Valeurs:</label>
                                                            <textarea class="common__login__input" name="valeurs" id="valeurs"></textarea>

                                                        </div>
                                                    </div> 
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos Missions</label>
                                                            <textarea class="common__login__input" name="missions" id="missions"></textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12" id="servicesWrapper">
                                                            <div class="login__form">
                                                                <label class="form__label">Vos SERVICES:</label>
                                                                <span onclick="addService('#servicesWrapper')" style="margin-bottom: 24px;border-radius: 6px;padding: 5px 7px;background-color:var(--greencolor2);font-weight:700;font-size:0.75rem;color:#fff;border:radius:6px;cursor:pointer">
                                                                            ajouter Service
                                                                </span>
                                                                <div style="display: flex;align-items: center;justify-content: center;gap: 10px;">

                                                                    <input style="margin-top: 10px;" class="common__login__input" name="services_1" id="services">
                                                                    <input type="file" id="file_input_service_1" hidden>    
                                                                    <img onclick="openFileChooserForService('#file_input_service_1','#service_image_1')"  loading="lazy" src="<?=base_url('public/new/img/pict.png')?>" alt="" id="service_image_1">
                                                                     
                                                                </div>
                                                            </div>
                                                    </div>
                                                    <input type="hidden" name="nb_service" id="nb_service" value="1">
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos objectifs:</label>
                                                            <textarea class="common__login__input" name="objectifs" id="objectifs"></textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Impacts:</label>
                                                            <textarea class="common__login__input" name="impacts" id="impacts"></textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Innovation apportée:</label>
                                                            <textarea class="common__login__input" name="innovation" id="innovation"></textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">cibles:</label>
                                                            <textarea class="common__login__input" name="cibles" id="cibles"></textarea>

                                                        </div>
                                                    </div>
                                                    
                                                   
                                                    
                                                    <div class="col-xl-12">
                                                                <label class="form__label">Logo</label>
                                                                <div class="course-thumbnail-upload-area" style="margin-bottom: 10px;">
                                                                        
                                                                        <div>
                                                                            <img style="height: 100px;" loading="lazy" src="<?=base_url('public/new/img/pict.png')?>" alt="" id="thumbnail_image">
                                                                        </div>
                                                                        <div class="information">
                                                                            <span style="display: block;font-weight: 700;" >Size: 700 X 430 Pixels</span>
                                                                            <span style="display: block;font-weight: 700;" >File Support: PNG, JPG, JPEG</span>
                                                                            <div class="input-file-type-btn">
                                                                                <input type="file" id="thumbnail_input" name="logo" hidden accept="image/*">
                                                                                <button type="button" class="default__button" onclick="openFileChooser('#thumbnail_input','#thumbnail_image')" >Choisir Un Fichier</button>
                                                                                <span class="custom-text" style="font-weight: 700;"><?=$fileName?></span>
                                                                            </div>
                                                                        </div>


                                                                </div>

                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Avez Vous:</label>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Label</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="label" value="oui" id="label_oui" >
                                                                        <label style="margin-bottom: 0px;" for="label_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="label" value="non" id="label_non" checked>
                                                                        <label  style="margin-bottom: 0px;" for="label_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Pré-Label</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="pre_label" value="oui" id="pre_label_oui" >
                                                                        <label style="margin-bottom: 0px;" for="pre_label_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="pre_label" value="non" id="pre_label_non" checked>
                                                                        <label  style="margin-bottom: 0px;" for="pre_label_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Brevet</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="brevet" value="oui" id="prevet_oui" >
                                                                        <label style="margin-bottom: 0px;" for="prevet_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="brevet" value="non" id="prevet_non" checked>
                                                                        <label  style="margin-bottom: 0px;" for="prevet_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Incubateur</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="incube_checked" value="oui" id="incubet_oui" >
                                                                        <label style="margin-bottom: 0px;" for="incube_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="incube_checked"  value="non" id="incube_non" checked>
                                                                        <label  style="margin-bottom: 0px;" for="incube_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>

                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-xl-12" id="input_incube" style="display: none;">
                                                        <div class="login__form">
                                                            <label class="form__label">Où Étes Vous Incubé:</label>
                                                            <input class="common__login__input" name="incube" id="incube">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile Facebook:</label>
                                                            <input class="common__login__input" type="text"  name="lien_facebook" id="lien_facebook">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile LinkedIn:</label>
                                                            <input class="common__login__input" type="text"  name="lien_linked_in" id="lien_linked_in">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile Twitter:</label>
                                                            <input class="common__login__input" type="text"  name="lien_twitter" id="lien_twitter">

                                                        </div>
                                                    </div>
                                                    <div style="display: flex;align-items: center;justify-content: space-between; margin-bottom:20px">
                                                            <label class="form__label">Les Membres:</label>      
                                                            <a class="default__button" href="#" id="add-cache-user">Ajouter Un Membre</a>
                                                    </div>
                                                    <div class="col-xl-12">

                                                        <div class="dashboard__table table-responsive">
                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th>Nom</th>
                                                                        <th>Prenom</th>
                                                                        <th>email</th>
                                                                        <th>Téléphone</th>
                                                                       
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="members_content">

                                                                </tbody>
                                                            </table>
                                                        </div>      
                                                     </div>    
                                                        
                                                    
                                                    
                                            </div>
                                            <div class="login__button">
                                                                        <button class="default__button" style="width:100%" href="#" id="create-account-btn">Ajouter</button>
                                            </div>
                                        
                                        

                                        
                                    
                                    </form> 
    </div>
</div>
<div id="createCacheUser" class="modal fade">
      <div class="modal-dialog modal-lg"  role="document">
                           
        <div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
                
                <div class="modal-header login__heading">
                                    <h5 class="login__title">Ajouter Un Membres</h5>
                </div>
            
                <form method="post" id="ajoutMembre" action="<?=base_url()?>projet/addCacheUsers" enctype="multipart/form-data" accept-charset="utf-8">
                    <div class="row">
                        
                    





                            
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Nom</label>
                                    <input class="common__login__input" name="nom" id="nom">
                                    
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Prenom</label>
                                    <input class="common__login__input" name="prenom" id="prenom">
                                    
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Email</label>
                                    <input class="common__login__input" name="email" id="email">
                                    
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Numero De Téléphone</label>
                                    <input class="common__login__input" name="phone" id="phone">
                                    
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Niveau</label>
                                    <select class="common__login__input" name="niveau" id="niveau">
                                    
                                                        <option value="1ère année">1ère année</option>
                                                        <option value="2ème année"> 2ème année</option>
                                                        <option value="3ème année">3ème année</option>
                                                        <option value="4ème année">4ème année</option>
                                                        <option value="5ème année">5ème année</option>
                                                        <option value="Master1">Master1</option> 
                                                        <option value="Master2">Master2</option> 
                                                        <option value="Doctorat">Doctorat</option> 

                                                                        
                                                  
                                    </select>
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Etablissement</label>
                                    <select class="common__login__input" name="etablissement_id" id="etablissement_id">
                                        <?php
                                            foreach($etablissements as $e){
                                        ?>   
                                            <option value="<?=$e['id']?>"><?=$e['nom']?></option> 
                                        <?php
                                            }
                                        ?>
                                    </select>
                                    
                                
                                </div>
                            </div>
                            
                              
                            
                            
                            
                    </div>
                    <div class="login__button">
                                                <button class="default__button">Ajouter</button>
                    </div>
                
                

                
            
            </form> 

            
            



            <div class="modal-footer">
                <!-- <button type="button" class="close rts-btn btn-secondary" style="color:#fff;" data-dismiss="modal" aria-label="Close">Fermer</button> -->
                <button type="button"  class="btn  btn-secondary" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
            </div>
            </div>
        </div>
</div>     
<script>
    
    function reloadMembers(){
       
        $('#members_content').load('<?=base_url('projet/getMembersHtml')?>',complete=>{
            overlayOff()
        })

    }
    function openFileChooser(fileInputId,fileImageId){
            const fileInput =document.querySelector(fileInputId)
            fileInput.click()
            fileInput.addEventListener('change',e=>{
                const file =(fileInput.files && fileInput.files.length )?fileInput.files[0]:"Veiller Choisir Un Fichier"
                const fileNameTextElement = fileInput.parentElement.querySelector('.custom-text')
                fileNameTextElement.innerHTML = file.name
                const url =window.URL.createObjectURL(file)
                $(fileImageId).attr('src',url)
            })
    }
    window.addEventListener('load',e=>{
                
            $('#createProjetForm').on('submit',function(e){

                    
                    e.preventDefault()
                        overlayOn()
                        const action  = $('#createProjetForm').attr('action')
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
                             document.location = '<?=base_url('all_projects_etudiants')?>'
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
            $('#add-cache-user').on('click',e=>{

                e.preventDefault()
                $('#createCacheUser').modal('show')
                $('#ajoutMembre').unbind('submit').on('submit',function(ev){
                    ev.preventDefault()
               
                    overlayOn()
                    const action = $('#ajoutMembre').attr('action')
                    const formData = new FormData(this)
                      
                    fetch(action,{
                        body:formData,
                        method:'POST'
                    }).then(data=>{
                        return data.json()
                    }).then(data=>{
                        if(data.success){
                                Swal.fire({
                                        icon:'success' ,
                                        title: 'Succés',
                                        text: data.message
                                });  
                                reloadMembers()
                            }
                            else{
                                Swal.fire({
                                        icon:'error' ,
                                        title: 'Erreur',
                                        text: data.message
                                });  
                                overlayOff()
                            }
                           
                            }).catch(e=>{
                                alert('une erreur s\'était produite')
                                overlayOff()
                            })





                })    

            })
    })
    
</script>
<script>
        window.addEventListener('load',e=>{
            $('#incubet_oui').on('change',e=>{
                    const checkInput = document.querySelector('#incubet_oui')
                    if(checkInput.checked){
                        $('#input_incube').css('display','block')
                    }
                    else{
                        $('#input_incube').css('display','none')
                    }
            })
            $('#incube_non').on('change',e=>{
                    const checkInput = document.querySelector('#incube_non')
                    if(checkInput.checked){
                        $('#input_incube').css('display','none')
                    }
                    
            })



        })
        function addService(wrapperDivId) {
                const wrapperDiv = document.querySelector(wrapperDivId)
                const currentNbService = parseInt($('#nb_service').val())
                const formDiv = document.createElement('div')
                formDiv.classList.add('login__form')
                const label = document.createElement('label')
                label.classList.add('form__label')
                label.innerHTML="Service "+(currentNbService+1)
                const inputElement =document.createElement('input')
                inputElement.setAttribute('type','text')
                inputElement.classList.add('common__login__input')
                inputElement.setAttribute('name','services_'+(currentNbService+1))
                formDiv.appendChild(label)
                formDiv.appendChild(inputElement)
                wrapperDiv.appendChild(formDiv)
                $('#nb_service').val(`${(currentNbService+1)}`)
        }
        function openFileChooserForService(fileInputId,fileImageId){
            const fileInput =document.querySelector(fileInputId)
            fileInput.click()
            fileInput.addEventListener('change',e=>{
                const file =(fileInput.files && fileInput.files.length )?fileInput.files[0]:null
                if(file){
                    fileNameTextElement.innerHTML = file.name
                    const url =window.URL.createObjectURL(file)
                    $(fileImageId).attr('src',url)
                }
            })
        }


</script>