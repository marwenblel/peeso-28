<?php
    $project = $info['project'];
    $membres = $info['membres'];
?>
<style>
    .logo-wrapper{
        width: 50px;
        height: 50px;
        background-size: cover;
        border-radius: 50%;
    }


</style>
<div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper">
                                <div class="dashboard__section__title">
                                    <h4>Détails Projet</h4>
                                </div>
                                



                                <div class="project-sections">
                                       <div class="header-projet proj-sec">
                                                <div class="project-name">
                                                    <h4> <?=$project['nature_du_projet']?></h4>
                                                </div>
                                                <div class="header-project-details">
                                                    <div class="project-header-info">
                                                          <div class="project-header-info-title">
                                                             Secteur d’activité :
                                                          </div>
                                                          <div class="project-header-info-content">
                                                             <?=$project['secteur_activite']?>
                                                          </div>    
                                                    </div>
                                                    <div class="project-header-info">
                                                        <div class="project-header-info-title">
                                                           Branche :
                                                        </div>
                                                        <div class="project-header-info-content">
                                                            <?=$project['branche']?>
                                                        </div>    
                                                    </div>
                                                    <div class="project-header-info">
                                                        <div class="project-header-info-title">
                                                            Forme Juridique :<?=$project['forme_juridique']?>
                                                        </div>
                                                        <div class="project-header-info-content">
                                                            <!-- forme -->
                                                        </div>    
                                                    </div>
                                                    <div class="project-header-info">
                                                            <div class="project-header-info-title">
                                                            Secteur d’activité :
                                                            </div>
                                                            <div class="project-header-info-content">
                                                                Siège Social
                                                            </div>    
                                                    </div>
                                                </div>
                                       </div>
                                       <div class="project-section-element proj-sec" style="background-image: url('<?=base_url('public/new/img')?>/icon/services.png')">
                                            <div>
                                                <div class="project-section-image">
                                                    <img src="<?=base_url('public/new/img')?>/icon/services.png"  alt="">
                                                </div>
                                                <div class="project-section-title">
                                                    <a href="#">Nos Services</a> 
                                                </div>
                                                <div class="project-section-content">
                                                <?=substr($project['services'],0,200)?>
                                                ... 
                                                </div>
                                            </div>
                                       </div>     
                                        <div class="project-section-element proj-sec" style="background-image: url('<?=base_url('public/new/img')?>/icon/objectifs.png');">
                                                <div class="project-section-image">
                                                        <img src="<?=base_url('public/new/img')?>/icon/objectifs.png" alt="">
                                                </div>
                                                <div class="project-section-title">
                                                    <a href="#">Nos Objectifs</a> 
                                                </div>
                                                <div class="project-section-content">
                                                
                                                     <?=substr($project['objectifs'],0,200)?>

                                      
                                                </div>
                                        </div>
                                        <div class="project-section-element proj-sec" style="background-image: url('<?=base_url('public/new/img')?>/icon/impacts.png');">
                                            <div class="project-section-image">
                                                    <img src="<?=base_url('public/new/img')?>/icon/impacts.png" alt="">
                                            </div>
                                            <div class="project-section-title">
                                                <a href="#">Impacts</a> 
                                            </div>
                                            <div class="project-section-content">
                                            
                                                <?=substr($project['impacts'],0,200)?>

                                            </div>
                                        </div>         
                                        <div class="project-section-element proj-sec" style="background-image: url('<?=base_url('public/new/img')?>/icon/innovation.png');">
                                            <div class="project-section-image">
                                                    <img src="<?=base_url('public/new/img')?>/icon/innovation.png" alt="">
                                            </div>
                                            <div class="project-section-title">
                                                <a href="#">Innovation</a> 
                                            </div>
                                            <div class="project-section-content">
                                            
                                            <?=substr($project['innovation'],0,200)?>
                                            
                                            </div>
                                        </div>    
                                        <div class="project-section-element proj-sec" style="background-image: url('<?=base_url('public/new/img')?>/icon/cibles.png');">
                                            <div class="project-section-image">
                                                    <img src="<?=base_url('public/new/img')?>/icon/cibles.png" alt="">
                                            </div>
                                            <div class="project-section-title">
                                                <a href="#">Cibles</a> 
                                            </div>
                                            <div class="project-section-content">
                                            
                                                  <?=substr($project['cibles'],0,200)?>
                                            
                                            </div>
                                        </div>  
                                    
                                    
                
                
                



                                </div>
                                

                                   
                                
                            </div>
                        
                        </div>
<script>
    var callbacks = {
        getDetailsFormation:(targetId)=>{
            const seanceId = $(targetId).data('formation')
            return new Promise((resolve,reject)=>{
                $(targetId).load('<?=base_url('evaluation/getDetailsSeance')?>/'+seanceId,(complete)=>{
                    resolve()
                })
            })

        },
        getDetailsEvaluationChaude:(targetId)=>{
            const seanceId = $(targetId).data('seance')
            return new Promise((resolve,reject)=>{
                $(targetId).load('<?=base_url('evaluation/getDetailsEvaluationChaude')?>/'+seanceId,(complete)=>{
                    resolve()
                })
            })
        },
        
    }
    
    function getElementDetails(targetId){
            const functionName =  $(targetId).data('callback')
            if(functionName){
                const callback =   callbacks[functionName]
                overlayOn()    
                callback(targetId).then(d=>{
                    overlayOff()
                    $(targetId).collapse('toggle')
                })
            }
            else{
                $(targetId).collapse('toggle')
            }
            
        }
</script>