
<?php
    $project = $info['project'];
    $services = $info['services'];
?>
<style>
   .single__blog__wraper{
        position: relative;
   }
   .single__blog__wraper .delete-button{
        z-index: 100;

        position: absolute;
        top: -8px;
        right: -8px;
        height: 30px;
        width: 30px;
        border: none;
        border-radius: 50%;
        background-color: var(--bs-danger);
        color: #fff;
        display: none;

   }
   .single__blog__wraper:hover .delete-button{
    display: block;

   }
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
                                    <h4>Modifier Votre Projet</h4>
                                </div>
   
                                    <form method="post" id="createProjetForm" action="<?=base_url()?>projet/updateProjet/<?=$project['id']?>" enctype="multipart/form-data" accept-charset="utf-8">
                                            <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Nom De La Societé</label>
                                                            <input class="common__login__input" type="text"  name="nom" id="nom"  value="<?=$project['nom_societe']?>">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Nature du Projet</label>
                                                            <input class="common__login__input" type="text"  name="nature_du_projet"  value="<?=$project['nature_du_projet']?>"  id="nature_du_projet">

                                                        </div>
                                                    </div>  
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Secteur d’activité:</label>
                                                            <input class="common__login__input" type="text"  name="secteur_activite"  value="<?=$project['secteur_activite']?>" id="secteur_activite">

                                                        </div>
                                                    </div>
                                                      
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Branche:</label>
                                                            <input class="common__login__input" type="text"  name="branche"  value="<?=$project['branche']?>" id="branche">

                                                        </div>
                                                    </div>  
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Raison Sociale:</label>
                                                            <input class="common__login__input" type="text"  name="raison_sociale"  value="<?=$project['raison_sociale']?>" id="raison_sociale">

                                                        </div>
                                                    </div> 
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Adresse De La Societé:</label>
                                                            <input class="common__login__input" type="text"  name="adresse"  value="<?=$project['adresse']?>" id="adresse">

                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Forme Juridique: </label>
                                                            <select class="common__login__input" name="forme_juridique"  id="forme_juridique">
                                                                    <option value="SARL" <?php if($project['forme_juridique'] == 'SARL'){ ?> selected  <?php } ?>  >SARL</option>    
                                                                    <option value="SA" <?php if($project['forme_juridique'] == 'SA'){ ?>  selected <?php } ?>>SA</option>    
                                                                    <option value="SUARL" <?php if($project['forme_juridique'] == 'SUARL'){ ?> selected  <?php } ?>>SUARL</option>   
                                                            </select>
                                                        
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Siège Social:</label>
                                                            <input class="common__login__input" type="text"  name="siege_sociale"  value="<?=$project['siege_sociale']?>" id="siege_sociale">

                                                        </div>
                                                    </div> 
                                                   
                                                    
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos Valeurs:</label>
                                                            <textarea class="common__login__input" name="valeurs"   id="valeurs">

                                                                  <?=$project['valeurs']?>


                                                            </textarea>

                                                        </div>
                                                    </div> 
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos Missions</label>
                                                            <textarea class="common__login__input" name="missions"  id="missions">

                                                                <?=$project['missions']?>

                                                            </textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12" id="servicesWrapper">
                                                            <div class="login__form">
                                                                <label class="form__label">Vos SERVICES:</label>
                                                                <span onclick="addService()" style="margin-bottom: 24px;border-radius: 6px;padding: 5px 7px;background-color:var(--greencolor2);font-weight:700;font-size:0.75rem;color:#fff;border:radius:6px;cursor:pointer">
                                                                            ajouter Service
                                                                </span>
                                                                <div class="row" id="services_content">
                                                                       

                                                                </div>
                                                            </div>
                                                    </div>
                                                    <input type="hidden" name="nb_service" id="nb_service" value="1">
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Vos objectifs:</label>
                                                            <textarea class="common__login__input" name="objectifs"  id="objectifs">

                                                                    <?=$project['objectifs']?>

                                                            </textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Impacts:</label>
                                                            <textarea class="common__login__input" name="impacts"  id="impacts">
                                                                <?=$project['impacts']?>

                                                            </textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Innovation apportée:</label>
                                                            <textarea class="common__login__input" name="innovation" id="innovation">

                                                                <?=$project['innovation']?>

                                                            </textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">cibles:</label>
                                                            <textarea class="common__login__input" name="cibles" id="cibles">
                                                                <?=$project['cibles']?>                           


                                                            </textarea>

                                                        </div>
                                                    </div>
                                                    
                                                   
                                                    
                                                    <div class="col-xl-12">
                                                                <label class="form__label">Logo</label>
                                                                <div class="course-thumbnail-upload-area" style="margin-bottom: 10px;">
                                                                        
                                                                        <div>
                                                                            <img style="height: 100px;" loading="lazy" src="<?=base_url('assets/assets/images/'.$project['logo'])?>" alt="" id="thumbnail_image">
                                                                        </div>
                                                                        <div class="information">
                                                                            <span style="display: block;font-weight: 700;" >Size: 700 X 430 Pixels</span>
                                                                            <span style="display: block;font-weight: 700;" >File Support: PNG, JPG, JPEG</span>
                                                                            <div class="input-file-type-btn">
                                                                                <input type="file" id="thumbnail_input" name="logo" hidden accept="image/*">
                                                                                <button type="button" class="default__button" onclick="openFileChooser('#thumbnail_input','#thumbnail_image')" >Choisir Un Fichier</button>
                                                                                <span class="custom-text" style="font-weight: 700;"><?=$project['logo']?></span>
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
                                                                        <input class="input_member" type="radio" name="label" value="oui" id="label_oui" <?php if($project['label']){ ?> checked <?php } ?>>
                                                                        <label style="margin-bottom: 0px;" for="label_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="label" value="non" id="label_non" <?php if(!$project['label']){ ?> checked <?php } ?>>
                                                                        <label  style="margin-bottom: 0px;" for="label_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Pré-Label</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="pre_label" value="oui" id="pre_label_oui" <?php if($project['pre_label']){ ?> checked <?php } ?> >
                                                                        <label style="margin-bottom: 0px;" for="pre_label_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="pre_label" value="non" id="pre_label_non" <?php if(!$project['pre_label']){ ?> checked <?php } ?>>
                                                                        <label  style="margin-bottom: 0px;" for="pre_label_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Brevet</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="brevet" value="oui" id="prevet_oui" <?php if($project['brevet']){ ?> checked <?php } ?> >
                                                                        <label style="margin-bottom: 0px;" for="prevet_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="brevet" value="non" id="prevet_non" <?php if(!$project['brevet']){ ?> checked <?php } ?>>
                                                                        <label  style="margin-bottom: 0px;" for="prevet_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>
                                                            <div class="question" style="width: 50%;display:flex;align-items:center;justify-content:space-between;gap:10px">
                                                                <span>Un Incubateur</span>
                                                                                
                                                               <div style="display:flex;align-items: center;gap: 10px;">
                                                                     <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;" > 
                                                                        <input class="input_member" type="radio" name="incube_checked" value="oui" id="incubet_oui"  <?php if($project['incube']){ ?> checked <?php } ?>>
                                                                        <label style="margin-bottom: 0px;" for="incube_oui">Oui</label>
                                                                    </div>
                                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                        <input type="radio" class="input_member" name="incube_checked"  value="non" id="incube_non" <?php if(!$project['incube']){ ?> checked <?php } ?>>
                                                                        <label  style="margin-bottom: 0px;" for="incube_non">Non</label><br>

                                                                    </div>
                                                               </div>
                                                            
                                                            
                                                            </div>

                                                        </div>
                                                        
                                                    </div>

                                                    <div class="col-xl-12" id="input_incube" <?php if(!$project['incube']){ ?> style="display: none;" <?php } ?> >
                                                        <div class="login__form">
                                                            <label class="form__label">Où Étes Vous Incubé:</label>
                                                            <input class="common__login__input" <?php if($project['incube']){ ?> value="<?=$project['incube']?>" <?php } ?> name="incube" id="incube">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile Facebook:</label>
                                                            <input class="common__login__input" type="text" value="<?=$project['lien_facebook']?>"   name="lien_facebook" id="lien_facebook">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile LinkedIn:</label>
                                                            <input class="common__login__input" type="text" value="<?=$project['lien_linked_in']?>" name="lien_linked_in" id="lien_linked_in">

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="login__form">
                                                            <label class="form__label">Votre Profile Twitter:</label>
                                                            <input class="common__login__input" type="text"  name="lien_twitter" value="<?=$project['lien_twitter']?>" id="lien_twitter">

                                                        </div>
                                                    </div>
                                                   
                                            <div class="login__button">
                                                                        <button class="default__button" style="width:100%" href="#" id="create-account-btn">Modifier</button>
                                            </div>
                                        
                                        

                                        
                                    
                                    </form> 
    </div>
</div>
<div id="createServiceModal" class="modal fade">
      <div class="modal-dialog modal-lg"  role="document">
                           
        <div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
                
                <div class="modal-header login__heading">
                                    <h5 class="login__title">Ajouter Un Service</h5>
                </div>
            
                <form method="post" id="createService" action="<?=base_url()?>projet/createService/<?=$project['id']?>" enctype="multipart/form-data" accept-charset="utf-8">
                    <div class="row">
                        
                    





                            
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Nom De La Service</label>
                                    <input class="common__login__input" name="service_name" id="service_name">
                                    
                                
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <?php
                                                                            $filename = "Aucun fichier choisit";
                                                                           
                                                                        
                                                                        ?>
                                                        
                                            <label class="form__label">Ajouter Une Icone  Pour Le Service</label>
                                            <div class="course-thumbnail-upload-area" style="margin-bottom: 10px;">
                                                    <?php
                                                                            $photo = base_url('public/new/img/pict.png');
                                                                            
                                                                            
                                                    ?>
                                                    <div>
                                                        <img id="service_image" style="height: 100px;" loading="lazy" src="<?=$photo?>" alt="" id="real-img">
                                                    </div>
                                                    <div class="information">
                                                        <span style="display: block;font-weight: 700;" >File Support: PDF, Doc, Docx</span>
                                                        <div class="input-file-type-btn">
                                                    
                                                            <input type="file" id="service_input_file"  name="icon" hidden  accept="image/*">
                                                            <button type="button" class="default__button" onclick="openFileChooser('#service_input_file','#service_image')" >Choisir Un Fichier</button>
                                                            <span class="custom-text" style="font-weight: 700;">
                                                                    <?=$filename?>
                                                            </span>
                                                        </div>
                                                    </div>


                                            </div>

                                </div>  
                    
                            
                            
                              
                            
                            
                            
                    </div>
                    <div class="login__button">
                                                <button class="default__button">Ajouter</button>
                    </div>
                
                

                
            
            </form> 

            
            



            <div class="modal-footer">
                <!-- <button type="button" class="close rts-btn btn-secondary" style="color:#fff;" data-dismiss="modal" aria-label="Close">Fermer</button> -->
                <button type="button"  class="rts-btn  btn-secondary" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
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
          
    })
    function addService(){
       
                $('#createServiceModal').modal('show')
                $('#createService').unbind('submit').on('submit',function(ev){
                    ev.preventDefault()
               
                    overlayOn()
                    const action = $('#createService').attr('action')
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
                                reloadServices()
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

    }
    
</script>
<script>
        window.addEventListener('load',e=>{
            reloadServices()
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
        function openFileChooserForService(fileInputId,fileImageId){
    
            const fileInput =document.querySelector(fileInputId)
            fileInput.click()
            fileInput.addEventListener('change',e=>{
                const file =(fileInput.files && fileInput.files.length )?fileInput.files[0]:null
                if(file){
                    const url =window.URL.createObjectURL(file)
                    $(fileImageId).attr('src',url)
                }
            })
        }
        function reloadServices(){
            overlayOn()
            $('#services_content').load('<?=base_url('projet/getServicesForUpdate/'.$project['id'])?>',complete=>{
                overlayOff()
            })


        }
        function deleteService($serviceId){
            overlayOn()
            fetch('<?=base_url('projet/deleteService/')?>'+$serviceId).then(data=>{
                return data.json()
            }).then(data=>{
                if(data.success){
                        Swal.fire({
                                icon:'success' ,
                                title: 'Succés',
                                text: data.message
                        });  
                        overlayOff()
                        reloadServices()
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


        }


</script>