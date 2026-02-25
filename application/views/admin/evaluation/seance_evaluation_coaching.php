
<?php

$seances = $info['seances'];
?>
<?php
    foreach($seances as $s){

?>
<div class="detail-item">
    
    <div class="block-item" onclick="getElementDetails('#details-seances-<?=$s['id']?>')">
        <div class="block-item-title"> 
            <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/seance.png')?>');">

            </div> 
            
            <div>

                <div>Seance <?=$s['ordre']?> : <?=$s['nom']?></div>
                <div>
                    <i class="icofont-clock-time"></i>  <?=$s['formatted_date_debut']?>
                                                                    
                </div>
            </div>   
        </div>
        <div>
        <i class="icofont-rounded-down"></i>
        </div>
    </div>
    <div  data-seance="<?=$s['id']?>" class="block-item-content collapse" id="details-seances-<?=$s['id']?>">
        <?php
            if($s['fiche_organisme_ready']){
                ?>
                <div class="detail-item">

                        <div class="block-item">
                            <div class="block-item-title"> 
                                <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/evaluation.png')?>');">

                                </div> 
                                <div>
                                FICHE D’EVALUATION D’UN ORGANISME DE LA SESSION DE COACHING
                                </div>   
                            </div>
                            <div >
                                <a href="<?=base_url('evaluationCoaching/downloadOrganismEvaluation/'.$s['id'])?>" class="action-button btn btn-success">
                                    <i class="icofont-download-alt"></i>
                                </a>
                            </div>
                        </div>

                </div>
                <?php
                    }
                    ?>
        
        <?php
                if($s['fiche_suivie_ready']){
            ?>
                <div class="detail-item">
              

              
                    <div class="block-item"  onclick="getElementDetails('#evaluation-fiche-suivie-<?=$s['id']?>')">
                        <div class="block-item-title"> 
                            <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/evaluation.png')?>');">

                            </div> 
                            <div>
                            FICHE DE SUIIVI DE LA CONCEPTION
                            </div>   
                        </div>
                        <a href="<?=base_url('evaluationCoaching/downloadFicheSuivieEvaluation/'.$s['id'])?>" class="action-button btn btn-success">
                                <i class="icofont-download-alt"></i>
                        </a>
                    </div>
                </div>
             <?php
             
                }
             ?>   
             <?php
                if($s['evaluation_referent_ready']){
            ?>
                <div class="detail-item">
              

              
                    <div class="block-item"  onclick="getElementDetails('#evaluation-fiche-suivie-<?=$s['id']?>')">
                        <div class="block-item-title"> 
                            <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/evaluation.png')?>');">

                            </div> 
                            <div>
                            FICHE DE SUIVI DE L’EXECUTION D’UNE ACTION DE LA SESSION DE COACHING
                            </div>   
                        </div>
                        <a href="<?=base_url('evaluationCoaching/downloadReferentEvaluation/'.$s['id'])?>" class="action-button btn btn-success">
                                <i class="icofont-download-alt"></i>
                        </a>
                    </div>
                </div>
             <?php
             
                }
             ?>  
             <div class="detail-item">

                <div class="block-item" onclick="getElementDetails('#details-evaluation-chaud-<?=$s['id']?>')">
                    <div class="block-item-title"> 
                        <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/evaluation.png')?>');">

                        </div> 
                        <div>
                        FICHE D’EVALUATION A CHAUD D’UNE ACTION DE LA SESSION DE COACHING
                        </div>   
                    </div>
                    <div>
                        <i class="icofont-rounded-down"></i>
                    </div>
                </div>
                <div data-callback="getDetailsEvaluationChaude"  data-seance="<?=$s['id']?>" class="block-item-content collapse" id="details-evaluation-chaud-<?=$s['id']?>">

                </div>

            </div>    
                



    </div>   
</div> 
<?php
}
?>