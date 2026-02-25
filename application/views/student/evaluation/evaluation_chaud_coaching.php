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
$criteres = $info['criteres'];
$evaluation = $info['evaluation'];

?>
<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading" style="display: fi;">
                            <h5 class="login__title">FICHE D’EVALUATION A CHAUD D’UNE ACTION DE LA SESSION DE COACHING</h5>
                            <button></button>
        </div>
      
        <form method="post" id="evaluationOrganismeForm" action="<?=base_url()?>evaluationCoaching/updateChaudeEvaluation/<?=$evaluation['seance_id']?>" enctype="multipart/form-data" accept-charset="utf-8">
            <div class="row" style="position:relative;min-height: 1500px;overflow-x: hidden;">
                    <div class="row formstep" id="formstep-1" data-step="1">
                        <div class="col-xl-12">
                            <div class="login__form">
                                <?php
                                    foreach($criteres as $c){

                                    
                                ?>
                                <div class="row">
                                        <div class="col-xl-9">
                                        <label class="form__label"><?=$c['critere']?></label>
                                        
                                        </div>
                                        <div class="col-xl-3">
                                            <select name="note_critere_<?=$c['id']?>">
                                                    <option value="1"  <?php if($c['note']==1){ ?> selected <?php  } ?>>Mauvais</option>
                                                    <option value="2"  <?php if($c['note']==2){ ?> selected<?php } ?>>Moyen</option>
                                                    <option value="3"  <?php if($c['note']==3){ ?>selected <?php } ?>>Assez bien</option>
                                                    <option value="4" <?php if($c['note']==4) { ?>selected <?php }?> >Bien</option>
                                                    <option value="5"  <?php if($c['note']==5) { ?> selected<?php }?>>Excellent</option>
                                            </select>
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
                                    <label class="form__label">Suggestion</label>
                                    <textarea class="common__login__input" type="text"  name="commentaires" id="commentaires" placeholder="suggestion">
                                        <?php
                                         if($evaluation['commentaires']){
                                            echo $evaluation['commentaires'];
                                        }
                                        ?>
                                      
                                    </textarea>
                                </div>
                            </div>
                          
                       
                        <div class="login__button">
                                        <button style="width:100%" class="default__button" >Soumettre</button>
                        </div>
                    </div>  
                      
                    
                  
                     
                
                    
                        
                    
                    
            </div>
           
        
        

        
       
       </form> 

      
      



      <div class="modal-footer">
        <button type="button" style="color: white;" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
      </div>
    </div>
