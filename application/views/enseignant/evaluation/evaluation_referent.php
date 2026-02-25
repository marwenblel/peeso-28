<?php
   
   

?>

<style>
    .formstep{
        position: absolute;
        top: 0%;
        transition: 0.5s ease-in;
    }
    #formstep-1{
        left: 0% ;
    }
    #formstep-2{
        left: 110% ;
    }
    #formstep-3{
        left: 220% ;
    }
    #formstep-4{
        left: 330% ;
    }



</style>
<?php

$evaluation = $info['evaluation'];

?>
<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading" style="display: fi;">
                            <h5 class="login__title">FICHE DE SUIVI DE L’EXECUTION D’UNE ACTION DE FORMATION</h5>
                            <button></button>
        </div>
      
        <form method="post" id="evaluationReferent" action="<?=base_url()?>evaluation/updateReferentEvaluation/<?=$evaluation['seance_id']?>" enctype="multipart/form-data" accept-charset="utf-8">
            <div class="row" style="position:relative;min-height: 700px;overflow: hidden;">
                    <div class="row formstep" id="formstep-1" data-step="1">
                        
                             <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Réalisation</label>
                                    <select class="common__login__input" type="text"  name="realisation" id="realisation" placeholder="suggestion">
                                    
                                    
                                    
                                            <option value="en_cours" <?php if($evaluation['realisation']=='en_cours'){ ?> selected <?php } ?> >
                                            En cours
                                            </option>
                                            <option value="non_demarré" <?php if($evaluation['realisation']=='non_demarré'){ ?> selected <?php } ?>>
                                            Non
                                            démarr
                                            ée
                                            </option>
                                            <option value="avant_heure" <?php if($evaluation['realisation']=='avant_heure'){ ?> selected <?php } ?> >
                                            Avant
                                            l’heure 
                                            </option>
                                      
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Respect des exigences de
                                    la session*</label>
                                    <textarea class="common__login__input" type="text"  name="respect" id="respect" placeholder="suggestion">
                                        <?php
                                         if($evaluation){
                                            echo $evaluation['respect'];
                                        }
                                        ?>
                                      
                                    </textarea>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Commentaires</label>
                                    <textarea class="common__login__input" type="text"  name="comment" id="comment" placeholder="comment">
                                        <?php
                                         if($evaluation){
                                            echo $evaluation['comment'];
                                        }
                                        ?>
                                      
                                    </textarea>
                                </div>
                            </div>
                            <div class="login__button">
                                        <a class="default__button step-changer" id="step-changer-1" data-step="1"  href="#" >Suivant</a>
                            </div>
                    </div>
                    <div class="formstep" id="formstep-2" data-step="2">
                        <div class="col-xl-12">
                                <label class="form__label">Signature</label>
                                <div class="course-thumbnail-upload-area" style="margin-bottom: 10px;">
                                       
                                        <div>
                                            <img style="height: 100px;" loading="lazy" src="<?=base_url().'public/new/img/signature.png'?>" alt="" id="thumbnail_image">
                                        </div>
                                        <div class="information">
                                            <span style="display: block;font-weight: 700;" >Size: 700 X 430 Pixels</span>
                                            <span style="display: block;font-weight: 700;" >File Support: PNG, JPG, JPEG</span>
                                            <div class="input-file-type-btn">
                                                <input type="file" id="thumbnail_input" name="signature" hidden accept="image/*">
                                                <button type="button" class="default__button" onclick="openFileChooser('#thumbnail_input','#thumbnail_image')" >Choisir Un Fichier</button>
                                                <span class="custom-text" style="font-weight: 700;">Choisir Un Fichier</span>
                                            </div>
                                        </div>


                                </div>

                        </div>
                        <div class="login__button">
                                        <button style="width:100%" class="default__button" >Soumettre</button>
                        </div>
                    </div>    
                    
                  
                     
                
                    
                        
                    
                    
            </div>
           
        
        

        
       
       </form> 

      
      



      <div class="modal-footer">
        <!-- <button type="button" class="close rts-btn btn-secondary" style="color:#fff;" data-dismiss="modal" aria-label="Close">Fermer</button> -->
        <button type="button" style="color: white;" class="rts-btn  btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
      </div>
    </div>
