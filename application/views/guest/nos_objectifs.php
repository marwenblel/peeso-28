        <style>
              .shape__icon__2 .shape__icon__img__5 {
                bottom: 45%;
                right: 5%;
            }
            .ul_mission {
                list-style: disc; /* Ensure list items use default bullets */
                margin: 0;
                padding: 0 0 0 20px; /* Indent the list */
            }

            .li_mission {
                display: list-item;
                margin: 0 0 10px 0; /* Add spacing between items */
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
                                <h2 class="heading">Mission du 4C</h2>
                            </div>
                            <div class="breadcrumb__inner">
                                <ul>
                                    <li><a href="<?= base_url() ?>">Home</a></li>
                                    <li>Mission du 4C </li>
                                </ul>
                            </div>
                        </div>



                    </div>
                </div>
            </div>

            <div class="shape__icon__2">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__1" src="<?= base_url() ?>public/new/img/herobanner/Logo_4CUSo.png"height="100" width="120" alt="photo"> -->
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__2" src="<?= base_url() ?>public/new/img/herobanner/herobanner__2.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__3" src="<?= base_url() ?>public/new/img/herobanner/herobanner__3.png" alt="photo">
                <!-- <img loading="lazy"  class=" shape__icon__img shape__icon__img__4" src="<?= base_url() ?>public/new/img/herobanner/herobanner__5.png" alt="photo"> -->
                <img loading="lazy"  class=" shape__icon__img shape__icon__img__5" src="<?=$qrCode?>" width="80" height="100" alt="qrcode">
            </div>

        </div>
        <!-- breadcrumbarea__section__end-->

        <!-- aboutarea__5__section__start -->
        <div class="aboutarea__5 sp_bottom_100 sp_top_100">
            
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
                                <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__three" type="button">Photos</button>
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
                                            associatives, suivi…)  et avec le milieu socio-professionnel à travers des activités de rapprochement 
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
                                    <p class="paragraph__1">Sur les programmes de renforcement  des capacités et des informations sur les 
                                        employeurs, y  compris les renseignements carrière, les perspectives  d'emplois et stages, les tendances
                                        futures du marché, les  opportunités récentes, la disponibilité actuelle des  compétences sur le marché.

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
                                            <li class="li_mission">&#x2022; Assister les étudiants dans la recherche de stages (offres  de stages, plateforme d’emploi,…).</li>
                                            <li class="li_mission">&#x2022; Incitation à la participation aux: Compétitions</li>
                                            <li class="li_mission">&#x2022; Soutenir les futurs étudiants parmi les élèves de l’enseignement secondaire, dans le choix de leurs cursus de formation universitaire</li>
                                        </ul>
                                    </div>
                                    <div class="aboutarea__tap__heading">
                                        <h5>Rencontres </h5>
                                        <ul class="ul_mission">
                                            <li class="li_mission">&#x2022; Avec les représentants des structures d’appui et de  financement.</li>
                                            <li class="li_mission">&#x2022; Avec les professionnels et les représentants des entreprises.</li>
                                            <li class="li_mission">&#x2022; Entre les clubs et les associations</li>
                                        </ul>
                                    </div>
                                    <div class="aboutarea__tap__heading">
                                        <h5>Organisation des journée carrières et salons d’emploi et de création  d’entreprises et d’innovation</h5>
                            
                                    </div>
                                    <div class="aboutarea__tap__heading">
                                        <h5>Mise à disposition des données</h5>
                                        <p>Sur les compétences actuelles des étudiants et des <b>diplômés</b> afin de mieux répondre aux besoins 
                                            actuels et futurs des employeurs. <br>
                                            <b>Accompagner l’entreprise</b> à identifier les profils nécessaires pour répondre à leurs besoins en recrutement. 

                                        </p>
                                    </div>
                                    <div class="aboutarea__tap__heading">
                                        <h5>Elaboration des parcours de formation continue et de promotion professionnelle  </h5>
                                        <p>Offrir des formations aux employés des entreprises selon leurs demandes et leurs nécessités.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="projects__three" role="tabpanel" aria-labelledby="projects__three">
                            <div class="col-xl-12">
                                
                                    
                                    <img src="<?= base_url() ?>public/new/img/Picture1.png" alt="picture" height="350" >
                                    <img src="<?= base_url() ?>public/new/img/Picture2.png" alt="picture" height="350" >
                                    <img src="<?= base_url() ?>public/new/img/Picture3.png" alt="picture" height="450" >
                                
                                
                                
                                
                            </div>
                        </div>
                    </div>





                </div>
            </div>
        </div>
        <!-- .about__tap__section__end -->
