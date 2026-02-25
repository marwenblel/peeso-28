<?php 
    $etabs = $this->model_etablissement->getEtablissementActive();
?>
<style>
    /* Parent container */
/* .container {
    position: relative;
    width: 100%;
    height: auto;
    overflow: hidden;
    margin-left: 0%;
} */

/* Form steps */
.formstep {
    position: absolute;
    top: 0;
    left: 100%; /* Default off-screen */
    width: 100%;
    transition: all 0.5s ease-in-out;
}

#formstep-1 {
    left: 0%;
}

#formstep-2 {
    left: 100%;
}

#formstep-3 {
    left: 200%;
}

#formstep-4 {
    left: 300%;
}

#formstep-5 {
    left: 400%;
}

#formstep-6 {
    left: 500%;
}

#formstep-7 {
    left: 600%;
}


    .container_enq{
        margin-left: 0%;
        width: 1120px;
    }
    @media (min-width: 1012px) and (max-width: 1500px) {
        .container_enq{
        margin-left: 1%;
        margin-right: 2%;
        width: 995px;
    }
    }

</style>
<div class="loginarea sp_top_100 sp_bottom_100">
            <div class="container_enq">
                <div class="row">
                    <div class="col-xl-12 col-md-12 offset-md-2">
                        <div class="loginarea__wraper">
                           
                            <div class="login__heading" style="display: flex;align-items: centre;justify-content: space-between;">
                                    <h5 class="login__title">Enquête De Satisfaction</h5>
                                    <button id="step-changer-back" data-step="1" style="border: none;height: 50px;width: 50px; border-radius: 50%;display: none;" >
                                        <i class="icofont-reply"></i>
                                    </button>
                                    
                                
                              
                            </div>



                            <form method="post" id="enqueteSatisfactionForm" action="<?=base_url('Enquete_satisfaction/createEnquete')?>" enctype="multipart/form-data" accept-charset="utf-8">
                                <div class="row" style="position:relative;min-height: 810px;overflow-x: hidden;">
                                    <div class="row formstep" id="formstep-1" data-step="1">
                                        <div class="col-xl-6">
                                            <div  class="login__form">
                                                <label class="form__label">Nom et Prénom *</label>
                                                <input class="common__login__input" name="nom" type="nom" placeholder="Nom et Prénom">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Genre *</label>
                                                                            
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_member" type="radio" name="genre" value="Homme" id="genre_homme"  checked="">
                                                        <label style="margin-bottom: 0px;" for="genre_homme">Homme</label>
                                                    </div>
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_member" name="genre" value="Femme" id="genre_femme">
                                                        <label style="margin-bottom: 0px;" for="genre_femme">Femme</label><br>
                                                    </div>
                                                </div>
                                                        
                                                        
                                    
                                            </div>
                                        </div> 
                                        <div class="col-xl-6">
                                            <div  class="login__form">
                                                <label class="form__label">Numéro de Téléphone*</label>
                                                <input class="common__login__input" name="telephone" type="telephone" placeholder="Numéro de Téléphone">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Date de naissance *</label>
                                                <input class="common__login__input" name="date_naissance" type="date" placeholder="Date de naissance">

                                            </div>
                                        </div>   
                                        
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Gouvernorat de résidence *</label>
                                                <select class="common__login__input" name="gov_res" id="gov_res">
                                                    <option value="Ariana">Ariana</option>
                                                    <option value="Béja">Béja</option>
                                                    <option value="Ben Arous">Ben Arous</option>
                                                    <option value="Bizerte">Bizerte</option>
                                                    <option value="Gabès">Gabès</option>
                                                    <option value="Gafsa">Gafsa</option>
                                                    <option value="Jendouba">Jendouba</option>
                                                    <option value="Kairouan">Kairouan</option>
                                                    <option value="Kesserine">Kesserine</option>
                                                    <option value="Kébili">Kébili</option>
                                                    <option value="Le Kef">Le Kef</option>
                                                    <option value="Mahdia">Mahdia</option>
                                                    <option value="La Manouba">La Manouba</option>
                                                    <option value="Médenine">Médenine</option>
                                                    <option value="Monastir">Monastir</option>
                                                    <option value="Nabeul">Nabeul</option>
                                                    <option value="Sfax">Sfax</option>
                                                    <option value="Sidi Bouzid">Sidi Bouzid</option>
                                                    <option value="Siliana">Siliana</option>
                                                    <option value="Sousse">Sousse</option>
                                                    <option value="Tataouine">Tataouine</option>
                                                    <option value="Tozeur">Tozeur</option>
                                                    <option value="Tunis">Tunis</option>
                                                    <option value="Zaghouan">Zaghouan</option>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Votre adresse E-Mail *</label>
                                                <input class="common__login__input" name="email" type="text" placeholder="Adresse e-mail">

                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Etablissement d'origine *</label>
                                                <select class="common__login__input" name="etablissement_id"   id="etablissement_id">
                                                    <?php foreach($etabs as $e): ?> 
                                                        <option value="<?=$e['id']?>"> <?=$e['nom']?> </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Niveau d'étude *</label>
                                                <select class="common__login__input" name="niveau" id="niveau">
                                                    <option value="1ère année">1ère année</option>
                                                    <option value="2ème année">2ème année</option>
                                                    <option value="3ème année">3ème année</option>
                                                    <option value="4ème année">4ème année</option>
                                                    <option value="5ème année">5ème année</option>
                                                    <option value="Master1">Master1</option> 
                                                    <option value="Master2">Master2</option> 
                                                    <option value="Doctorat">Doctorat</option> 
                                                    <option value="Diplômé">Diplômé (e)</option>              
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Spécialité *</label>
                                                <input class="common__login__input" name="specialite" type="text" placeholder="Spécialité">
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Dans quel programme vous avez participé? *</label>
                                                <div class="form__check">
                                                    <input id="formations" type="checkbox" name="formations" value="Formations">
                                                    <label for="formations"> Formations</label>
                                                </div>
                                                <div class="form__check">
                                                    <input id="certifications" type="checkbox" name="certifications" value="Certifications">
                                                    <label for="certifications"> Certifications</label>
                                                </div>
                                                <div class="form__check">
                                                    <input id="salon_emploi_journee_carriere" type="checkbox" name="salon_emploi_journee_carriere" value="Salon d'emploi/journée carrières">
                                                    <label for="salon_emploi_journee_carriere"> Salon d'emploi/journée carrières</label>
                                                </div>
                                            </div>
                                        </div> 

                                        <div class="login__button">
                                                <a class="default__button step-changer" id="step-changer-1" data-step="1"  href="#" >Suivant</a>
                                        </div>   
                                    </div>
                                    <div class="row formstep" id="formstep-2" data-step="2">
                                        <div class="col-xl-12">
                                            <div class="login__form">
                                                <label class="form__label">Formations: *</label>
                                                                            
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_participation" type="radio" name="formation" value="oui" id="formation_oui">
                                                        <label style="margin-bottom: 0px;" for="formation_oui">Oui</label>
                                                    </div>
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_participation" name="formation" value="non" id="formation_non" checked>
                                                        <label style="margin-bottom: 0px;" for="formation_non">Non</label><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="row" id="formation_details" style="display:none;margin-top: 15px;">
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Dans quelle activité de formation avez-vous participé? *</label>
                                                    <div class="form__check">
                                                        <input id="tech_rech" type="checkbox" name="tech_rech" value="Techniques de recherche d'emploi: CV et entretien d'embauche">
                                                        <label for="tech_rech">Techniques de recherche d'emploi: CV et entretien d'embauche</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="tech_com" type="checkbox" name="tech_com" value="Techniques de communication">
                                                        <label for="tech_com"> Techniques de communication</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="mark_deg" type="checkbox" name="mark_deg" value="Marketing digital">
                                                        <label for="mark_deg"> Marketing digital</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="autocad" type="checkbox" name="autocad" value="Autocad 3D">
                                                        <label for="autocad"> Autocad 3D</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="design_think" type="checkbox" name="design_think" value="Design thinking">
                                                        <label for="design_think"> Design thinking</label>
                                                    </div><div class="form__check">
                                                        <input id="lang_ang" type="checkbox" name="lang_ang" value="Langue anglaise">
                                                        <label for="lang_ang"> Langue anglaise</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="test_comp" type="checkbox" name="test_comp" value="Test de compétences">
                                                        <label for="test_comp"> Test de compétences</label>
                                                    </div><div class="form__check">
                                                        <input id="microsoft" type="checkbox" name="microsoft" value="Microsoft">
                                                        <label for="microsoft"> Microsoft</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="lang_fran" type="checkbox" name="lang_fran" value="Langue française">
                                                        <label for="lang_fran"> Langue française</label>
                                                    </div><div class="form__check">
                                                        <input id="agile_leader" type="checkbox" name="agile_leader" value="Agile Leader Professional">
                                                        <label for="agile_leader"> Agile Leader Professional</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="intel_art" type="checkbox" name="intel_art" value="Intelligence artificielle">
                                                        <label for="intel_art"> Intelligence artificielle</label>
                                                    </div><div class="form__check">
                                                        <input id="busi_intel" type="checkbox" name="busi_intel" value="Business Intelligence Analyst">
                                                        <label for="busi_intel"> Business Intelligence Analyst</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="autre_formation" type="checkbox" name="autre_formation" value="">
                                                        <label for="autre_formation">Autre</label>
                                                    </div>
                                                    <div id="autre_input_container" style="display: none;">
                                                        <input id="autre_input" type="text" name="autre_input" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Mode de formation *</label>
                                                    <div style="display:flex;align-items: center;gap: 5px;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_type_projet" type="radio" name="mode_formation" value="Présential" id="presential" checked="">
                                                            <label style="margin-bottom: 0px;" for="presential">Présential</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_type_projet" name="mode_formation" value="En ligne" id="en_ligne">
                                                            <label style="margin-bottom: 0px;" for="en_ligne">En ligne</label><br>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_type_projet" name="mode_formation" value="Auto-formation (via une plateforme)" id="auto_forma">
                                                            <label style="margin-bottom: 0px;" for="auto_forma">Auto-formation (via une plateforme)</label><br>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Activité de formation organisée par 4C de: *</label>
                                                    <select class="common__login__input" name="formation_organisee_par"   id="formation_organisee_par">
                                                        <?php
                                                            foreach($etabs as $e){                                                          ?> 
                                                        <option value="<?=$e['id']?>"> <?=$e['nom']?> </option>
                                                                <?php
                                                                }
                                                                ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Année de la formation *</label>
                                                    <select class="common__login__input" name="annee_formation" id="annee_formation">
                                                        <option value="2021">2021</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2024">2024</option>
                                                        <option value="2025">2025</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Niveau général de satisfaction sur le déroulement et le contenu des activités de formations organisées: *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction" value="Très satisfaisante" id="programme_tres_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="programme_tres_satisfaisante">Très satisfaisante</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction" value="satisfaisante" id="programme_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="programme_satisfaisante">satisfaisante</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction" value="Insatisfaisante" id="programme_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="programme_insatisfaisante">Insatisfaisante</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction" value="Très Insatisfaisante" id="programme_tres_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="programme_tres_insatisfaisante">Très Insatisfaisante</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction" value="Neutre" id="neutre">
                                                            <label style="margin-bottom: 0px;" for="neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Niveau général de satisfaction des compétences et des connaissances acquises suite aux formations organisées *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_competance" value="Très satisfaisante" id="competance_tres_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_tres_satisfaisante">Très satisfaisante</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_competance" value="satisfaisante" id="competance_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_satisfaisante">satisfaisante</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction_competance" value="Insatisfaisante" id="competance_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_insatisfaisante">Insatisfaisante</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_competance" value="Très Insatisfaisante" id="competance_tres_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_tres_insatisfaisante">Très Insatisfaisante</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_competance" value="Neutre" id="competance_neutre">
                                                            <label style="margin-bottom: 0px;" for="competance_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">
                                                <div class="login__form">
                                                    <label class="form__label">Quel est le niveau d'évolution de vos compétences après la participation aux formations? *</label>
                                                    <select class="common__login__input" name="niveau_evaluation" id="niveau_evaluation">
                                                        <option value="0%">0%</option>
                                                        <option value="10%">10%</option>
                                                        <option value="20%">20%</option>
                                                        <option value="30%">30%</option>
                                                        <option value="40%">40%</option>
                                                        <option value="50%">50%</option>
                                                        <option value="60%">60%</option>
                                                        <option value="70%">70%</option>
                                                        <option value="80%">80%</option>
                                                        <option value="90%">90%</option>
                                                        <option value="100%">100%</option>
                                                    </select>
                                                </div>
                                            </div>         
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Quel était le degrés d'impact des acquis des formations sur l'amélioration de vos compétences académiques? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="degree_satisfaction" value="Très satisfaisant" id="degree_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="degree_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="degree_satisfaction" value="satisfaisante" id="degree_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="degree_satisfaisant">satisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="degree_satisfaction" value="Insatisfaisant" id="degree_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="degree_insatisfaisant">Insatisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="degree_satisfaction" value="Très Insatisfaisant" id="degree_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="degree_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="degree_satisfaction" value="Neutre" id="neutre">
                                                            <label style="margin-bottom: 0px;" for="neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Quel était le degrés d'impact des acquis des formations sur l'amélioration de vos compétences professionnelles? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_acquis" value="Très satisfaisant" id="acquis_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="acquis_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_acquis" value="satisfaisante" id="acquis_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="acquis_satisfaisant">satisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction_acquis" value="Insatisfaisant" id="acquis_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="acquis_insatisfaisant">Insatisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_acquis" value="Très Insatisfaisant" id="acquis_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="acquis_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_acquis" value="Neutre" id="acquis_neutre">
                                                            <label style="margin-bottom: 0px;" for="acquis_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>        
                                        </div>
                                        
                                        <div class="login__button">
                                                <a class="default__button step-changer" id="step-changer-2" data-step="2"  href="#" >Suivant</a>
                                        </div> 
                                    </div> 
                                    <div class="row formstep" id="formstep-3" data-step="3">
                                        <div class="col-xl-12" id="exam_certif">
                                            <div class="login__form">
                                                <label class="form__label">Participations aux examens de certification: *</label>                         
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_idee_projet" type="radio" name="parti_exam" value="oui" id="parti_exam_oui" >
                                                        <label style="margin-bottom: 0px;" for="parti_exam_oui">Oui</label>
                                                    </div>
                                                
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_idee_projet" name="parti_exam" value="non" id="parti_exam_non" checked="">
                                                        <label style="margin-bottom: 0px;" for="parti_exam_non">Non</label><br>
                                                    </div>
                                                </div>   
                                            </div>
                                            <div class="row" id="certif_details" style="display:none;margin-top:15px;" >
                                                <div class="row">
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Dans quelle activité de certification avez-vous participé? *</label>
                                                            <div class="form__check">
                                                                <input id="tech_com_certif" type="checkbox" name="tech_com_certif" value="Techniques de communication">
                                                                <label for="tech_com_certif"> Techniques de communication</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="mark_deg_certif" type="checkbox" name="mark_deg_certif" value="Marketing digital">
                                                                <label for="mark_deg_certif"> Marketing digital</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="autocad_certif" type="checkbox" name="autocad_certif" value="Autocad 3D">
                                                                <label for="autocad_certif"> Autocad 3D</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="design_think_certif" type="checkbox" name="design_think_certif" value="Design thinking">
                                                                <label for="design_think_certif"> Design thinking</label>
                                                            </div><div class="form__check">
                                                                <input id="lang_ang_certif" type="checkbox" name="lang_ang_certif" value="Langue anglaise">
                                                                <label for="lang_ang_certif"> Langue anglaise</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="test_comp_certif" type="checkbox" name="test_comp_certif" value="Test de compétences">
                                                                <label for="test_comp_certif"> Test de compétences</label>
                                                            </div><div class="form__check">
                                                                <input id="microsoft_certif" type="checkbox" name="microsoft_certif" value="Microsoft">
                                                                <label for="microsoft_certif"> Microsoft</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="lang_fran_certif" type="checkbox" name="lang_fran_certif" value="Langue française">
                                                                <label for="lang_fran_certif"> Langue française</label>
                                                            </div><div class="form__check">
                                                                <input id="agile_leader_certif" type="checkbox" name="agile_leader_certif" value="Agile Leader Professional">
                                                                <label for="agile_leader_certif"> Agile Leader Professional</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="intel_art_certif" type="checkbox" name="intel_art_certif" value="Intelligence artificielle">
                                                                <label for="intel_art_certif"> Intelligence artificielle</label>
                                                            </div><div class="form__check">
                                                                <input id="busi_intel_certif" type="checkbox" name="busi_intel_certif" value="Business Intelligence Analyst">
                                                                <label for="busi_intel_certif"> Business Intelligence Analyst</label>
                                                            </div>
                                                            <div class="form__check">
                                                                <input id="autre_certif" type="checkbox" name="autre_certif" value="">
                                                                <label for="autre_certif">Autre</label>
                                                            </div>
                                                            <div id="autre_input_container_certif" style="display: none;">
                                                                <input id="autre_input_certif" name="autre_input_certif" type="text" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Mode de passage d'examen de certification : *</label>
                                                            <div style="display:flex;align-items: center;gap: 5px;">
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_type_projet" type="radio" name="mode_certif" value="Passage d'examen écrit en mode présentiel" id="presential_certif" checked="">
                                                                    <label style="margin-bottom: 0px;" for="presential_certif">Passage d'examen écrit en mode présentiel</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio" class="input_type_projet" name="mode_certif" value="En ligne (via une plateforme)" id="en_ligne_certif">
                                                                    <label style="margin-bottom: 0px;" for="en_ligne_certif">En ligne (via une plateforme)</label><br>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Activité de certification organisée par 4C de: *</label>
                                                            <select class="common__login__input" name="certif_organisee_par"   id="certif_organisee_par">
                                                                <?php foreach($etabs as $e):?> 
                                                                    <option value="<?=$e['id']?>"> <?=$e['nom']?> </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Année de participation à la certification *</label>
                                                            <select class="common__login__input" name="annee_certif" id="annee_certif">
                                                                <option value="2021">2021</option>
                                                                <option value="2022">2022</option>
                                                                <option value="2023">2023</option>
                                                                <option value="2024">2024</option>
                                                                <option value="2025">2025</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Niveau général de satisfaction sur le déroulement et le contenu des activités des certification organisées: *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_certif" value="Très satisfaisant" id="certif_tres_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="certif_tres_satisfaisante">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_certif" value="satisfaisant" id="certif_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="certif_satisfaisante">satisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction_certif" value="Insatisfaisant" id="certif_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="certif_insatisfaisante">Insatisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_certif" value="Très Insatisfaisant" id="certif_tres_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="_tres_insatisfaisante">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_certif" value="Neutre" id="certif_neutre">
                                                            <label style="margin-bottom: 0px;" for="certif_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Niveau général de satisfaction des compétences et des connaissances acquises suite aux examens de certificatio *</label>
                                                                                        
                                                            <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_competance_certif" value="Très satisfaisant" id="competance_certif_tres_satisfaisante">
                                                                    <label style="margin-bottom: 0px;" for="competance_certif_tres_satisfaisante">Très satisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio" class="input_satisfaction" name="satisfaction_competance_certif" value="satisfaisane" id="competance_certif_satisfaisante">
                                                                    <label style="margin-bottom: 0px;" for="competance_certif_satisfaisante">satisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction_competance_certif" value="Insatisfaisant" id="competance_certif_insatisfaisante">
                                                                    <label style="margin-bottom: 0px;" for="competance_certif_insatisfaisante">Insatisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_competance_certif" value="Très Insatisfaisant" id="competance_certif_tres_insatisfaisante">
                                                                    <label style="margin-bottom: 0px;" for="competance_certif_tres_insatisfaisante">Très Insatisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_competance_certif" value="Neutre" id="competance_certif_neutre">
                                                                    <label style="margin-bottom: 0px;" for="competance_certif_neutre">Neutre</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Avez-vous réussi (e) à l'examen de certification? *</label>
                                                            <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                <input class="input_satisfaction" type="radio" name="reussite_certif" value="Oui" id="reussite_certif_oui">
                                                                <label style="margin-bottom: 0px;" for="reussite_certif_oui">Oui</label>
                                                            </div>
                                                            <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                <input class="input_satisfaction" type="radio" name="reussite_certif" value="Non" id="reussite_certif_non">
                                                                <label style="margin-bottom: 0px;" for="reussite_certif_non">Non</label>
                                                            </div>
                                                        </div>
                                                    </div>   
                                                    <div class="col-xl-6"></div>      
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Quel était le degrés d'impact des acquis des certifications sur l'amélioration de vos compétences académiques?  *</label>
                                                                                        
                                                            <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="degree_satisfaction_certif" value="Très satisfaisant" id="degree_certif_tres_satisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="degree_certif_tres_satisfaisant">Très satisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio" class="input_satisfaction" name="degree_satisfaction_certif" value="satisfaisante" id="degree_certif_satisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="degree_certif_satisfaisant">satisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio"  class="input_programme_insatisfaisante" name="degree_satisfaction_certif" value="Insatisfaisant" id="degree_certif_insatisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="degree_certif_insatisfaisant">Insatisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="degree_satisfaction_certif" value="Très Insatisfaisant" id="degree_certif_tres_insatisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="degree_certif_tres_insatisfaisant">Très Insatisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="degree_satisfaction_certif" value="Neutre" id="degree_certif_neutre">
                                                                    <label style="margin-bottom: 0px;" for="degree_certif_neutre">Neutre</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6">
                                                        <div class="login__form">
                                                            <label class="form__label">Quel était le degrés d'impact des acquis des certifications sur l'amélioration de vos compétences professionnelles? *</label>
                                                                                        
                                                            <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_acquis_certif" value="Très satisfaisant" id="acquis_certif_tres_satisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="acquis_certif_tres_satisfaisant">Très satisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio" class="input_satisfaction" name="satisfaction_acquis_certif" value="satisfaisante" id="acquis_certif_satisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="acquis_certif_satisfaisant">satisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                                    <input type="radio"  class="input_programme_insatisfaisante" name="satisfaction_acquis_certif" value="Insatisfaisant" id="acquis_certif_insatisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="acquis_certif_insatisfaisant">Insatisfaisant</label><br>

                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_acquis_certif" value="Très Insatisfaisant" id="acquis_certif_tres_insatisfaisant">
                                                                    <label style="margin-bottom: 0px;" for="acquis_certif_tres_insatisfaisant">Très Insatisfaisant</label>
                                                                </div>
                                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                                    <input class="input_satisfaction" type="radio" name="satisfaction_acquis_certif" value="Neutre" id="acquis_certif_neutre">
                                                                    <label style="margin-bottom: 0px;" for="acquis_certif_neutre">Neutre</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>        
                                                </div>
                                            </div>
                                        </div>  
                                        <div class="login__button">
                                            <a class="default__button step-changer" id="step-changer-3" data-step="3"  href="#" >Suivant</a>
                                        </div>
                                    </div>
                                    <div class="row formstep" id="formstep-4" data-step="4">
                                        <div class="col-xl-12" id="service_accomp">
                                            <div class="login__form">
                                                <label class="form__label">Avez-vous bénéficié des services d'accompagnement du 4C? *</label>                         
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_idee_projet" type="radio" name="benef_service_accomp" value="oui" id="service_accomp_oui">
                                                        <label style="margin-bottom: 0px;" for="service_accomp_oui">Oui</label>
                                                    </div>
                                                
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_idee_projet" name="benef_service_accomp" value="non" id="service_accomp_non" checked="">
                                                        <label style="margin-bottom: 0px;" for="service_accomp_non">Non</label><br>
                                                    </div> 
                                                </div>  
                                            </div>
                                        </div> 
                                        <div class="row" id="accomp_details" style="display:none;margin-top: 15px;">
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Est-ce que vous avez bénéficié d'un de ces types d'accompagnement*</label>
                                                    <div class="form__check">
                                                        <input id="conseil_accomp" type="checkbox" name="conseil_accomp" value="Conseil">
                                                        <label for="conseil_accomp"> Conseil</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="coaching_accomp" type="checkbox" name="coaching_accomp" value="Coaching">
                                                        <label for="coaching_accomp">Coaching</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="mentorat_accomp" type="checkbox" name="mentorat_accomp" value="Mentorat">
                                                        <label for="mentorat_accomp"> Mentorat</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="relation_str_appui_accomp" type="checkbox" name="relation_str_appui_accomp" value="Mise en relation avec les structures d'appui a l'employabilité">
                                                        <label for="relation_str_appui_accomp">Mise en relation avec les structures d'appui a l'employabilité</label>
                                                    </div><div class="form__check">
                                                        <input id="assistance_accomp" type="checkbox" name="assistance_accomp" value="Assistance pour la préparation aux salons/évènements">
                                                        <label for="assistance_accomp"> Assistance pour la préparation aux salons/évènements</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="autre_accomp" type="checkbox" name="autre_accomp" value="">
                                                        <label for="autre_accomp">Autre</label>
                                                    </div>
                                                    <div id="autre_input_container_accomp" style="display: none;">
                                                        <input id="autre_input_accomp" name="autre_input_accomp" type="text" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                    </div>
                                        
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Mode d'accompagnement : *</label>
                                                    <div style="display:flex;align-items: center;gap: 5px;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_type_projet" type="radio" name="mode_accomp" value="Présentiel" id="presential_accomp" checked="">
                                                            <label style="margin-bottom: 0px;" for="presential_accomp">Présentiel</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_type_projet" name="mode_accomp" value="En ligne" id="en_ligne_accomp">
                                                            <label style="margin-bottom: 0px;" for="en_ligne_accomp">En ligne</label><br>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Activité d'accompagnement assurée par 4C de: *</label>
                                                    <select class="common__login__input" name="accomp_organisee_par"   id="accomp_organisee_par">
                                                        <?php foreach($etabs as $e):?> 
                                                            <option value="<?=$e['id']?>"> <?=$e['nom']?> </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Année de participation à l'accompagnement: *</label>
                                                    <select class="common__login__input" name="annee_accomp" id="annee_accomp">
                                                        <option value="2021">2021</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2024">2024</option>
                                                        <option value="2025">2025</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Quel est le degré de satisfaction de l'accompagnement effectué? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_accomp" value="Très satisfaisant" id="accomp_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="accomp_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_accomp" value="satisfaisant" id="accomp_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="accomp_satisfaisant">satisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="satisfaction_accomp" value="Insatisfaisant" id="accomp_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="accomp_insatisfaisant">Insatisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_accomp" value="Très Insatisfaisant" id="accomp_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="accomp_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_accomp" value="Neutre" id="accomp_neutre">
                                                            <label style="margin-bottom: 0px;" for="accomp_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Les compétences acquises suite aux formations/certifications/accompagnement vous ont-elles aidé à trouver : *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="competance_acquises" value="Un stage" id="competance_acquise_tres_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_acquise_tres_satisfaisante">Un stage</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="competance_acquises" value="Un emploi" id="competance_acquise_satisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_acquise_satisfaisante">Un emploi</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_programme_insatisfaisante" name="competance_acquises" value="Des bourses de mobilité" id="competance_acquise_insatisfaisante">
                                                            <label style="margin-bottom: 0px;" for="competance_acquise_insatisfaisante">Des bourses de mobilité</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="competance_acquises" value="Neutre" id="competance_acquise_neutre">
                                                            <label style="margin-bottom: 0px;" for="competance_acquise_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Evènement auquel vous avez participé : *</label>
                                                    <div class="form__check">
                                                        <input id="salon_emploi_4c" type="checkbox" name="salon_emploi_4c" value="Salon d'emploi organisé par le 4C Université de Sousse">
                                                        <label for="salon_emploi_4c"> Salon d'emploi organisé par le 4C Université de Sousse</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="journee_carriere" type="checkbox" name="journee_carriere" value="Journée carrières organisée par le 4C Université de Sousse">
                                                        <label for="journee_carriere">Journée carrières organisée par le 4C Université de Sousse</label>
                                                    </div>
                                                    <div class="form__check">
                                                        <input id="autre_event" type="checkbox" name="autre_event" value="">
                                                        <label for="autre_event">Autre</label>
                                                    </div>
                                                    <div id="autre_input_container_event" style="display: none;">
                                                        <input id="autre_input_event" name="autre_input_event" type="text" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                    </div>
                                        
                                                </div>
                                            </div>         
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Source de recherche de stage/emploi: *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="source_emploi" value="4C de l'Université de Sousse" id="4c_univer_sousse">
                                                            <label style="margin-bottom: 0px;" for="4c_univer_sousse">4C de l'Université de Sousse</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="source_emploi" value="4C établissement universitaire" id="4c_etab_univer">
                                                            <label style="margin-bottom: 0px;" for="4c_etab_univer">4C établissement universitaire</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="source_emploi" value="Direction des études et de stage" id="direction_etude_stage">
                                                            <label style="margin-bottom: 0px;" for="direction_etude_stage">Direction des études et de stage</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="source_emploi" value="Recherche individuelle" id="rechreche_individuelle">
                                                            <label style="margin-bottom: 0px;" for="rechreche_individuelle">Recherche individuelle</label>
                                                        </div>
                                                        <div class="form__check">
                                                        <input id="autre_source" type="radio" name="source_emploi" value="">
                                                        <label for="autre_source">Autre</label>
                                                        </div>
                                                        <div id="autre_input_container_source" style="display: none;">
                                                            <input id="autre_input_source" name="source_emploi" type="text" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                        </div>
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Degré de satisfaction sur l'organisation effectué? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_organisation" value="Très satisfaisant" id="organisation_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="organisation_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_organisation" value="satisfaisante" id="organisation_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="organisation_satisfaisant">satisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="satisfaction_organisation" value="Insatisfaisant" id="organisation_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="organisation_insatisfaisant">Insatisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_organisation" value="Très Insatisfaisant" id="organisation_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="organisation_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_organisation" value="Neutre" id="organisation_neutre">
                                                            <label style="margin-bottom: 0px;" for="organisation_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Avez-vous été recruté (e) en stage/emploi: *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="recrute_stage" value="Oui: Stage" id="oui_stage">
                                                            <label style="margin-bottom: 0px;" for="oui_stage">Oui: Stage</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="recrute_stage" value="Oui: embauche" id="oui_embauche">
                                                            <label style="margin-bottom: 0px;" for="oui_embauche">Oui: embauche</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="recrute_stage" value="Non" id="non_stage_embauche">
                                                            <label style="margin-bottom: 0px;" for="non_stage_embauche">Non</label><br>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>         
                                        </div> 
                                        <div class="login__button">
                                            <a class="default__button step-changer" id="step-changer-4" data-step="4"  href="#" >Suivant</a>
                                        </div>
                                    </div>
                                    <div class="row formstep" id="formstep-5" data-step="5">
                                        <div class="col-xl-12" id="embauche">
                                            <div class="login__form">
                                                <label class="form__label">Embauche: *</label>
                                                                            
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_idee_projet" type="radio" name="embauchee" value="oui" id="embauche_oui">
                                                        <label style="margin-bottom: 0px;" for="embauche_oui">Oui</label>
                                                    </div>
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_idee_projet" name="embauchee" value="non" id="embauche_non"checked="">
                                                        <label style="margin-bottom: 0px;" for="embauche_non">Non</label><br>
                                                    </div> 
                                                </div>  
                                            </div>
                                        </div>  
                                        <div class="row" id="embauche_details" style="display:none;margin-top: 15px;">
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Dans quelle entreprise/association/fonction publique? *</label>
                                                    <div class="form__check">
                                                        <input id="quellle_entreprise" type="text" name="quelle_entreprise" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Quel poste avez-vous occupé? *</label>
                                                    <div class="form__check">
                                                        <input id="poste_occupe" type="text" name="poste_occupe" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Année d'embauche:*</label>
                                                    <select class="common__login__input" name="annee_embauche" id="annee_embauche">
                                                        <option value="2021">2021</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2024">2024</option>
                                                        <option value="2025">2025</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Quel est le degré de satisfaction de l'emploi occupé? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_emploi" value="Très satisfaisant" id="emploi_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="emploi_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_emploi" value="satisfaisant" id="emploi_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="emploi_satisfaisant">satisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="satisfaction_emploi" value="Insatisfaisant" id="emploi_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="emploi_insatisfaisant">Insatisfaisant</label><br>

                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_emploi" value="Très Insatisfaisant" id="emploi_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="emploi_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_emploi" value="Neutre" id="emploi_neutre">
                                                            <label style="margin-bottom: 0px;" for="emploi_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Quels sont les points à améliorer? *</label>
                                                    <div class="form__check">
                                                        <input id="point_ameliorer" type="text" name="point_ameliorer" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="login__button">
                                            <a class="default__button step-changer" id="step-changer-5" data-step="5"  href="#" >Suivant</a>
                                        </div>
                                    </div>
                                    <div class="row formstep" id="formstep-6" data-step="6">
                                        <div class="col-xl-12" id="mobilite">
                                            <div class="login__form">
                                                <label class="form__label">Mobilité internationale: *</label>
                                                                            
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_idee_projet" type="radio" name="mobilite" value="oui" id="mobilite_oui">
                                                        <label style="margin-bottom: 0px;" for="mobilite_oui">Oui</label>
                                                    </div>
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_idee_projet" name="mobilite" value="non" id="mobilite_non">
                                                        <label style="margin-bottom: 0px;" for="mobilite_non">Non</label><br>
                                                    </div> 
                                                </div>  
                                            </div>
                                        </div>  
                                        <div class="row" id="mobilite_details" style="display:none;margin-top: 15px;">
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Dans quel programme avez-vous participé? *</label>
                                                    <div class="form__check">
                                                        <input id="mobilite_programme" type="text" name="mobilite_programme" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Dans quelle université /entreprise internationale? *</label>
                                                    <div class="form__check">
                                                        <input id="mobilite_entreprise" type="text" name="mobilite_entreprise" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Année de mobilité:*</label>
                                                    <select class="common__login__input" name="annee_mobilite" id="annee_mobilite">
                                                        <option value="2021">2021</option>
                                                        <option value="2022">2022</option>
                                                        <option value="2023">2023</option>
                                                        <option value="2024">2024</option>
                                                        <option value="2025">2025</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label">Quel est le degré de satisfaction de la mobilité effectuée? *</label>
                                                                                
                                                    <div style="display:flex;align-items: center;gap: 10px; flex-direction: column;">
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_mobilite" value="Très satisfaisant" id="mobilite_tres_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="mobilite_tres_satisfaisant">Très satisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio" class="input_satisfaction" name="satisfaction_mobilite" value="satisfaisant" id="mobilite_satisfaisant">
                                                            <label style="margin-bottom: 0px;" for="mobilite_satisfaisant">satisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                            <input type="radio"  class="input_satisfaction" name="satisfaction_mobilite" value="Insatisfaisant" id="mobilite_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="mobilite_insatisfaisant">Insatisfaisant</label><br>
                                        
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_mobilite" value="Très Insatisfaisant" id="mobilite_tres_insatisfaisant">
                                                            <label style="margin-bottom: 0px;" for="mobilite_tres_insatisfaisant">Très Insatisfaisant</label>
                                                        </div>
                                                        <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                            <input class="input_satisfaction" type="radio" name="satisfaction_mobilite" value="Neutre" id="mobilite_neutre">
                                                            <label style="margin-bottom: 0px;" for="mobilite_neutre">Neutre</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="login__form">
                                                    <label class="form__label"> Quels sont les points à améliorer? *</label>
                                                    <div class="form__check">
                                                        <input id="point_ameliorer_mobilite" type="text" name="point_ameliorer_mobilite" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="login__button">
                                            <a class="default__button step-changer" id="step-changer-6" data-step="6"  href="#" >Suivant</a>
                                        </div>
                                    </div>
                                    <div class="row formstep" id="formstep-7" data-step="7">
                                        <div class="col-xl-12" id="embauche">
                                            <div class="login__form">
                                                <label class="form__label">Avez-vous des propositions de formation et/ ou de certification ou des améliorations à renseigner aux services du 4C?*</label>
                                                                            
                                                <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                        <input class="input_type_projet" type="radio" name="proposition_certi_forma" value="Oui" id="proposition_certi_forma_oui">
                                                        <label style="margin-bottom: 0px;" for="proposition_certi_forma_oui">Oui</label>
                                                    </div>
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                        <input type="radio" class="input_type_projet" name="proposition_certi_forma" value="Non" id="proposition_certi_forma_non" checked="">
                                                        <label style="margin-bottom: 0px;" for="proposition_certi_forma_non">Non</label><br>
                                                    </div>
                                                </div>  
                                                <div id="autre_input_container_emploi" style="display: none;margin-top: 15px;">
                                                    <input id="autre_input_emploi" name="autre_input_emploi" type="text" placeholder="  Veuillez préciser" style="width: -webkit-fill-available;"/>
                                                </div>
                                            </div>
                                        </div>  
                                        <div class="login__button">
                                            <button style="width:100%" class="default__button" >Envoyer</button>
                                        </div>
                                    </div>
                                </div>      
                            </form>

                            


                        </div>
                    </div>


                </div>

                <div class=" login__shape__img educationarea__shape_image">
                    <img loading="lazy"  class="hero__shape hero__shape__1" src="<?=base_url()?>public/new/img/education/hero_shape2.png" alt="Shape">
                    <img loading="lazy"  class="hero__shape hero__shape__2" src="<?=base_url()?>public/new/img/education/hero_shape3.png" alt="Shape">
                    <img loading="lazy"  class="hero__shape hero__shape__3" src="<?=base_url()?>public/new/img/education/hero_shape4.png" alt="Shape">
                    <img loading="lazy"  class="hero__shape hero__shape__4" src="<?=base_url()?>public/new/img/education/hero_shape5.png" alt="Shape">
                </div>


            </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
        window.addEventListener('load',event=>{
          
              // Show formation details when "Oui" is selected
            $('#formation_oui').on('change', () => {
                $('#formation_details').slideDown();

            });

            // Hide formation details when "Non" is selected
            $('#formation_non').on('change', () => {
                $('#formation_details').slideUp();
            });

            // Handle the "Suivant" button click
            $('#step-changer-2').on('click', (e) => {
                e.preventDefault();

                if ($('#formation_non').is(':checked')) {
                    // If "Non" is selected, move to the next step
                    $('#formstep-2').hide();
                    $('#formstep-3').fadeIn();
                } else if ($('#formation_oui').is(':checked')) {
                    // Ensure the formation details are visible
                    $('#formation_details').slideDown();
                }
            });
              // Logic for #autre_formation
            $('#autre_formation').on('change', e => {
                const checkInput = document.querySelector('#autre_formation');
                const inputContainer = document.getElementById('autre_input_container');
                const inputField = document.getElementById('autre_input');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
            
            // Show certif details when "Oui" is selected
            $('#parti_exam_oui').on('change', () => {
                $('#certif_details').slideDown();

            });

            // Hide certif details when "Non" is selected
            $('#parti_exam_non').on('change', () => {
                $('#certif_details').slideUp();
            });

            // Handle the "Suivant" button click
            $('#step-changer-3').on('click', (e) => {
                e.preventDefault();

                if ($('#parti_exam_non').is(':checked')) {
                    // If "Non" is selected, move to the next step
                    $('#formstep-3').hide();
                    $('#formstep-4').fadeIn();
                } else if ($('#parti_exam_oui').is(':checked')) {
                    // Ensure the certif details are visible
                    $('#certif_details').slideDown();
                }
            });
              // Logic for #autre_certif
            $('#autre_certif').on('change', e => {
                const checkInput = document.querySelector('#autre_certif');
                const inputContainer = document.getElementById('autre_input_container_certif');
                const inputField = document.getElementById('autre_input_certif');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
           
            // Show accomp details when "Oui" is selected
            $('#service_accomp_oui').on('change', () => {
                $('#accomp_details').slideDown();

            });

            // Hide accomp details when "Non" is selected
            $('#service_accomp_non').on('change', () => {
                $('#accomp_details').slideUp();
            });

            // Handle the "Suivant" button click
            $('#step-changer-4').on('click', (e) => {
                e.preventDefault();

                if ($('#service_accomp_non').is(':checked')) {
                    // If "Non" is selected, move to the next step
                    $('#formstep-4').hide();
                    $('#formstep-5').fadeIn();
                } else if ($('#service_accomp_oui').is(':checked')) {
                    // Ensure the accomp details are visible
                    $('#accomp_details').slideDown();
                }
            });
              // Logic for #autre_formation
            $('#autre_accomp').on('change', e => {
                const checkInput = document.querySelector('#autre_accomp');
                const inputContainer = document.getElementById('autre_input_container_accomp');
                const inputField = document.getElementById('autre_input_accomp');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
            $('#autre_event').on('change', e => {
                const checkInput = document.querySelector('#autre_event');
                const inputContainer = document.getElementById('autre_input_container_event');
                const inputField = document.getElementById('autre_input_event');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
            $('#autre_source').on('change', e => {
                const checkInput = document.querySelector('#autre_source');
                const inputContainer = document.getElementById('autre_input_container_source');
                const inputField = document.getElementById('autre_input_source');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
           
            // Show embauche details when "Oui" is selected
            $('#embauche_oui').on('change', () => {
                $('#embauche_details').slideDown();
            });

            // Hide embauche details when "Non" is selected
            $('#embauche_non').on('change', () => {
                $('#embauche_details').slideUp();
            });

            // Handle the "Suivant" button click for embauche
            $('#step-changer-5').on('click', (e) => {
                e.preventDefault();

                if ($('#embauche_non').is(':checked')) {
                    // If "Non" is selected, skip to mobilite
                    $('#formstep-5').hide();
                    $('#formstep-6').fadeIn();
                } else if ($('#embauche_oui').is(':checked')) {
                    $('#embauche_details').slideDown();

                    $('#formstep-5').hide();
                    $('#formstep-7').fadeIn(); // Skip mobilite

                }
            });
            // Show mobilite details when "Oui" is selected
            $('#mobilite_oui').on('change', () => {
                $('#mobilite_details').slideDown();
            });

            // Hide mobilite details when "Non" is selected
            $('#mobilite_non').on('change', () => {
                $('#mobilite_details').slideUp();
            });

            // Handle the "Suivant" button click for mobilite
            $('#step-changer-6').on('click', (e) => {
                e.preventDefault();

                if ($('#mobilite_non').is(':checked')) {
                    // If "Non" is selected, proceed to next step
                    $('#formstep-6').hide();
                    $('#formstep-7').fadeIn();
                } else if ($('#mobilite_oui').is(':checked')) {
                    // Ensure the mobilite details are visible
                    $('#mobilite_details').slideDown();

                    $('#formstep-6').hide();
                    $('#formstep-7').fadeIn();
                    
                }
            });
            $('#proposition_certi_forma_oui').on('change', e => {
                const checkInput = document.querySelector('#proposition_certi_forma_oui');
                const inputContainer = document.getElementById('autre_input_container_emploi');
                const inputField = document.getElementById('autre_input_emploi');

                if (checkInput.checked) {
                    $(inputContainer).css('display', 'block');
                    $(inputField).on('input', function () {
                        checkInput.value = this.value; // Update checkbox value dynamically
                    });
                } else {
                    $(inputContainer).css('display', 'none');
                    inputField.value = ''; // Clear input field
                    checkInput.value = ''; // Reset checkbox value
                }
            });
  
            // Validate required inputs in a section
            // function validateInputs(sectionId) {
            //     let isValid = true;

            //     $(`${sectionId} input, ${sectionId} select, ${sectionId} textarea`).each(function () {
            //         if ($(this).prop('required') && !$(this).val().trim()) {
            //             isValid = false;
            //             $(this).addClass('error'); // Add error class for styling
            //         } else {
            //             $(this).removeClass('error');
            //         }
            //     });

            //     return isValid;
            // }
            document.querySelectorAll('.step-changer').forEach(element=>{
                
                        const elementId =element.getAttribute('id')
                            $(`#${elementId}`).unbind('click').on('click',e=>{
                                
                            e.preventDefault()
                            const step =parseInt(element.dataset.step)
                            const currentStep = step+1
                            $('#step-changer-back').attr('data-step',`${currentStep}`)
                            $('#step-changer-back').css('display','block')
                            document.querySelectorAll('.formstep').forEach(formStep => {
                                const formStepCount = parseInt(formStep.dataset.step)
                                formStep.style.left = ((formStepCount-currentStep)*110)+'%'
                            });
                        })
            })  
            $('#step-changer-back').unbind('click').on('click',e=>{
                     
                    const step =parseInt($('#step-changer-back').data('step'))  
                    console.log(step)
                    const currentStep = step-1
                    if(step>1){
                        $('#step-changer-back').attr('data-step',`${currentStep}`)
                        if(currentStep==1){
                            $('#step-changer-back').css('display','none')
                        }
                        document.querySelectorAll('.formstep').forEach(formStep => {
                            const formStepCount = parseInt(formStep.dataset.step)
                            formStep.style.left = ((formStepCount-currentStep)*110)+'%'
                        });
                    }


            })
            $('#enqueteSatisfactionForm').on('submit',function(e){
                    e.preventDefault()
                    const formData = new FormData(this)
                    overlayOn()
                    const action = $('#enqueteSatisfactionForm').attr('action')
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
                          document.location = '<?=base_url('')?>'
                        }
                        else{
                            Swal.fire({
                                    icon:'error' ,
                                    title: 'Erreur',
                                    text: data.message
                            });  
                        }
                        overlayOff()
                        
                    }).catch(e=>{
                        alert(e.message)
                        overlayOff()
                    })

            })

        })
</script>

