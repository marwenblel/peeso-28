<?php
    $students = $info['students'];
    $coaching = $info['coaching'];

?>


<div class="modal-content bd-0 tx-14 loginarea__wraper" style="border:none !important;">
        
        <div class="modal-header login__heading">
                            <h5 class="login__title">Inviter Un Groupe D'Apprenants</h5>
        </div>
      
        <form method="post" id="inviteGroupeForm" action="<?=base_url()?>coaching/inviteStudents/<?=$coaching['id']?>/groupe" enctype="multipart/form-data" accept-charset="utf-8">
            <div class="row">
                  
                    
                    
                    <div class="col-xl-12">
                        <div class="login__form">
                            <label class="form__label">Apprenants</label>
                            <select class="common__login__input js-example-groups-multiple" name="students[]" id="students" multiple="multiple">
                                <?php foreach($students as $value){ ?>
                                        <option value="<?= $value['id']?>"><?= $value['nom']?> <?= $value['prenom']?></option>
                                  
                              <? }?>     
                            </select>
                        
                        </div>
                    </div>  
                    
                    
            </div>
            <div class="login__button">
                                        <button class="default__button" href="#" id="create-account-btn">Inviter</button>
             </div>
        
        

        
       
       </form> 

      
      



      <div class="modal-footer">
        <button type="button"  class="btn  btn-secondary" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
      </div>
    </div>
