<?php
    $seance = $info['seance'];


?>
<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading" style="display: fi;">
                            <h5 class="login__title">Modifier La  Séance</h5>
                            <button></button>
        </div>
      
        <form method="post" id="updateSeanceForm" action="<?=base_url()?>seance/updateSeance/<?=$seance['id']?>" enctype="multipart/form-data" accept-charset="utf-8">
                    <div class="row">               
                                        <div class="col-xl-12">
                                            <div class="login__form">
                                                <label class="form__label">Nom De La Seance</label>
                                                <input class="common__login__input" type="text"  name="nom" value="<?=$seance['nom']?>" placeholder="Nom">

                                            </div>
                                        </div>  
                                        <div class="col-xl-4">
                                            <div class="login__form">
                                                <label class="form__label">Date Début</label>
                                                <input class="common__login__input" type="datetime-local" value="<?=$seance['date_debut']?>"  name="date_debut" id="date_debut_seance" placeholder="Date Début">

                                            </div>
                                        </div>  
                                        <div class="col-xl-4">
                                            <div class="login__form">
                                                <label class="form__label">Date Fin</label>
                                                <input class="common__login__input" type="datetime-local" value="<?=$seance['date_fin']?>"  name="date_fin" id="date_fin_seance" placeholder="Date Fin">

                                            </div>
                                        </div> 
                                        <div class="login__button">
                                           <button class="default__button" data-step="1"  >Modifier</button>
                                           </div>
                    </div>

            </form>    
   </div>  