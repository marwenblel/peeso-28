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
                                <div class="row">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Logo</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin">
                                            <div class="logo-wrapper" style="background-image: url('<?=base_url('assets/assets/images/'.$project['logo'])?>');">

                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nature Du Projet</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['nature_du_projet']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Secteur D'Activité</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['secteur_activite']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Branche</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['branche']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Raison Sociale</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['raison_sociale']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Forme Juridique</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['forme_juridique']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Siége Sociale</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['siege_sociale']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Valeurs</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['valeurs']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Missions</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['missions']?>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Services</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['services']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Objectifs</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['objectifs']?>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Impacts</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['impacts']?></div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Innovation</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['innovation']?>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="dashboard__form dashboard__form__margin">Nos Cibles</div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="dashboard__form dashboard__form__margin"><?=$project['cibles']?>
                                       </div>
                                    </div>
                                </div>
                                <div class="blogarea__2 sp_top_100 sp_bottom_100">
                                            <div class="container">
                                                <div class="row">

                                                    <div class="col-xl-12 col-lg-12">

                                                        
                                                        <div class="blog__details__content__wraper">
                                                       
                                                            <div>
                                                            <div class="detail-item">
                                                                    <div class="block-item" onclick="getElementDetails('#members_details')">
                                                                        <div class="block-item-title"> 
                                                                        
                                                                            <div class="block-item-image" style="background-image: url('<?=base_url('public/new/img/icon/members.png')?>');">

                                                                            </div> 
                                                                            <div>
                                                                                Membres
                                                                            </div>   
                                                                        </div>
                                                                        <div>
                                                                        <i class="icofont-rounded-down"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div  class="block-item-content collapse" id="members_details">
                                                                    <?php
                                                                    foreach($membres as $m){
                                                                
                                                                ?>
                                                                                <div class="detail-item">
                                                                                    <div class="block-item" onclick="getElementDetails('#etudiant-content-<?=$m['id']?>')">
                                                                                        <div class="block-item-title"> 
                                                                                        <?php
                                                                                                  $photo = base_url('assets/assets/images/'.$m['profile_pict']);
                                                                                        ?>
                                                                                            <div class="block-item-image" style="background-image: url('<?=$photo?>');">

                                                                                            </div> 
                                                                                            <div>
                                                                                                <?=$m['nom']?><?=$m['prenom']?><?php if($m['porteur_project']){ echo "(Porteur De Projet)"; }  ?>

                                                                                            </div>   
                                                                                        </div>
                                                                                        <div>
                                                                                        <i class="icofont-rounded-down"></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div  class="block-item-content collapse" id="etudiant-content-<?=$m['id']?>">
                                                                                            <div class="row">
                                   
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Nom</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['nom']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Prenom</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['prenom']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Cin</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['cin']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Email</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['email']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Phone Number</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['phone']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Etablissement</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['etablissement']?></div>
                                                                                                </div>
                                                                                                <div class="col-lg-4 col-md-4">
                                                                                                    <div class="dashboard__form dashboard__form__margin">Niveau</div>
                                                                                                </div>
                                                                                                <div class="col-lg-8 col-md-8">
                                                                                                    <div class="dashboard__form dashboard__form__margin"><?=$m['niveau']?></div>
                                                                                                </div>
                                                                                            </div>
                                                                                    </div>   
                                                                                </div> 
                                                                                <?php
                                                                                    }
                                                                                ?>
                                                                            
                                                                     </div>   
                                                                </div>
                                                                
                                                                
                                                                        
                                                            </div>
                                                            

                                                                        
                                                        </div>
                                                    </div>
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