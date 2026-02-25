<style>
                              * {
	box-sizing: border-box;
}


p {
	margin: 0;
	line-height: 1.6;
}

ol {
	list-style: none;
	counter-reset: list;
	padding: 0 1rem;
}

.info-item {
    width: 100%;
	--stop: calc(100% / var(--length) * var(--i));
	--l: 62%;
	--l2: 88%;
	--h: calc((var(--i) - 1) * (180 / var(--length)));
	--c1: hsl(var(--h), 71%, var(--l));
	--c2: hsl(var(--h), 71%, var(--l2));
	
	position: relative;
	counter-increment: list;
	
	margin: 2rem auto;
	padding: 2rem 1rem 1rem;
	box-shadow: 0.1rem 0.1rem 1.5rem rgba(0, 0, 0, 0.3);
	border-radius: 0.25rem;
	overflow: hidden;
	background-color: white;
}
.title-enquete{
    display: flex;
    gap: 10px;
    font-size: 2.25rem;


}
.info-item::before {
	content: '';
	display: block;
	width: 100%;
	height: 1rem;
	position: absolute;
	top: 0;
	left: 0;
	background: linear-gradient(to right, var(--c1) var(--stop), var(--c2) var(--stop));
}

.text-title-enquete {
	display: flex;
	align-items: baseline;
	margin: 0 0 1rem;
	color: rgb(70 70 70);
}

.text-title-enquete::before {
	display: flex;
	justify-content: center;
	align-items: center;
	flex: 0 0 auto;
	margin-right: 1rem;
	width: 3rem;
	height: 3rem;
	content: counter(list);
	padding: 1rem;
	border-radius: 50%;
	background-color: var(--c1);
	color: white;
}

@media (min-width: 40em) {
	.info-item {
		margin: 3rem auto;
		padding: 3rem 2rem 2rem;
	}
	
	.text-title-enquete {
		font-size: 2.25rem;
		margin: 0 0 2rem;
	}
	
	.text-title-enquete::before {
		margin-right: 1.5rem;
	}
}
                        </style>
   
<?php
    $enquete = $info['enquete'];
    $etabs = $this->model_etablissement->getEtablissementActive();
    // var_dump($enquete);

?>
<div class="col-xl-9 col-lg-9 col-md-12">
                            <ol style="--length: 5" role="list">
                                <li class="info-item" style="--i: 1">
                                    <h3 class="text-title-enquete">Informations Sur Le Contact </h3>
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Nom Et Prénom:</span><span class="sb_content"><?=$enquete['nom']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Genre</span><span class="sb_content"><?php
                                                        if($enquete['genre']=='Homme'){
                                                            echo 'Homme';
                                                        }else{
                                                            echo 'Femme';
                                                        }
                                                    ?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Date Naissance</span><span class="sb_content"><?=$enquete['date_naissance']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Email</span><span class="sb_content"><?=$enquete['email']?></span>
                                                </div>
                                            </li>
                        
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Numéro Du Téléphone</span><span class="sb_content"><?=$enquete['telephone']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Gouvernorat de résidence</span><span class="sb_content"><?=$enquete['gov_res']?></span>
                                                </div>
                                            </li>
                        
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Établissement</span><span class="sb_content"> <?=$enquete['etablissement']?> </span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau d'étude</span><span class="sb_content"> <?=$enquete['niveau']?> </span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Spécialité</span><span class="sb_content"> <?=$enquete['specialite']?> </span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Programme dans lequel a participé</span><span class="sb_content"> <?=$enquete['formations'].', '.$enquete['certifications'].', '.$enquete['salon_emploi_journee_carriere']?> </span>
                                                </div>
                                            </li>
                        
                        
                                        </ul>
                                    </div>
                                    
                             
                                </li>
                                <?php
                                    if($enquete['formation']=='oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--primaryColor);">
                                        <i class="icofont-info-circle"></i>
                                        <h3 style="color: var(--primaryColor);">  Information Sur La Formation</h3>
                                    </div>
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Activité de formation à laquelle a participé</span>
                                                    <span class="sb_content"><a><?=$enquete['tech_rech'].', '.$enquete['tech_com'].', '.$enquete['mark_deg'].', '.$enquete['autocad'].', '.$enquete['design_think'].', '.$enquete['lang_ang'].', '.$enquete['test_comp'].', '.$enquete['microsoft'].', '.$enquete['lang_fran'].', '.$enquete['agile_leader'].', '.$enquete['intel_art'].', '.$enquete['busi_intel'].', '.$enquete['autre_input']?></a></span>
                                                </div>
                                            </li>
                        
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Mode de formation</span><span class="sb_content"><?=$enquete['mode_formation']?></span>
                                                </div>
                                            </li>
                        
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Activité de formation organisée par 4C de</span>
                                                    <span class="sb_content"><?php
                                                        foreach($etabs as $etab){
                                                            if($etab['id']===$enquete['formation_organisee_par']){
                                                                echo $etab['nom'];
                                                            }
                                                        }

                                                        ?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Année de la formation</span><span class="sb_content"><?=$enquete['annee_formation']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau général de satisfaction sur le déroulement et le contenu des activités de formations organisées</span><span class="sb_content"><?=$enquete['satisfaction']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau général de satisfaction des compétences et des connaissances acquises suite aux formations organisées</span><span class="sb_content"><?=$enquete['satisfaction_competance']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau d'évolution de vos compétences après la participation aux formations</span><span class="sb_content"><?=$enquete['niveau_evaluation']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degrés d'impact des acquis des formations sur l'amélioration de vos compétences académiques</span><span class="sb_content"><?=$enquete['degree_satisfaction']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degrés d'impact des acquis des formations sur l'amélioration de vos compétences professionnelles</span><span class="sb_content"><?=$enquete['satisfaction_acquis']?></span>
                                                </div>
                                            </li>
                        
                                            
                                            
                        
                        
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?>
                                <?php
                                    if($enquete['parti_exam'] == 'oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--greencolor2);">
                                    <i class="icofont-certificate-alt-1"></i>
                                        <h3 style="color: var(--greencolor2);"> Participations aux examens de certification </h3>
                                    </div>
                                    
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Activité de certification à laquelle a participé</span>
                                                    <span class="sb_content"><a><?=$enquete['tech_com_certif'].', '.$enquete['mark_deg_certif'].', '.$enquete['autocad_certif'].', '.$enquete['design_think_certif'].', '.$enquete['lang_ang_certif'].', '.$enquete['test_comp_certif'].', '.$enquete['microsoft_certif'].', '.$enquete['lang_fran_certif'].', '.$enquete['agile_leader_certif'].', '.$enquete['intel_art_certif'].', '.$enquete['busi_intel_certif'].', '.$enquete['autre_input_certif']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Mode de passage d'examen de certification</span><span class="sb_content"><a href=""><?=$enquete['mode_certif']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Activité de certification organisée par 4C de</span>
                                                    <span class="sb_content"><?php
                                                        foreach($etabs as $etab){
                                                            if($etab['id']===$enquete['certif_organisee_par']){
                                                                echo $etab['nom'];
                                                            }
                                                        }

                                                        ?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Année de participation à la certification</span><span class="sb_content"><?=$enquete['annee_certif']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau général de satisfaction sur le déroulement et le contenu des activités des certification organisées</span><span class="sb_content"><?=$enquete['satisfaction_certif']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Niveau général de satisfaction des compétences et des connaissances acquises suite aux examens de certification</span><span class="sb_content"><?=$enquete['satisfaction_competance_certif']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">réussite à l'examen de certification</span><span class="sb_content"><?=$enquete['reussite_certif']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degrés d'impact des acquis des certifications sur l'amélioration de vos compétences académiques</span><span class="sb_content"><?=$enquete['degree_satisfaction_certif']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degrés d'impact des acquis des certifications sur l'amélioration de vos compétences professionnelles</span><span class="sb_content"><?=$enquete['satisfaction_acquis_certif']?></span>
                                                </div>
                                            </li>
                        
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?>    
                                
                                <?php
                                    if($enquete['benef_service_accomp'] == 'oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--greencolor2);">
                                    <i class="icofont-live-support"></i>
                                        <h3 style="color: var(--greencolor2);"> Services d'accompagnement du 4C </h3>
                                    </div>
                                    
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Types d'accompagnement auxquels a bénéficié</span>
                                                    <span class="sb_content"><a><?=$enquete['conseil_accomp'].', '.$enquete['coaching_accomp'].', '.$enquete['mentorat_accomp'].', '.$enquete['relation_str_appui_accomp'].', '.$enquete['assistance_accomp'].', '.$enquete['autre_input_accomp']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Mode d'accompagnement </span><span class="sb_content"><a href=""><?=$enquete['mode_accomp']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Activité d'accompagnement assurée par 4C de</span>
                                                    <span class="sb_content"><?php
                                                        foreach($etabs as $etab){
                                                            if($etab['id']===$enquete['accomp_organisee_par']){
                                                                echo $etab['nom'];
                                                            }
                                                        }

                                                        ?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Année de participation à l'accompagnement</span><span class="sb_content"><?=$enquete['annee_accomp']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degré de satisfaction de l'accompagnement effectué</span><span class="sb_content"><?=$enquete['satisfaction_accomp']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Les compétences acquises suite aux formations/certifications/accompagnement vous ont-elles aidé à trouver </span><span class="sb_content"><?=$enquete['competance_acquises']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Evènement auquel a participé</span>
                                                    <span class="sb_content"><a><?=$enquete['salon_emploi_4c'].', '.$enquete['journee_carriere'].', '.$enquete['autre_input_event']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Source de recherche de stage/emploi</span><span class="sb_content"><?=$enquete['source_emploi']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degré de satisfaction sur l'organisation effectué</span><span class="sb_content"><?=$enquete['satisfaction_organisation']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">recrutement en stage/emploi</span><span class="sb_content"><?=$enquete['recrute_stage']?></span>
                                                </div>
                                            </li>
                        
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?>  

                                <?php
                                    if($enquete['embauchee'] == 'oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--greencolor2);">
                                    <i class="icofont-worker"></i>
                                        <h3 style="color: var(--greencolor2);"> Embauche </h3>
                                    </div>
                                    
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Entreprise/association/fonction publique d'embauche </span><span class="sb_content"><a href=""><?=$enquete['quelle_entreprise']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Poste occupé </span><span class="sb_content"><a href=""><?=$enquete['poste_occupe']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Année d'embauche</span><span class="sb_content"><?=$enquete['annee_embauche']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degré de satisfaction de l'emploi occupé</span><span class="sb_content"><?=$enquete['satisfaction_emploi']?></span>
                                                </div>
                                            </li><li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Quels sont les points à améliorer?</span><span class="sb_content"><?=$enquete['point_ameliorer']?></span>
                                                </div>
                                            </li>
                        
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?> 

                                <?php
                                    if($enquete['mobilite'] == 'oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--greencolor2);">
                                    <i class="icofont-airplane-alt"></i>
                                        <h3 style="color: var(--greencolor2);"> Mobilité internationale </h3>
                                    </div>
                                    
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Programme auquel a participé </span><span class="sb_content"><a href=""><?=$enquete['mobilite_programme']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Université /entreprise internationale</span><span class="sb_content"><a href=""><?=$enquete['mobilite_entreprise']?></a></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Année de mobilité</span><span class="sb_content"><?=$enquete['annee_mobilite']?></span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Degré de satisfaction de la mobilité effectuée</span><span class="sb_content"><?=$enquete['satisfaction_mobilite']?></span>
                                                </div>
                                            </li><li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Quels sont les points à améliorer?</span><span class="sb_content"><?=$enquete['point_ameliorer_mobilite']?></span>
                                                </div>
                                            </li>
                        
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?> 

                                <?php
                                    if($enquete['proposition_certi_forma'] == 'oui'){
                                        ?>
                                    <li class="info-item">
                                    <div class="title-enquete" style="color: var(--greencolor2);">
                                    <i class="icofont-info-circle"></i>
                                        <h3 style="color: var(--greencolor2);">Propositions de formation et/ ou de certification ou des améliorations à renseigner aux services du 4C </h3>
                                    </div>
                                    
                                    <div class="course__summery__lists">
                                        <ul>
                                            <li>
                                                <div class="course__summery__item">
                                                    <span class="sb_label">Propositions </span><span class="sb_content"><a href=""><?=$enquete['autre_input_emploi']?></a></span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    </li>
                                <?php        
                                    }
                                
                                ?>
                              
                            </ol>



</div>