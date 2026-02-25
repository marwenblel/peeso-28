<?php
    $coaching=$info['coaching'];

?>


<div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper">
                                    <div style="display: flex;align-items: center; justify-content:space-between;width: 100%;">
                                            <h4>Evaluation</h4> 
                                            
                                        </div>
                                    <div class="blogarea__2 sp_top_100 sp_bottom_100">
                                            <div class="container">
                                                <div class="row">

                                                    <div class="col-xl-12 col-lg-12">

                                                        
                                                        <div class="blog__details__content__wraper">
                                                       
                                                            <div>
                                                                <?php
                                                                    foreach($coaching as $f){
                                                                
                                                                ?>
                                                                <div class="detail-item">
                                                                    <div class="block-item" onclick="getElementDetails('#formation-content-<?=$f['id']?>')">
                                                                        <div class="block-item-title"> 
                                                                        <?php
                                                                        if($f['thumbnail']){
                                                                            $photo = base_url('assets/assets/images/'.$f['thumbnail']) ;
                                                                        }
                                                                        else{
                                                                            $photo = base_url('public/new/img/grid/grid_1.png') ;
                                                                        }
                                                                        ?>
                                                                            <div class="block-item-image" style="background-image: url('<?=$photo?>');">

                                                                            </div> 
                                                                            <div>
                                                                                <?=$f['nom']?>
                                                                            </div>   
                                                                        </div>
                                                                        <div>
                                                                        <i class="icofont-rounded-down"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div data-callback="getDetailsFormation" data-formation="<?=$f['id']?>" class="block-item-content collapse" id="formation-content-<?=$f['id']?>">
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
<script>
    var callbacks = {
        getDetailsFormation:(targetId)=>{
            const seanceId = $(targetId).data('coaching')
            return new Promise((resolve,reject)=>{
                $(targetId).load('<?=base_url('evaluationCoaching/getDetailsSeance')?>/'+seanceId,(complete)=>{
                    resolve()
                })
            })

        },
        getDetailsEvaluationChaude:(targetId)=>{
            const seanceId = $(targetId).data('seance')
            return new Promise((resolve,reject)=>{
                $(targetId).load('<?=base_url('evaluationCoaching/getDetailsEvaluationChaude')?>/'+seanceId,(complete)=>{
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
