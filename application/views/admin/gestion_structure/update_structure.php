<?php
    $structure = $info['structure'];

?>


<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading">
                            <h5 class="login__title">Modifier Structure Appui</h5>
        </div>
      
        <form method="post" id="updateStuctureAppuiesForm" action="<?=base_url()?>admin/updateStructureAppuie/<?=$structure['id']?>" enctype="multipart/form-data" accept-charset="utf-8">
                <div class="row">
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Nom</label>
                                <input class="common__login__input" type="text" name="edit_nom" value="<?=$structure['nom']?>" id="edit_nom" placeholder="Nom">

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Type D établissement</label>
                                <select class="common__login__input"  name="edit_type_etablissement" id="edit_type_etablissement">
                                        <option value="Privé" <?php if($structure['type_etablissement']=='Privé'){ ?> selected <?php } ?>>
                                            Etablissement Privé
                                        </option>
                                        <option value="Public" <?php if($structure['type_etablissement']=='Public'){ ?> selected <?php } ?>>
                                            Etablissement Privé
                                        </option>

                                </select>

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Adesse Email</label>
                                <input class="common__login__input" type="text" value="<?=$structure['email']?>" name="edit_email" id="edit_email" placeholder="Adesse Email">

                            </div>
                        </div>  
                        <div class="col-xl-6">
                            <div class="login__form">
                                <label class="form__label">Numero De Téléphone</label>
                                <input class="common__login__input" type="text" value="<?=$structure['phone']?>" name="edit_phone" id="edit_phone" placeholder="Numero De Téléphone">

                            </div>
                        </div>  
                       
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Raison Sociale</label>
                                <input class="common__login__input" type="text"  value="<?=$structure['raison_social']?>" name="edit_raison_social" id="edit_raison_social" placeholder="Raison Sociale">

                            </div>
                        </div> 
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Mot De Passe</label>
                                <input class="common__login__input" type="password" value="<?=$structure['password']?>" name="edit_password" id="edit_password" placeholder="Mot De Passe">

                            </div>
                        </div>  
                        <div class="col-xl-12">
                            <div class="login__form">
                                <label class="form__label">Confirmer Mot De Passe</label>
                                <input class="common__login__input" type="password" value="<?=$structure['password']?>" name="edit_confirmpassword" id="edit_confirmpassword" placeholder="Confirmer Mot De Passe">

                            </div>
                        </div>  
                        
                </div>
                <div class="login__button">
                                            <button class="default__button" >Modifier</button>
                 </div>
            
            

            
           
           </form>
      
      



      <div class="modal-footer">
        <!-- <button type="button" class="close rts-btn btn-secondary" style="color:#fff;" data-dismiss="modal" aria-label="Close">Fermer</button> -->
        <button type="button" style="color: white;" class="btn  btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
      </div>
    </div>
