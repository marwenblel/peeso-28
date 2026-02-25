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

                            <h5 class="login__title">FICHE D’EVALUATION D’UN ORGANISME DE COACHING</h5>

                            <button></button>

        </div>

      

        <form method="post" id="evaluationOrganismeForm" action="<?=base_url()?>evaluation/updateOrganismeEvaluationCoaching/<?=$evaluation['seance_id']?>" enctype="multipart/form-data" accept-charset="utf-8">

            <div class="row" style="position:relative;min-height: 700px;overflow: hidden;">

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

                                            <select class="reset-style" name="note_critere_<?=$c['id']?>">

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

                                    <div class="row">

                                        <div class="col-xl-12">

                                             <input type="checkbox" name="agrement" id="agrement" value="1"/>

                                               

                                            <label>Agrément d’un nouvel organisme de coaching / coach indépendant et intégration

                                            <p>dans la liste des organismes de coaching et coaches indépendants agréés</p></label>

                                        </div>

                                        

                                    </div>

                                    <div class="row">

                                        <div class="col-xl-12">

                                            <input type="checkbox" name="refus_1" id="refus_1" value="1"/>

                                               

                                            <label>Refus de l’agrément d’un nouvel organisme de coaching</label>

                                        </div>

                                        

                                    </div>

                                    <div class="row">

                                        <div class="col-xl-12">

                                             <input type="checkbox" name="maintien" id="maintien" value="1"/>

                                            

                                            <label>Maintien de l’agrément d’un organisme de coaching déjà agréé</label>

                                        </div>

                                        

                                    </div>

                                    <div class="row">

                                        <div class="col-xl-12">

                                            <input type="checkbox" name="refus_2" id="refus_2" value="1"/>

                                             

                                            <label>Refus de l’agrément d’un organisme de coaching déjà agréé</label>

                                        </div>

                                      

                                    </div>

                                    

                    

                            </div>

                            <div class="col-xl-12">

                                <div class="login__form">

                                    <label class="form__label">Suggestion</label>

                                    <textarea class="common__login__input" type="text"  name="suggestion" id="suggestion" placeholder="suggestion">

                                        <?php

                                         if($evaluation){

                                            echo $evaluation['suggestion'];

                                        }

                                        ?>

                                      

                                    </textarea>

                                </div>

                            </div>

                          

                       

                        <div class="login__button">

                                        <a class="default__button step-changer" id="step-changer-2" data-step="2"  href="#" >Suivant</a>

                        </div>

                    </div>  

                    <div class="formstep" id="formstep-3" data-step="3">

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

