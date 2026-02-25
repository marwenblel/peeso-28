<style>
    .shape__icon__2 .shape__icon__img__5 {
        bottom: 45%;
        right: 5%;
    }

    .ul_mission {
        list-style: disc;
        /* Ensure list items use default bullets */
        margin: 0;
        padding: 0 0 0 20px;
        /* Indent the list */
    }

    .li_mission {
        display: list-item;
        margin: 0 0 10px 0;
        /* Add spacing between items */
    }
</style>
<!-- theme fixed shadow -->
<div>
    <div class="theme__shadow__circle"></div>
    <div class="theme__shadow__circle shadow__right"></div>
</div>
<!-- theme fixed shadow -->

<!-- breadcrumbarea__section__start -->
<div class="breadcrumbarea" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Qui Sommes Nous</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?= base_url() ?>">Accueil</a></li>
                            <li>Qui Sommes Nous </li>
                        </ul>
                    </div>
                </div>



            </div>
        </div>
    </div>

    <div class="shape__icon__2">
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__1" src="<?= base_url() ?>public/new/img/herobanner/Logo_4CUSo.png"height="100" width="120" alt="photo"> -->
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__2" src="<?= base_url() ?>public/new/img/herobanner/herobanner__2.png" alt="photo"> -->
        <img loading="lazy" class=" shape__icon__img shape__icon__img__3" src="<?= base_url() ?>public/new/img/herobanner/herobanner__3.png" alt="photo">
        <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__4" src="<?= base_url() ?>public/new/img/herobanner/herobanner__5.png" alt="photo"> -->
        <img loading="lazy" class=" shape__icon__img shape__icon__img__5" src="<?= $qrCode ?>" width="80" height="100" alt="qrcode">
    </div>

</div>
<!-- breadcrumbarea__section__end-->

<!-- aboutarea__5__section__start -->
<div class="aboutarea__5 sp_bottom_100">

</div>
<!-- aboutarea__5__section__end -->

<!-- about__tap__section__start -->
<div class="abouttabarea sp_bottom_70">
    <div class="container">
        <div class="row">
            <div class="col-xl-12" data-aos="fade-up">
                <ul class="nav  about__button__wrap" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#projects__one" type="button">Mission</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__two" type="button">Activités</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__three" type="button">Environnement d'Apprentissage</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__four" type="button">Notre Equipe</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__five" type="button">Photos</button>
                    </li>


                </ul>
            </div>
            <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">

                <div class="tab-pane fade active show" id="projects__one" role="tabpanel" aria-labelledby="projects__one">
                    <div class="col-xl-12">
                        <div class="aboutarea__content__tap__wraper">
                            <p class="paragraph__1">Le Centre de Carrières et de Certification des Compétences de l’université
                                de Sousse est une structure d’appui universitaire qui a pour mission le développement des compétences
                                professionnelles des étudiants en vue de faciliter leur insertion professionnelle.
                            </p>
                            <div class="aboutarea__tap__heading">
                                <h5>Structure D’interfaçage</h5>
                                <p>Le 4C est aussi une structure d’interfaçage et de collaboration avec toutes les structures
                                    universitaires agissant dans les activités de développement des compétences ( stages, activités
                                    associatives, suivi…) et avec le milieu socio-professionnel à travers des activités de rapprochement
                                    entre l’université et le milieu économique et social.

                                </p>
                            </div>

                            <div class="aboutarea__tap__heading">
                                <img src="<?= base_url() ?>public/new/qrCodeMission.png" alt="photo" style="width:200px;height:200px;float:right;margin-bottom:20px">
                            </div>

                        </div>

                    </div>
                </div>

                <div class="tab-pane fade" id="projects__two" role="tabpanel" aria-labelledby="projects__two">
                    <div class="col-xl-12">
                        <div class="aboutarea__content__tap__wraper">
                            <h5>Informations et renseignements</h5>
                            <p class="paragraph__1">Sur les programmes de renforcement des capacités et des informations sur les
                                employeurs, y compris les renseignements carrière, les perspectives d'emplois et stages, les tendances
                                futures du marché, les opportunités récentes, la disponibilité actuelle des compétences sur le marché.

                            </p>
                            <div class="aboutarea__tap__heading">
                                <h5>Orientation et consultations professionnelles.</h5>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Formations </h5>
                                <p>Complémentaires/comportementales (soft skills)</p>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Certifications </h5>
                                <p>linguistiques, informatiques et techniques</p>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Renforcement des capacités </h5>
                                <ul class="ul_mission">
                                    <li class="li_mission">&#x2022; Renforcer les stages et les PFE et l'alternance.</li>
                                    <li class="li_mission">&#x2022; Assister les étudiants dans la recherche de stages (offres de stages, plateforme d’emploi,…).</li>
                                    <li class="li_mission">&#x2022; Incitation à la participation aux: Compétitions</li>
                                    <li class="li_mission">&#x2022; Soutenir les futurs étudiants parmi les élèves de l’enseignement secondaire, dans le choix de leurs cursus de formation universitaire</li>
                                </ul>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Rencontres </h5>
                                <ul class="ul_mission">
                                    <li class="li_mission">&#x2022; Avec les représentants des structures d’appui et de financement.</li>
                                    <li class="li_mission">&#x2022; Avec les professionnels et les représentants des entreprises.</li>
                                    <li class="li_mission">&#x2022; Entre les clubs et les associations</li>
                                </ul>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Organisation des journée carrières et salons d’emploi et de création d’entreprises et d’innovation</h5>

                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Mise à disposition des données</h5>
                                <p>Sur les compétences actuelles des étudiants et des <b>diplômés</b> afin de mieux répondre aux besoins
                                    actuels et futurs des employeurs. <br>
                                    <b>Accompagner l’entreprise</b> à identifier les profils nécessaires pour répondre à leurs besoins en recrutement.

                                </p>
                            </div>
                            <div class="aboutarea__tap__heading">
                                <h5>Elaboration des parcours de formation continue et de promotion professionnelle </h5>
                                <p>Offrir des formations aux employés des entreprises selon leurs demandes et leurs nécessités.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="projects__three" role="tabpanel" aria-labelledby="projects__three">
                    <div class="col-xl-12">

                        <div class="aboutarea__tap__heading">
                            <h5>🏛️ Infrastructure Pédagogique de Pointe</h5>
                            <p>
                                Notre Centre met à votre disposition des espaces d'apprentissage modernes et entièrement équipés :
                            </p>

                            <h6 style="font-size: 18px;">Salles de Formation Intelligentes</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>10 salles multimédias</b> climatisées (capacité 25-30 personnes)</li>
                                <li class="li_mission">&#x2022; Équipement <b>haut de gamme</b> : ordinateurs récents, vidéoprojecteurs interactifs, tableaux blancs intelligents</li>
                                <li class="li_mission">&#x2022; <b>Connexion internet haute vitesse</b> (fibre optique)</li>
                                <li class="li_mission">&#x2022; <b>Système audiovisuel professionnel</b> pour un apprentissage immersif</li>
                            </ul>

                            </p>
                            <h6 style="font-size: 18px;">Laboratoires Spécialisés</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Laboratoire de Langues</b> : 20 postes avec logiciels d'apprentissage linguistique, cabines individuelles d'expression orale</li>
                                <li class="li_mission">&#x2022; <b>Laboratoire Numérique</b> : serveurs dédiés, machines virtuelles pour formations techniques</li>
                                <li class="li_mission">&#x2022; <b>Salle de Créativité</b> : équipement pour design thinking et innovation</li>
                            </ul>

                            </p>
                            <h6 style="font-size: 18px;">Espaces Collaboratifs</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>4 salles de travail en groupe</b> modulables</li>
                                <li class="li_mission">&#x2022; <b>Espace coworking</b> avec 50 postes individuels</li>
                                <li class="li_mission">&#x2022; <b>Zones de détente</b> et kitchenette équipée</li>
                            </ul>

                            </p>
                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>🌐 Plateforme d'Apprentissage Numérique : CarrièreCampus</h5>
                            <p>
                                Accédez à notre <b>environnement d'apprentissage en ligne complet</b> :
                            </p>

                            <h6 style="font-size: 18px;">CarrièreCampus - Votre Campus Virtuel</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Adresse</b> : <a href="<?= base_url() ?>"><?= base_url() ?></a></li>
                                <li class="li_mission">&#x2022; <b>Disponible 24h/24, 7j/7</b></li>
                                <li class="li_mission">&#x2022; <b>Connexion internet haute vitesse</b> (fibre optique)</li>
                                <li class="li_mission">&#x2022; <b>Interface intuitive</b> et responsive</li>
                            </ul>

                            </p>
                            <h6 style="font-size: 18px;">Fonctionnalités Principales</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">✅ <b>Cours en ligne</b> avec contenu multimédia enrichi</li>
                                <li class="li_mission">✅ <b>Classes virtuelles</b> en direct avec formateurs</li>
                                <li class="li_mission">✅ <b>Bibliothèque numérique</b> avec 500+ ressources</li>
                                <li class="li_mission">✅ <b>Évaluations automatiques</b> avec feedback immédiat</li>
                                <li class="li_mission">✅ <b>Suivi personnalisé</b> de votre progression</li>
                                <li class="li_mission">✅ <b>Forums de discussion</b> thématiques</li>
                                <li class="li_mission">✅ <b>Messagerie intégrée</b> avec formateurs et participants</li>
                                <li class="li_mission">✅ <b>Calendrier interactif</b> des formations</li>
                            </ul>

                            </p>
                            <h6 style="font-size: 18px;">Application Mobile</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Disponible sur iOS</b> et Android</li>
                                <li class="li_mission">&#x2022; <b>Téléchargeable gratuitement</b></li>
                                <li class="li_mission">&#x2022; <b>Accès hors ligne</b> aux ressources</li>
                                <li class="li_mission">&#x2022; <b>Notifications personnalisées</b></li>
                                <li class="li_mission">&#x2022; <b>Soumission des travaux</b> depuis mobile</li>
                            </ul>

                            </p>
                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>🎯 Méthodologies Pédagogiques Innovantes</h5>
                            <p>
                            <h6 style="font-size: 18px;">Approche Mixte (Blended Learning)</h6>
                            Nous combinons intelligemment <b>présentiel et distanciel</b> :
                            </p>

                            <h6>Phase 1 : Préparation en Ligne (20%)</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; Accès aux ressources préalables</li>
                                <li class="li_mission">&#x2022; Quiz de positionnement</li>
                                <li class="li_mission">&#x2022; Lectures et vidéos introductives</li>
                            </ul>

                            </p>
                            <h6>Phase 2 : Présentiel Actif (50%)</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; Ateliers pratiques intensifs</li>
                                <li class="li_mission">&#x2022; Études de cas réels</li>
                                <li class="li_mission">&#x2022; Simulations professionnelles</li>
                                <li class="li_mission">&#x2022; Travaux de groupe encadrés</li>
                            </ul>

                            </p>
                            <h6>Phase 3 : Renforcement (30%)</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; Projets individuels supervisés</li>
                                <li class="li_mission">&#x2022; Retours personnalisés des formateurs</li>
                                <li class="li_mission">&#x2022; Évaluations formatives continues</li>
                                <li class="li_mission">&#x2022; Accès aux ressources complémentaires</li>
                                <li class="li_mission">&#x2022; <b>Soumission des travaux</b> depuis mobile</li>
                            </ul>

                            </p>
                            <h6 style="font-size: 18px;">Pédagogie Active et Participative</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Apprentissage par problèmes</b> : résolution de cas concrets</li>
                                <li class="li_mission">&#x2022; <b>Méthode des cas</b> : analyse de situations professionnelles réelles</li>
                                <li class="li_mission">&#x2022; <b>Jeux de rôles</b> : simulations d'entretiens, négociations, présentations</li>
                                <li class="li_mission">&#x2022; <b>Design Thinking</b> : méthodologie de créativité et innovation</li>
                                <li class="li_mission">&#x2022; <b>Travail collaboratif</b> : développement des compétences transversales</li>
                            </ul>

                            </p>
                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>👨‍🏫 Équipe Pédagogique d'Excellence</h5>

                            <h6 style="font-size: 18px;">Nos Formateurs Experts</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>40% de professeurs universitaires</b> titulaires</li>
                                <li class="li_mission">&#x2022; <b>40% de professionnels en activité</b> (managers, experts sectoriels)</li>
                                <li class="li_mission">&#x2022; <b>20% d'experts internationaux</b></li>
                                <li class="li_mission">&#x2022; <b>Tous certifiés</b> en pédagogie des adultes</li>
                                <li class="li_mission">&#x2022; <b>Ratio optimal</b> : 1 formateur pour 15 participants maximum</li>
                            </ul>

                            </p>

                            <!-- <h6 style="font-size: 18px;">Équipe d'Accompagnement Dédiée</h6>
                            <p>
                            <ul class="ul_mission">
                               
                            </ul>

                            </p> -->

                            <h6 style="font-size: 18px;">Processus de Sélection Rigoureux</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Expérience minimale</b> : 5 ans dans le domaine </li>
                                <li class="li_mission">&#x2022; <b>Certifications pédagogiques</b> obligatoires</li>
                                <li class="li_mission">&#x2022; <b>Évaluation continue</b> par les participants</li>
                                <li class="li_mission">&#x2022; <b>Formation régulière</b> aux nouvelles méthodes</li>
                            </ul>

                            </p>

                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>📊 Système d'Évaluation et de Suivi</h5>

                            <h6 style="font-size: 18px;">Évaluation Continue</h6>
                            <h6>Évaluations Formatives (70% de la note finale)</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Quiz hebdomadaires</b> (10%)</li>
                                <li class="li_mission">&#x2022; <b>Travaux pratiques</b> individuels (30%)</li>
                                <li class="li_mission">&#x2022; <b>Projets intermédiaires</b> de groupe (20%)</li>
                                <li class="li_mission">&#x2022; <b>Participation active</b> (10%)</li>
                            </ul>

                            </p>

                            <h6>Évaluation Certificative (30% de la note finale)</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Examen final</b> supervisé</li>
                                <li class="li_mission">&#x2022; <b>Projet de fin de formation</b> obligatoire</li>
                                <li class="li_mission">&#x2022; <b>Présentation devant jury</b> professionnel</li>
                                <li class="li_mission">&#x2022; <b>Seuil de réussite</b> : 70/100 minimum</li>
                            </ul>

                            </p>

                            <h6 style="font-size: 18px;">Suivi Personnalisé</h6>
                            <h6>Tableau de Bord Individuel </h6>
                            <p>
                                Chaque participant bénéficie d'un <b>tableau de bord personnalisé</b> affichant :
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Progression globale</b> en pourcentage </li>
                                <li class="li_mission">&#x2022; <b>Temps consacré</b> à chaque module</li>
                                <li class="li_mission">&#x2022; <b>Résultats détaillés</b> des évaluations</li>
                                <li class="li_mission">&#x2022; <b>Points forts</b> à valoriser</li>
                                <li class="li_mission">&#x2022; <b>Axes d'amélioration</b> identifiés</li>
                            </ul>

                            </p>

                            <h6>Feedback Constructif </h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Retours individualisés</b> après chaque évaluation </li>
                                <li class="li_mission">&#x2022; <b>Entretiens personnalisés</b> à mi-parcours</li>
                                <li class="li_mission">&#x2022; <b>Sessions de coaching</b> sur demande</li>
                                <li class="li_mission">&#x2022; <b>Recommandations</b> de ressources complémentaires</li>
                            </ul>

                            </p>

                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>📚 Ressources Pédagogiques Complètes</h5>

                            <h6 style="font-size: 18px;">Bibliothèque Numérique Exclusive</h6>
                            <h6>Contenus Accessibles 24h/24</h6>
                            <p>

                            </p>

                            <h6>Partenariats Stratégiques</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Accès gratuit</b> à LinkedIn Learning</li>
                                <li class="li_mission">&#x2022; <b>Certifications complémentaires</b> Coursera</li>
                                <li class="li_mission">&#x2022; <b>Formations techniques</b> Google Skillshop</li>
                                <li class="li_mission">&#x2022; <b>Parcours Microsoft</b> Learn</li>
                                <li class="li_mission">&#x2022; <b>Ressources spécialisées</b> selon les filières</li>
                            </ul>

                            </p>

                            <h6 style="font-size: 18px;">Outils Professionnels Mis à Disposition</h6>
                            <h6>Logiciels et Applications </h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Suite Microsoft 365</b> complète </li>
                                <li class="li_mission">&#x2022; <b>Adobe Creative Cloud</b> pour les formations graphiques</li>
                                <li class="li_mission">&#x2022; <b>Outils d'analyse de données</b> (Tableau, SPSS)</li>
                                <li class="li_mission">&#x2022; <b>Logiciels de gestion de projet</b> (Trello, Asana)</li>
                                <li class="li_mission">&#x2022; <b>Plateformes de design</b> (Figma, Canva Pro)</li>
                            </ul>

                            </p>

                            <h6>Simulateurs d'Apprentissage Avancés </h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Simulateur d'entretien</b> avec intelligence artificielle </li>
                                <li class="li_mission">&#x2022; <b>Plateforme de négociation</b> commerciale</li>
                                <li class="li_mission">&#x2022; <b>Outil d'analyse</b> de la communication non-verbale</li>
                                <li class="li_mission">&#x2022; <b>Environnement de gestion de projet</b> virtuel</li>
                                <li class="li_mission">&#x2022; <b>Simulateur de présentation</b> avec analyse vocale</li>
                            </ul>

                            </p>

                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>🤝 Communauté d'Apprentissage et Réseau</h5>

                            <h6 style="font-size: 18px;">Réseau des Anciens : Alumni Career Network</h6>
                            <h6>Une Communauté de 5000+ Professionnels</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Plateforme exclusive</b> de networking</li>
                                <li class="li_mission">&#x2022; <b>Mentorat</b> : 1 ancien pour 3 nouveaux participants</li>
                                <li class="li_mission">&#x2022; <b>Partage d'opportunités</b> professionnelles </li>
                                <li class="li_mission">&#x2022; <b>Groupes d'intérêt</b> thématiques</li>
                            </ul>
                            </p>

                            <h6>Groupes Spécialisés</h6>
                            <p>
                                <span>#TechInnovation : Développeurs, Data Scientists, DevOps</span> <br>
                                <span>#BusinessLeadership : Managers, Entrepreneurs, Consultants</span> <br>
                                <span>#CreativeMinds : Designers, Rédacteurs, Community Managers</span>
                                <span>#ResearchDevelopment : Chercheurs, Innovateurs, PhD</span> <br>

                            </p>

                            <h6 style="font-size: 18px;">Événements Réguliers</h6>
                            <h6>Activités Mensuelles </h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Career Talks</b> : témoignages de professionnels </li>
                                <li class="li_mission">&#x2022; <b>Workshops techniques</b> : compétences pointues</li>
                                <li class="li_mission">&#x2022; <b>Job Dating</b> : rencontres avec recruteurs partenaires</li>
                                <li class="li_mission">&#x2022; <b>Afterwork networking</b> : échanges informels</li>
                            </ul>

                            </p>

                            <h6>Événements Annuels </h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Forum Emploi</b> de l'Université de Sousse </li>
                                <li class="li_mission">&#x2022; <b>Hackathon Innovation</b> inter-filières</li>
                                <li class="li_mission">&#x2022; <b>Compétition de pitch</b> entrepreneurial</li>
                                <li class="li_mission">&#x2022; <b>Cérémonie de remise des certifications</b></li>
                            </ul>

                            </p>

                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>🔒 Engagements Qualité</h5>

                            <h6>Nos Promesses</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Taux de satisfaction</b> moyen : 94% (enquêtes 2023)</li>
                                <li class="li_mission">&#x2022; <b>Taux de réussite</b> aux certifications : 89%</li>
                                <li class="li_mission">&#x2022; <b>Taux d'insertion</b> à 6 mois : 82% </li>
                                <li class="li_mission">&#x2022; <b>Disponibilité plateforme</b> : 99,9%</li>
                                <li class="li_mission">&#x2022; <b>Support technique</b> : réponse sous 2h ouvrables</li>
                            </ul>
                            </p>

                            <h6>Charte d'Accueil</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Accueil personnalisé</b> le premier jour</li>
                                <li class="li_mission">&#x2022; <b>Kit du participant</b> offert</li>
                                <li class="li_mission">&#x2022; <b>Visite guidée</b> des installations</li>
                                <li class="li_mission">&#x2022; <b>Session d'appropriation</b> des outils numériques</li>
                                <li class="li_mission">&#x2022; <b>Référent désigné</b> pour toute la durée de la formation</li>
                            </ul>

                            </p>

                        </div>
                        <div class="aboutarea__tap__heading">
                            <h5>📞 Contact et Accès</h5>

                            <h6>Horaires d'Ouverture</h6>
                            <p>
                            <ul class="ul_mission">
                                <li class="li_mission">&#x2022; <b>Lundi au Vendredi</b> : 8h00 - 19h00</li>
                                <li class="li_mission">&#x2022; <b>Samedi</b> : 8h00 - 13h00</li>
                                <li class="li_mission">&#x2022; <b>Plateforme en ligne</b> : accessible 24h/24 </li>
                            </ul>
                            </p>

                            <h6>Localisation</h6>
                            <p>
                                <b>Centre de Carrières et de Certification des Compétences</b> <br>
                                Université de Sousse

                            </p>

                        </div>
                    </div>
                </div>


                <div class="tab-pane fade" id="projects__four" role="tabpanel" aria-labelledby="projects__four">
                    <div class="col-xl-12">







                    </div>
                </div>

                <div class="tab-pane fade" id="projects__five" role="tabpanel" aria-labelledby="projects__five">
                    <div class="col-xl-12">


                        <img src="<?= base_url() ?>public/new/img/Picture1.png" alt="picture" height="350">
                        <img src="<?= base_url() ?>public/new/img/Picture2.png" alt="picture" height="350">
                        <img src="<?= base_url() ?>public/new/img/Picture3.png" alt="picture" height="450">




                    </div>
                </div>
            </div>





        </div>
    </div>
</div>
<!-- .about__tap__section__end -->