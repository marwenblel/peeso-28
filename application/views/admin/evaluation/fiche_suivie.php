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

$elements_entrees = $info['elements_entrees'];
$realisation = $info['realisation'];
$evaluation = $info['evaluation'];

?>
<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading">
                            <h5 class="login__title">FICHE DE SUIIVI DE LA CONCEPTION</h5>
                           
        </div>
      
        <form method="post" id="evaluationFicheSuivieForm" action="<?=base_url()?>evaluation/updateFicheSuivieEvaluation/<?=$evaluation['seance_id']?>" enctype="multipart/form-data" accept-charset="utf-8">
            <div class="row" style="position:relative;min-height: 1500px;overflow-x: hidden;">
                    <div class="row formstep" id="formstep-1" data-step="1">
                        <div class="col-xl-12">
                            <div class="login__form">
                                <?php
                                    foreach($realisation as $r){

                                    
                                ?>
                                <div class="row">
                                        <div class="col-xl-4">
                                           <label class="form__label"><?=$r['designation']?></label>
                                        
                                        </div>
                                        <div class="col-xl-4">
                                            <label class="form__label">Date De Réalisation</label>
                                            <input type="date" name="date_realise_<?=$r['id']?>"  class="common__login__input" value="<?=$r['date_realise']?>">
                                        </div>
                                        <div class="col-xl-4">
                                            <label class="form__label">Commentaire</label>
                                            <textarea class="common__login__input" name="commentaies_<?=$r['id']?>">
                                                        <?php if($r['commentaies']){
                                                            echo $r['commentaies'];
                                                        }
                                                          ?>
                                                            
                                                        

                                            </textarea>
                                        </div>
                                </div>

                                <?php
                                    }
                                        
                                
                                ?>
                                
                                

                                    
                            </div>
                        </div>  
                        <div class="login__button">
                                        <a class="default__button step-changer" id="step-changer-1" data-step="1"  href="#" >Suivant</a>
                        </div>
                    </div>
                    <div class="formstep" id="formstep-2" data-step="2">
                        <div class="col-xl-12">
                            <div class="login__form">
                                <?php
                                    foreach($elements_entrees as $e){

                                    
                                ?>
                                <div class="row">
                                        <div class="col-xl-4">
                                           <label class="form__label"><?=$e['designation']?></label>
                                        
                                        </div>
                                        <div class="col-xl-4">
                                            <input type="checkbox" name="applicable_<?=$e['id']?>" id="applicable_<?=$e['id']?>">
                                            <label class="form__label" for="applicable_<?=$e['id']?>">applicable</label>
                                        </div>
                                        <div class="col-xl-4">
                                            <label class="form__label">Commentaire</label>
                                            <textarea class="common__login__input" name="comment_<?=$e['id']?>">
                                                        <?php if($e['comment']){
                                                            echo $e['comment'];
                                                        }
                                                          ?>
                                                            
                                                        

                                            </textarea>
                                        </div>
                                </div>

                                <?php
                                    }
                                        
                                
                                ?>
                                
                                

                                    
                            </div>
                        </div>  
                      
                          
                       
                        <div class="login__button">
                                        <a class="default__button step-changer" id="step-changer-2" data-step="2"  href="#" >Suivant</a>
                        </div>
                    </div>  
                    <div class="formstep" id="formstep-3" data-step="3">
                            <div class="col-xl-12">
                                    <div class="row">
                                        <div class="col-xl-12">
                                             <input type="checkbox" name="dossier" id="dossier" value="1"/>
                                               
                                            <label>Dossier de la conception comprend toutes les pièces selon un check-list du dossier de conception</label>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <input type="checkbox" name="pieces" id="pieces" value="1"/>
                                               
                                            <label>Toutes les pièces du dossier sont convenablement renseignées et signées, le cas échéant</label>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                             <input type="checkbox" name="dossier_cloture" id="dossier_cloture" value="1"/>
                                            
                                            <label>Dossier clôturé </label>
                                        </div>
                                        
                                    </div>
                                  
                                    
                                    
                    
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label">Commentaires :</label>
                                    <textarea class="common__login__input" type="text"  name="comment" id="comment" placeholder="Commentaires">
                                        <?php
                                         if($evaluation){
                                            echo $evaluation['comment'];
                                        }
                                        ?>
                                      
                                    </textarea>
                                </div>
                            </div>
                          
                       
                        <div class="login__button">
                                        <a class="default__button step-changer" id="step-changer-3" data-step="3"  href="#" >Suivant</a>
                        </div>
                    </div>  
                    <div class="formstep" id="formstep-4" data-step="4">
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
