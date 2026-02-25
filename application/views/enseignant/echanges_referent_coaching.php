<?php
    $referent = $info['referent'];
    $members = $info['members'];
    $members[]=$referent;
    $seance = $info['seance'];
    function upperCaseName($etudiant){
        return ucfirst($etudiant['nom'])." ".ucfirst($etudiant['prenom']);
    }
    function getEtudiantNames($etudiants){
        if(count($etudiants)>3){
            $autres = count($etudiants)-2;
            return implode(",",array_map('upperCaseName',array_splice($etudiants,2))).' et '.$autres.' Autres';
        }
        else{
            return implode(",",array_map('upperCaseName',$etudiants)); 
        }
    }
    function getImageFullUrl($etudiant){
        return base_url('assets/assets/images/'.trim($etudiant['profile_picture']));
    }
    function getEtudiantPhotos($etudiant){
        if(count($etudiant)>3){
            return array_map('getImageFullUrl',array_splice($etudiant,3));
        }
        else{
            return array_map('getImageFullUrl',$etudiant); 
        }
    }   
    function getWidthProfilePicture($etudiants){
        if(count(getEtudiantPhotos($etudiants))>2){
            return '15%';
        }
        else{
            return '10%';
        }
    }
    $etudiantsNames = getEtudiantNames($members);


?>

<div class="col-xl-9 col-lg-9 col-md-12">
    <div class="dashboard__message__content__main">
        <div class="dashboard__message__content__main__title dashboard__message__content__main__title__2">
            <h3>Messages</h3>
            
        </div>
        <div class="dashboard__meessage__wraper">
            <div class="row">
            
                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                    <div class="dashboard__meessage__content__wrap">
                        <div class="dashboard__meessage__profile" style="padding-left: 100px !important;">
                            <div class="dashboard__meessage__profile__img">
                                <?php
                                            $photos = getEtudiantPhotos($members);
                                            $widthOffset = 2;
                                ?>    
                                <?php
                                    for($i=0;$i<count($photos);$i++){
                                        $photo = $photos[$i];
                                ?>
                                  <img loading="lazy" style="left: <?=((count($photos)-($i+1))*$widthOffset)?>%;"  src="<?=$photo?>" alt="">
                                <?php
                                         }
                                ?>                           
                                 </div>  
                            <div class="dashboard__meessage__profile__meta">
                                <h5><?=$etudiantsNames?></h5>
                                <p>Vous Pouvez Envoyer Des Messages ,Echanger De Fichiers</p>
                            </div> 
                       
                        </div>
                        <div class="dashboard__meessage__sent" id="echange_content">
                                         
                        </div>
                        <div class="dashboard__meessage__input">
                            <form id="createEchangeForm" action="<?=base_url('seance/createEchangeEnseignant')?>"  enctype="multipart/form-data" accept-charset="utf-8">
                                <input type="file" name="rapport" id="rapport_input" hidden>
                                <input type="hidden" name="seance_id" value="<?=$seance['id']?>" hidden>
                                <input type="text" placeholder="Type something" name="comment">
                                <i class="icofont-attachment attachment" onclick="openFileChooser('#rapport_input')" aria-hidden="true"></i>
                                <button class="submit"><i class="icofont-arrow-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function reloadEchanges(){
        overlayOn()
        $('#echange_content').load('<?=base_url('seance/getEchangesCoaching/'.$seance['id'])?>',complete=>{
            overlayOff()
        })


    }
    window.addEventListener('load',()=>{
        reloadEchanges()

    })
    function openFileChooser(fileInputId){
            const fileInput =document.querySelector(fileInputId)
            fileInput.click()
            fileInput.addEventListener('change',e=>{
                const file =(fileInput.files && fileInput.files.length )?fileInput.files[0]:"Veiller Choisir Un Fichier"
             
             
            })
    }
    window.addEventListener('load',e=>{
        $('#createEchangeForm').unbind('submit').on('submit',function(e){
            e.preventDefault()
            const action = $('#createEchangeForm').attr('action')
            const formData = new FormData(this)
            fetch(action,{
                method:'POST',
                body:formData
            }).then(data=>{
                return data.json()
            }).then(data=>{
                    if(data.success){
                        Swal.fire({
                                icon:'success' ,
                                title: 'Succés',
                                text: data.message
                        });  
                        reloadEchanges()
                    }
                    else{
                        Swal.fire({
                                icon:'error' ,
                                title: 'Erreur',
                                text: data.message
                        });  
                    }
                    overlayOff()
                })



        })


    })
    
</script>