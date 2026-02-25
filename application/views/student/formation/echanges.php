<style>
    .message-file{
        display: block;
    padding: 10px 15px;
    border-radius: 5px;
    background: var(--darkdeep3);
    color: var(--blackColor);
    font-size: 14px;
    line-height: 26px;
}
    
</style>
<?php
$echanges = $info['echanges'];
function getNomSenderExchange($e){
    if($e['nom_student'] && $e['prenom_student']){
            return $e['nom_student'] .' '.$e['prenom_student'];
    }
    else{
        return $e['nom_teacher'] .' '.$e['prenom_teacher'];
        
    }
}
?>

<ul>
    <?php
        $currentUserId =$this->session->userdata()['logged']['id'];
        print_r($currentUserId);
        foreach($echanges as $e){

            $userPhoto = base_url('assets/assets/images/'.$e['profile_picture']);
    ?>
     <?php
     if($e['sender']!=$currentUserId){
        ?>
  <li>
    <div class="dashboard__meessage__sent__item__img">
      <img style="width: 40px;" loading="lazy" src="<?=$userPhoto?>" alt="">
    </div>
    <div class="dashboard__meessage__sent__item__content">
         <span> <?=getNomSenderExchange($e)?> </span>
      <p style="min-width: 300px;"><?=$e['comment']?></p>
      <?php
                    if($e['rapport']){
                ?>
                <div class="message-file">
                    
                    <div class="activity-file" style="width: 20% !important;">
                        <img style="max-width: 100%;" src="<?=base_url('public/new/img/thumbnails/document-thumbnail.png')?>" alt="">
                        <div class="activity-file-action">
                                <a download="<?=$e['rapport']?>" href="<?=base_url('assets/assets/images/'.$e['rapport'])?>" style="font-size: 1rem;color: var(--greencolor2);">
                                    <i class="icofont-download"></i>
                                </a>
                        </div>
                    </div>
                </div>
                <?php
                
                    }
                ?>
      <span class="time"><?=$e['number_of_days']?></span>
      
     
    </div>
  </li>
  <?php  
     }else{
  ?>
  <li class="dashboard__meessage__sent__item">
        
        <div class="dashboard__meessage__sent__item__content">
            <span> Vous </span>
            <p style="min-width: 300px;"><?=$e['comment']?></p>
            <?php
                    if($e['rapport']){
                ?>
                <div class="message-file">
                    
                    <div class="activity-file" style="width: 20% !important;">
                        <img style="max-width: 100%;" src="<?=base_url('public/new/img/thumbnails/document-thumbnail.png')?>" alt="">
                        <div class="activity-file-action">
                                <a download="<?=$e['rapport']?>" href="<?=base_url('assets/assets/images/'.$e['rapport'])?>" style="font-size: 1rem;color: var(--greencolor2);">
                                    <i class="icofont-download"></i>
                                </a>
                        </div>
                    </div>
                </div>
                <?php
                
                    }
                ?>
            
            <span class="time"><?=$e['number_of_days']?></span>
        
        
        </div>
        <div class="dashboard__meessage__sent__item__img">
            <img style="width: 40px;" loading="lazy" src="<?=$userPhoto?>" alt="">
        </div>
  </li>
  <?php
        }
        }
  ?>
  
</ul>