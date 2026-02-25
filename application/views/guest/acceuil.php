        <?php
        $conseillers = $this->model_tuteur->getALLTuteur();
        $partenaires = $this->model_partenaire->fetchPartenaireDataActive();
        $etab_id_get = $this->input->get('etab_id');
        $nb_formations = $this->model_news->nbFormations();
        $nb_students = $this->model_news->nbStudents();
        $nb_conseillers = $this->model_news->nbConseillers();
        $nb_str_appuie = $this->model_news->nbStrAppuie();

        if ($etab_id_get) {
            // If 'etab_id' exists in the session and matches the GET parameter, use the session value
            $this->session->set_userdata('etab_id', $etab_id_get);
            $actualite_all = $this->model_news->news_section_etab($etab_id_get);
            $competitions_all = $this->model_news->fetchDataCompetitonsEtab($etab_id_get);
            $formations_all = $this->model_formation->getAllFormations_etab($etab_id_get);
            $coaching_sessions_all = $this->model_coaching->getAllCoachingDept($etab_id_get);
        } else {
            // If 'etab_id' does not match or session doesn't exist, update session with 'etab_id_get'

            $actualite_all = $this->model_news->news_section();
            $competitions_all = $this->model_news->fetchDataCompetitons();
            $formations_all = $this->model_formation->getAllFormations();
            $coaching_sessions_all = $this->model_coaching->getAllCoaching();
        }


        ?>
        <style>
            .custom__user__box {
                background-color: transparent;
                /* Light gray background */
                border: 2px solid transparent;
                /* Light border */
                padding: 20px;
                /* Space inside the box */
                border-radius: 10px;
                /* Rounded corners */

                height: 100%;
                /* Match the height of the left section */
            }

            .custom__review__grid {
                margin-bottom: 15px;
                /* Space between user cards */
            }

            .aboutarea__img__3 img {
                border-radius: 50%;
                /* Circular profile images */
                margin-right: 10px;
                /* Space between image and text */
            }

            .herobannerarea__icon .hero__icon__5 {
                bottom: 70%;
                right: 5%;
            }

            .herobannerarea__icon .hero__icon__6 {
                bottom: 80%;
                left: 5%;
                height: 80px;
            }

            @media (min-width: 1012px) and (max-width: 1500px) {
                .herobannerarea__icon .hero__icon__6 {
                    bottom: 80%;
                    left: 2%;
                    height: 80px;
                }
            }

            .registerarea {
                background-image: url(<?= base_url('public/new/img/teenagers.jpg') ?>);
                background-position-y: 65%;
                background-size: 100%;
                background-repeat: no-repeat;
            }

            .aboutarea__img__inner .aboutarea__img .aboutimg__2 {
                bottom: 55%;
            }

            .brandarea__wraper .brandarea__img {
                width: 3% !important;
            }
        </style>
        <!-- theme fixed shadow -->
        <div style="padding: 15px;background: #fd951b;">
            <div class="theme__shadow__circle"></div>
            <div class="theme__shadow__circle shadow__right"></div>
        </div>
        <!-- theme fixed shadow -->
        <!-- herobannerarea__section__start -->
        <div class="herobannerarea herobannerarea__box" style="height: 400px !important;">
            <div class="container">
                <div class="row" style="align-items: start;">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                        <div class="herobannerarea__content__wraper">

                            <div class="herobannerarea__title">
                                <div class="herobannerarea__small__title">
                                    <span>Education Solution</span>
                                </div>
                                <div class="herobannerarea__title__heading__2">
                                    <h2 style="font-size: 30px !important; line-height:40px !important">Bienvenue dans votre Plateforme 4C</h2>
                                </div>
                            </div>

                            <div class="herobannerarea__text">
                                <p>La Plateforme 4C de l’Université de Sousse est une structure d’accompagnement universitaire des étudiants porteurs d’idées de projets. </p>
                            </div>
                            <!-- <div class="hreobannerarea__button">
                                <a class="herobannerarea__button__1" href="#">View Courses</a>
                                <a class="herobannerarea__button__2" href="#">Find out more
                                    <i class="icofont-long-arrow-right"></i>
                                </a>
                            </div> -->
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                        <div class="aboutarea__img__inner text-center">
                            <div class="aboutarea__img" data-tilt>
                                <img loading="lazy" class="aboutimg__1" src="<?php echo base_url() ?>public/new/img/about/about_8.png" height="400" alt="aboutimg">
                                <img loading="lazy" class="aboutimg__2" src="<?php echo base_url() ?>public/new/img/about/about11.png" height="350" alt="aboutimg">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="herobannerarea__icon">
                <img loading="lazy" class="hero__icon__1" src="<?php echo base_url() ?>public/new/img/register/register__2.png" alt="photo">
                <img loading="lazy" class="hero__icon__2" src="<?php echo base_url() ?>public/new/img/herobanner/herobanner__6.png" alt="photo">
                <img loading="lazy" class="hero__icon__3" src="<?php echo base_url() ?>public/new/img/herobanner/herobanner__7.png" alt="photo">
                <img loading="lazy" class="hero__icon__4" src="<?php echo base_url() ?>public/new/img/herobanner/herobanner__7.png" alt="photo">
                <img loading="lazy" class="hero__icon__5" src="<?= $qrCode ?>" width="80" height="100" alt="qrcode">
                <a href="<?php echo base_url() ?>reseau_4c">
                    <img loading="lazy" class="hero__icon__6" src="<?php echo base_url() ?>public/new/img/herobanner/4c.png" height="100" alt="photo">
                </a>
            </div>


        </div>
        <!-- herobannerarea__section__end-->

        <!-- brand__section__start -->
        <div class="brandarea__2">
            <div class="container">
                <div class="brandarea__wraper brandarea__wraper__2">
                    <div class="brandarea__slider">
                        <?php foreach ($partenaires as $partenaire): ?>
                            <div class="brandarea__img">
                                <a href="<?= $partenaire['url'] ?>" target="_blank">
                                    <img loading="lazy" src="<?php echo base_url() ?>assets/assets/images/<?= $partenaire['logo'] ?>" alt="brand">
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- brand__section__end -->

        <!-- aboutarea__2__section__start -->
        <div class="aboutarea__2 sp_top_30">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                        <div class="about__right__wraper__2">
                            <div class="educationarea__img" data-tilt>
                                <img loading="lazy" class="aboutarea__2__img__1" src="<?php echo base_url() ?>public/new/img/about/grad.png" width="450" height="484" alt="education">
                                <img loading="lazy" class="aboutarea__2__img__2" src="<?php echo base_url() ?>public/new/img/about/about33.jpeg" width="270" height="170" alt="education">
                                <img loading="lazy" class="aboutarea__2__img__3" src="<?php echo base_url() ?>public/new/img/about/about_4.png" alt="education">
                                <img loading="lazy" class="aboutarea__2__img__4" src="<?php echo base_url() ?>public/new/img/about/about_11.png" alt="education">
                            </div>
                            <div class="aboutarea__2__text">
                                <div class="aboutarea__counter">
                                    <span class="counter">
                                        <?= $nb_students ?></span>
                                </div>

                                <p>Étudiants Inscrits</p>


                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-up">

                        <div class="aboutarea__content__wraper">
                            <div class="aboutarea__button">
                                <div class="default__small__button">À propos de nous</div>
                            </div>
                            <div class="aboutarea__headding heading__underline">
                                <h2>Bienvenue Dans <span>Votre Plateforme</span> 4C</h2>
                            </div>
                            <div class="aboutarea__para aboutarea__para__2">
                                <!-- <p>25+Contrary to popular belief, Lorem Ipsum is not simply random text roots in a piece of classical Latin literature from 45 BC</p> -->
                            </div>
                            <div class="aboutarea__list__2">
                                <ul>
                                    <li>
                                        <i class="icofont-check"></i> Formation et Certification
                                    </li>

                                    <li>
                                        <i class="icofont-check"></i> Conseil, informations et renseignement
                                    </li>

                                    <li>
                                        <i class="icofont-check"></i> Offres de stages et d'emploi
                                    </li>
                                    <li>
                                        <i class="icofont-check"></i> Activités estudiantines des clubs et assocaitions
                                    </li>
                                    <li>
                                        <i class="icofont-check"></i> Mobilité internationale
                                    </li>
                                </ul>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- aboutarea__2__section__end -->

        <!-- counter__section__start -->
        <div class="counterarea sp_bottom_100 sp_top_50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                        <div class="counterarea__text__wraper">
                            <div class="counter__img">
                                <img loading="lazy" src="<?php echo base_url() ?>public/new/img/counter/counter__1.png" alt="counter">
                            </div>
                            <div class="counter__content__wraper">
                                <div class="counter__number">
                                    <span class="counter"><?= $nb_formations ?></span>

                                </div>
                                <p>Formations Disponobles</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                        <div class="counterarea__text__wraper">
                            <div class="counter__img">
                                <img loading="lazy" src="<?php echo base_url() ?>public/new/img/counter/counter__2.png" alt="counter">
                            </div>
                            <div class="counter__content__wraper">
                                <div class="counter__number">
                                    <span class="counter"><?= $nb_students ?></span>

                                </div>
                                <p>Total étudaints/diplomés</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                        <div class="counterarea__text__wraper">
                            <div class="counter__img">
                                <img loading="lazy" src="<?php echo base_url() ?>public/new/img/counter/counter__3.png" alt="counter">
                            </div>
                            <div class="counter__content__wraper">
                                <div class="counter__number">
                                    <span class="counter"><?= $nb_conseillers ?></span>

                                </div>
                                <p>Total Conseillers</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                        <div class="counterarea__text__wraper" style="width: max-content;">
                            <div class="counter__img">
                                <img loading="lazy" src="<?php echo base_url() ?>public/new/img/counter/counter__4.png" alt="counter">
                            </div>
                            <div class="counter__content__wraper">
                                <div class="counter__number">
                                    <span class="counter"><?= $nb_str_appuie ?></span>

                                </div>
                                <p>Structures d'appuie/Entreprises</p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- counter__section__end-->


        <!-- populer__section__start -->
        <div class="populerarea__2 sp_top_50 sp_bottom_50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 about__wrap__content" data-aos="fade-up">
                        <div class="service__animate__shape__1">
                            <img loading="lazy" src="<?php echo base_url() ?>public/new/img/service/service__shape__1.png" alt="">
                        </div>
                        <div class="populerarea__content__wraper__2">
                            <div class="section__title ">
                                <div class="section__title__button">
                                    <div class="default__small__button">Sujet populaire</div>
                                </div>
                                <div class="section__title__heading">
                                    <h2>Offres Stages & Emploi
                                        <br> Conseils, Informations et Renseignement
                                    </h2>
                                </div>
                            </div>

                            <div class="populerarea__content__2">
                                <p class="populerarea__para__1">Explorez nos offres de stages et d’emploi adaptées à votre profil et à vos ambitions professionnelles. Nous vous accompagnons avec des conseils personnalisés, des informations pratiques et des renseignements utiles pour réussir votre recherche.</p>
                                <p class="populerarea__para__2">Bénéficiez d’un suivi complet, allant de la rédaction de CV et lettres de motivation à la préparation d’entretiens, pour maximiser vos chances d’intégrer le poste de vos rêves. Profitez également d’ateliers et d’outils pour améliorer votre employabilité et accéder aux meilleures opportunités</p>
                            </div>
                            <div class="populerarea__button__2">
                                <a class="default__button" href="<?= base_url() ?>stage_emploi">Explorer Davantage
                                    <i class="icofont-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 service__wrap__content">
                        <div class="service__animate__shape__2">
                            <img loading="lazy" src="<?php echo base_url() ?>public/new/img/service/service__shape__bg__1.png" alt="">
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="fade-up">
                                <div class="single__service">
                                    <div class="service__img">

                                        <svg class="service__icon" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.30281 28.9536H8.45394C9.05625 28.9536 9.48648 29.5426 9.48648 30.2495V36.8465C9.48648 37.6711 9.05625 38.2602 8.45394 38.2602H6.30281C5.78654 38.2602 5.27026 37.6711 5.27026 36.8465V30.2495C5.27026 29.5426 5.78654 28.9536 6.30281 28.9536Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.7027 23.7833H15.8987C16.4257 23.7833 16.8649 24.4239 16.8649 25.3207V36.7228C16.8649 37.6196 16.4257 38.2602 15.8987 38.2602H13.7027C13.0879 38.2602 12.6487 37.6196 12.6487 36.7228V25.3207C12.6487 24.4239 13.0879 23.7833 13.7027 23.7833Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M21.0596 19.6471H23.2108C23.727 19.6471 24.2433 20.412 24.2433 21.1769V36.7303C24.2433 37.6227 23.727 38.2602 23.2108 38.2602H21.0596C20.4573 38.2602 20.0271 37.6227 20.0271 36.7303V21.1769C20.0271 20.412 20.4573 19.6471 21.0596 19.6471Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M28.4381 15.5109H30.5892C31.1055 15.5109 31.6217 16.1499 31.6217 17.0445V36.7265C31.6217 37.6212 31.1055 38.2602 30.5892 38.2602H28.4381C27.8357 38.2602 27.4055 37.6212 27.4055 36.7265V17.0445C27.4055 16.1499 27.8357 15.5109 28.4381 15.5109Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M26.9989 7.6293L23.05 18.137L20.3744 15.4678C15.622 19.6266 9.96272 22.5976 3.63238 24.2568C1.36694 24.9297 0.353173 21.6176 2.74495 21.0505C8.47735 19.533 13.5443 16.8156 17.8363 13.1279L15.5453 10.8879L26.9989 7.6293Z" fill="#FFB31F" />
                                        </svg>



                                        <div class="service__bg__img">
                                            <svg class="service__icon__bg" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.3775 44.4535C54.8582 58.717 39.1005 53.2202 23.1736 47.5697C7.2467 41.9192 -5.18037 32.7111 3.33895 18.4477C11.8583 4.18418 31.6595 -2.79441 47.5803 2.85105C63.5011 8.49652 71.8609 30.2313 63.3488 44.4865L63.3775 44.4535Z" fill="#5F2DED" fill-opacity="0.05" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="service__content service__content__2">
                                        <h3><a href="<?= base_url() ?>stage_emploi">Offres de stages et d'emploi</a></h3>
                                        <p>Découvrez nos opportunités de stage et d'emploi pour booster votre carrière </p>
                                    </div>
                                    <div class="service__button">
                                        <a href="<?= base_url() ?>stage_emploi">Voir Plus
                                            <i class="icofont-long-arrow-right"></i>
                                        </a>
                                    </div>
                                    <div class="service__small__img">
                                        <svg class="icon__hover__img" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.5961 10.265L19 1.33069L10.0022 3.73285L1 6.1306L7.59393 12.6627L14.1879 19.1992L16.5961 10.265Z" stroke="#FFB31F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="single__service">
                                    <div class="service__img">
                                        <svg class="service__icon" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M45.8483 26.6935C45.3965 26.2639 44.7953 26.0262 44.1558 26.0262C43.5164 26.0262 42.9166 26.2639 42.4634 26.6935L33.7409 34.9886C33.7306 34.9886 33.7183 34.9867 33.708 34.9867H25.1438C25.1438 34.9541 25.1458 34.9229 25.1458 34.8898C25.1458 34.2537 25.0301 33.6443 24.8165 33.0772H29.4735C29.7924 33.6951 30.4593 34.1214 31.2316 34.1214C32.314 34.1214 33.193 33.2873 33.193 32.258C33.193 31.2287 32.314 30.3946 31.2316 30.3946C30.4593 30.3946 29.7924 30.821 29.4735 31.4389H23.8321C22.7928 30.2507 21.2243 29.4949 19.4716 29.4949C17.9393 29.4949 16.5502 30.0736 15.53 31.0111L15.5281 31.0092L2.44995 43.5669H15.5486L19.0217 40.2842H33.708C34.1956 40.2842 34.6542 40.1645 35.0526 39.9548C35.325 39.8434 35.5749 39.6827 35.79 39.4776L45.8488 29.9124C46.3015 29.4832 46.5499 28.911 46.5499 28.3029C46.5499 27.6949 46.3015 27.1231 45.8483 26.6935ZM19.4716 37.1422C18.1633 37.1422 17.1034 36.1325 17.1034 34.8902C17.1034 33.6461 18.1633 32.6369 19.4716 32.6369C20.7799 32.6369 21.8397 33.6466 21.8397 34.8902C21.8397 36.1325 20.7799 37.1422 19.4716 37.1422ZM33.6664 38.9106C32.9255 38.9106 32.3253 38.3402 32.3253 37.6352C32.3253 36.9321 32.925 36.3599 33.6664 36.3599C34.4077 36.3599 35.0075 36.9321 35.0075 37.6352C35.0075 38.3402 34.4077 38.9106 33.6664 38.9106ZM36.3001 36.6749C36.133 36.2634 35.8606 35.9028 35.5127 35.6209L42.0537 29.4026C42.2727 29.7814 42.602 30.096 43.0019 30.3024L36.3001 36.6749ZM36.231 9.4762H28.4753V8.49301H36.231V9.4762ZM36.231 12.0986H28.4753V11.1155H36.231V12.0986ZM23.3048 9.4762H15.5486V8.49301H23.3044L23.3048 9.4762ZM23.3048 12.0986H15.5486V11.1155H23.3044L23.3048 12.0986ZM41.057 5.87011H39.3308V4.23132H28.589C27.7295 4.23132 26.9215 4.55004 26.3139 5.1283C26.1517 5.28253 26.0106 5.45121 25.8886 5.63014C25.7666 5.45121 25.6255 5.28253 25.4633 5.1283C24.8557 4.55004 24.0477 4.23132 23.1882 4.23132H12.4464V5.87011H10.7231V23.8991H24.0217C24.2677 24.6582 25.011 25.2103 25.8901 25.2103C26.7691 25.2103 27.5125 24.6586 27.7585 23.8991H41.057V5.87011ZM27.0455 5.82305C27.4576 5.43071 28.0059 5.2145 28.589 5.2145H38.2964L38.2797 20.6211H30.4471C29.0344 20.6211 27.6364 20.9873 26.4237 21.6644L26.407 7.29176C26.4065 6.73727 26.6329 6.21586 27.0455 5.82305ZM13.4803 5.21497H23.1877C23.7708 5.21497 24.3191 5.43118 24.7312 5.82352C25.1433 6.21586 25.3702 6.73773 25.3697 7.29223L25.353 21.6653C24.1388 20.9878 22.7413 20.6215 21.3296 20.6215H13.4803V5.21497Z" fill="#5F2DED" />
                                            <rect x="15" y="8.54175" width="8" height="0.993317" fill="#FFB31F" />
                                            <rect x="28" y="8.54175" width="8" height="0.993317" fill="#FFB31F" />
                                            <rect x="15" y="11.5198" width="8" height="0.993319" fill="#FFB31F" />
                                            <rect x="28" y="11.5198" width="8" height="0.993319" fill="#FFB31F" />
                                        </svg>



                                        <div class="service__bg__img">
                                            <svg class="service__icon__bg" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.3775 44.4535C54.8582 58.717 39.1005 53.2202 23.1736 47.5697C7.2467 41.9192 -5.18037 32.7111 3.33895 18.4477C11.8583 4.18418 31.6595 -2.79441 47.5803 2.85105C63.5011 8.49652 71.8609 30.2313 63.3488 44.4865L63.3775 44.4535Z" fill="#5F2DED" fill-opacity="0.05" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="service__content service__content__2">
                                        <h3><a href="<?= base_url() ?>formations_guest">Formations et Certifications</a></h3>
                                        <p>Boostez vos compétences avec nos formations et certifications adaptées à vos ambitions professionnelles </p>
                                    </div>
                                    <div class="service__button">
                                        <a href="<?= base_url() ?>formations_guest">Voir Plus
                                            <i class="icofont-long-arrow-right"></i>
                                        </a>
                                    </div>
                                    <div class="service__small__img">
                                        <svg class="icon__hover__img" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.5961 10.265L19 1.33069L10.0022 3.73285L1 6.1306L7.59393 12.6627L14.1879 19.1992L16.5961 10.265Z" stroke="#FFB31F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="fade-up">
                                <div class="single__service ss_margin">
                                    <div class="service__img">
                                        <svg class="service__icon" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M28.525 44.0499H20.4753C18.7037 44.0499 17.2625 42.7046 17.2625 41.0509C17.2625 36.723 15.7895 32.4935 13.115 29.1417C11.2743 26.835 10.3045 24.0912 10.3103 21.2067C10.3172 17.7711 11.7888 14.4906 14.4541 11.9697C17.1201 9.44796 20.6146 8.03229 24.2939 7.98346C28.1232 7.9323 31.7312 9.28502 34.4566 11.7915C37.1864 14.302 38.6898 17.6547 38.6898 21.2322C38.6898 24.0423 37.7594 26.7272 35.9993 28.9965C33.2113 32.5912 31.7377 36.7597 31.7377 41.0511C31.7377 42.7046 30.2964 44.0499 28.525 44.0499ZM24.5008 10.6603C24.4454 10.6603 24.3904 10.6607 24.3349 10.6614C18.3004 10.7416 13.1927 15.5731 13.1814 21.2117C13.1767 23.5138 13.9501 25.7029 15.418 27.5424C18.4589 31.3533 20.1335 36.1507 20.1335 41.0509C20.1335 41.2278 20.2869 41.3716 20.4752 41.3716H28.5249C28.7133 41.3716 28.8665 41.2278 28.8665 41.051C28.8665 36.1921 30.5286 31.4809 33.6733 27.4265C35.0768 25.6168 35.8187 23.4749 35.8187 21.2321C35.8187 18.3773 34.6191 15.7019 32.4409 13.6987C30.3067 11.7359 27.4925 10.6603 24.5008 10.6603Z" fill="#5F2DED" />
                                            <path d="M34.5884 35.3186H14.4117V37.9969H34.5884V35.3186Z" fill="#5F2DED" />
                                            <path d="M23.8501 30.4466L21.4301 29.0054L24.8268 24.0417H21.5536C21.0311 24.0417 20.5498 23.7768 20.297 23.3501C20.0444 22.9235 20.0602 22.4024 20.3384 21.9897L25.0805 14.9543L27.5109 16.38L24.1519 21.3634H27.4464C27.9708 21.3634 28.4533 21.63 28.7053 22.059C28.9573 22.4879 28.9385 23.0109 28.6564 23.4232L23.8501 30.4466Z" fill="#FFB31F" />
                                            <path d="M25.9355 2.17908H23.0645V6.19654H25.9355V2.17908Z" fill="#5F2DED" />
                                            <path d="M10.6816 6.93133L8.65027 8.8241L11.6922 11.6649L13.7235 9.77218L10.6816 6.93133Z" fill="#5F2DED" />
                                            <path d="M38.3173 6.93027L35.2754 9.77112L37.3067 11.6639L40.3486 8.82304L38.3173 6.93027Z" fill="#5F2DED" />
                                        </svg>



                                        <div class="service__bg__img">
                                            <svg class="service__icon__bg" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.3775 44.4535C54.8582 58.717 39.1005 53.2202 23.1736 47.5697C7.2467 41.9192 -5.18037 32.7111 3.33895 18.4477C11.8583 4.18418 31.6595 -2.79441 47.5803 2.85105C63.5011 8.49652 71.8609 30.2313 63.3488 44.4865L63.3775 44.4535Z" fill="#5F2DED" fill-opacity="0.05" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="service__content service__content__2">
                                        <h3><a href="<?= base_url() ?>mobilite_stage_emploi">Mobilité internationale</a></h3>
                                        <p>Vivez une expérience enrichissante grâce à nos opportunités de mobilité internationale </p>
                                    </div>
                                    <div class="service__button">
                                        <a href="<?= base_url() ?>mobilite_stage_emploi">Voir Plus
                                            <i class="icofont-long-arrow-right"></i>
                                        </a>
                                    </div>
                                    <div class="service__small__img">
                                        <svg class="icon__hover__img" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.5961 10.265L19 1.33069L10.0022 3.73285L1 6.1306L7.59393 12.6627L14.1879 19.1992L16.5961 10.265Z" stroke="#FFB31F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="single__service">
                                    <div class="service__img">

                                        <svg class="service__icon" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.30281 28.9536H8.45394C9.05625 28.9536 9.48648 29.5426 9.48648 30.2495V36.8465C9.48648 37.6711 9.05625 38.2602 8.45394 38.2602H6.30281C5.78654 38.2602 5.27026 37.6711 5.27026 36.8465V30.2495C5.27026 29.5426 5.78654 28.9536 6.30281 28.9536Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.7027 23.7833H15.8987C16.4257 23.7833 16.8649 24.4239 16.8649 25.3207V36.7228C16.8649 37.6196 16.4257 38.2602 15.8987 38.2602H13.7027C13.0879 38.2602 12.6487 37.6196 12.6487 36.7228V25.3207C12.6487 24.4239 13.0879 23.7833 13.7027 23.7833Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M21.0596 19.6471H23.2108C23.727 19.6471 24.2433 20.412 24.2433 21.1769V36.7303C24.2433 37.6227 23.727 38.2602 23.2108 38.2602H21.0596C20.4573 38.2602 20.0271 37.6227 20.0271 36.7303V21.1769C20.0271 20.412 20.4573 19.6471 21.0596 19.6471Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M28.4381 15.5109H30.5892C31.1055 15.5109 31.6217 16.1499 31.6217 17.0445V36.7265C31.6217 37.6212 31.1055 38.2602 30.5892 38.2602H28.4381C27.8357 38.2602 27.4055 37.6212 27.4055 36.7265V17.0445C27.4055 16.1499 27.8357 15.5109 28.4381 15.5109Z" fill="#5F2DED" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M26.9989 7.6293L23.05 18.137L20.3744 15.4678C15.622 19.6266 9.96272 22.5976 3.63238 24.2568C1.36694 24.9297 0.353173 21.6176 2.74495 21.0505C8.47735 19.533 13.5443 16.8156 17.8363 13.1279L15.5453 10.8879L26.9989 7.6293Z" fill="#FFB31F" />
                                        </svg>



                                        <div class="service__bg__img">
                                            <svg class="service__icon__bg" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.3775 44.4535C54.8582 58.717 39.1005 53.2202 23.1736 47.5697C7.2467 41.9192 -5.18037 32.7111 3.33895 18.4477C11.8583 4.18418 31.6595 -2.79441 47.5803 2.85105C63.5011 8.49652 71.8609 30.2313 63.3488 44.4865L63.3775 44.4535Z" fill="#5F2DED" fill-opacity="0.05" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="service__content service__content__2">
                                        <h3><a href="<?= base_url() ?>institutionnel">Clubs et Associations</a></h3>
                                        <p>Rejoignez nos clubs et associations pour vivre des expériences enrichissantes et développer votre réseau dans un cadre convivial </p>
                                    </div>
                                    <div class="service__button">
                                        <a href="<?= base_url() ?>register">S'inscrire
                                            <i class="icofont-long-arrow-right"></i>
                                        </a>
                                    </div>
                                    <div class="service__small__img">
                                        <svg class="icon__hover__img" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.5961 10.265L19 1.33069L10.0022 3.73285L1 6.1306L7.59393 12.6627L14.1879 19.1992L16.5961 10.265Z" stroke="#FFB31F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>


                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- populer__section__end-->


        <!-- grid__section__start -->
        <div class="gridarea gridarea__2">
            <div class="container">
                <div class="row grid__row">

                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12" data-aos="fade-up">
                        <div class="section__title__2">
                            <div class="section__title__button">
                                <div class="default__small__button">Nos Activités</div>
                            </div>
                            <div class="section__title__heading__2 section__title__heading__3 heading__fontsize__2">
                                <h2 style="font-size: 30px !important;">Compétitions & Formations & Coaching</h2>
                            </div>
                        </div>
                    </div>



                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12" data-aos="fade-up">
                        <div class="gridfilter_nav grid__filter__2 gridFilter">
                            <button class="active" data-filter=".filter1" class="">Compétitions </button>
                            <button data-filter=".filter2" class="">Formations </button>
                            <button data-filter=".filter3" class="">Coaching </button>
                        </div>
                    </div>
                </div>





                <div class="row grid" data-aos="fade-up">
                    <?php foreach ($competitions_all as $competition): ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 grid-item filter1 ">
                            <div class="gridarea__wraper">
                                <div class="gridarea__img">
                                    <a href="<?= base_url() ?>competition">
                                        <img loading="lazy"
                                            src="
                                            <?php
                                            if (strpos($competition['photo'], base_url('assets/assets/images')) === false) {
                                                echo base_url('assets/assets/images/' . $competition['photo']);
                                            } else {
                                                echo $competition['photo'];
                                            }
                                            ?>" width="200" height="250" alt="grid">
                                    </a>
                                    <div class="gridarea__small__button">
                                        <!-- <div class="grid__badge">Data & Tech</div> -->
                                    </div>
                                    <div class="gridarea__small__icon">
                                        <a href="#"><i class="icofont-heart-alt"></i></a>
                                    </div>

                                </div>
                                <div class="gridarea__content">
                                    <div class="gridarea__list">
                                        <ul>
                                            <!-- <li>
                                            <i class="icofont-book-alt"></i> 23 Lesson
                                        </li> -->
                                            <li style="white-space: nowrap;">
                                                <i class="icofont-clock-time"></i> <?php echo $competition['date_debut'] . '/' . $competition['date_fin'] ?>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="gridarea__heading">
                                        <h3><a href="<?= base_url() ?>competition"><?php echo $competition['nom'] ?></a></h3>
                                    </div>
                                    <div class="gridarea__price">
                                        <!-- $32.00 <del>/ $67.00</del>
                                    <span> <del class="del__2">Free</del></span> -->

                                    </div>
                                    <div class="gridarea__bottom">

                                        <!-- <a href="instructor-details.html">
                                        <div class="gridarea__small__img">
                                            <img loading="lazy"  src="<?php echo base_url() ?>public/new/img/grid/grid_small_1.jpg" alt="grid">
                                            <div class="gridarea__small__content">
                                                <h6>Micle Jhon</h6>
                                            </div>
                                        </div>
                                    </a> -->

                                        <!-- <div class="gridarea__star">
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <span>(44)</span>
                                    </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php foreach ($formations_all as $formation): ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 grid-item filter2">
                            <div class="gridarea__wraper">
                                <div class="gridarea__img">
                                    <img loading="lazy" src="<?php echo isset($formation['thumbnail']) && !empty($formation['thumbnail'])
                                                                    ? base_url('assets/assets/images/' . $formation['thumbnail'])
                                                                    : base_url('assets/assets/images/10d6ab35-8ccf-46c7-916c-8cc3943c143a.jpeg'); ?>"
                                        width="200" height="250" alt="grid">
                                    <div class="gridarea__small__button">
                                        <div class="grid__badge blue__color"><?= $formation['nom_dom'] ?></div>
                                    </div>
                                    <div class="gridarea__small__icon">
                                        <a href="<?= base_url() ?>formations_guest"><i class="icofont-heart-alt"></i></a>
                                    </div>

                                </div>
                                <div class="gridarea__content">
                                    <div class="gridarea__list">
                                        <ul>
                                            <li>
                                                <i class="icofont-book-alt"></i> <?= $formation['nb_seance'] . ' séances' ?>
                                            </li>
                                            <li style="white-space: nowrap;">
                                                <i class="icofont-clock-time"></i> <?= $formation['date_debut'] . '/' . $formation['date_fin'] ?>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="gridarea__heading">
                                        <h3><a href="<?= base_url() ?>formations_guest"><?= $formation['nom'] ?></a></h3>
                                    </div>
                                    <!-- <div class="gridarea__price green__color">
                                    $32.00<del>/$67.00</del>
                                    <span>.Free</span>

                                </div> -->
                                    <div class="gridarea__bottom">

                                        <a href="javascript:void(0)" onclick="viewSubject(<?= $formation['referent_id'] ?>)">
                                            <div class="gridarea__small__img">
                                                <img loading="lazy" src="<?= $formation['photo_ref'] ? base_url('assets/assets/images/' . $formation['photo_ref']) : base_url('public/new/img/about/user.png') ?>" alt="grid">
                                                <div class="gridarea__small__content">
                                                    <h6><?= $formation['nom_ref'] ?></h6>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- <div class="gridarea__star">
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <span>(44)</span>
                                    </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>


                    <?php foreach ($coaching_sessions_all as $coaching): ?>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 grid-item filter3">
                            <div class="gridarea__wraper">
                                <div class="gridarea__img">
                                    <img loading="lazy" src="<?php echo isset($coaching['thumbnail']) && !empty($coaching['thumbnail'])
                                                                    ? base_url('assets/assets/images/' . $coaching['thumbnail'])
                                                                    : base_url('assets/assets/images/10d6ab35-8ccf-46c7-916c-8cc3943c143a.jpeg'); ?>"
                                        width="200" height="250" alt="grid">
                                    <div class="gridarea__small__button">
                                        <div class="grid__badge blue__color"><?= $coaching['nom_dom'] ?></div>
                                    </div>
                                    <div class="gridarea__small__icon">
                                        <a href="<?= base_url() ?>coaching_guest"><i class="icofont-heart-alt"></i></a>
                                    </div>

                                </div>
                                <div class="gridarea__content">
                                    <div class="gridarea__list">
                                        <ul>
                                            <li>
                                                <i class="icofont-book-alt"></i> <?= $coaching['nb_seance'] . ' séances' ?>
                                            </li>
                                            <li style="white-space: nowrap;">
                                                <i class="icofont-clock-time"></i> <?= $coaching['date_debut'] . '/' . $coaching['date_fin'] ?>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="gridarea__heading">
                                        <h3><a href="<?= base_url() ?>coaching_guest"><?= $coaching['nom'] ?></a></h3>
                                    </div>
                                    <!-- <div class="gridarea__price green__color">
                                    $32.00<del>/$67.00</del>
                                    <span>.Free</span>

                                </div> -->
                                    <div class="gridarea__bottom">
                                        <a href="javascript:void(0)" onclick="viewSubject(<?= $formation['referent_id'] ?>)">
                                            <div class="gridarea__small__img">
                                                <img loading="lazy" src="<?= $coaching['photo_ref'] ? base_url('assets/assets/images/' . $coaching['photo_ref']) : base_url('public/new/img/about/user.png') ?>" alt="grid">
                                                <div class="gridarea__small__content">
                                                    <h6><?= $coaching['nom_ref'] ?></h6>
                                                </div>
                                            </div>
                                        </a>
                                        <!-- <div class="gridarea__star">
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <i class="icofont-star"></i>
                                        <span>(44)</span>
                                    </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <!-- grid__section__end -->

        <!-- register__section__start-->
        <div class="registerarea sp_top_90">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                        <div class="registerarea__wraper">
                            <div class="section__title registerarea__section__title">
                                <div class="section__title__button">
                                    <div class="default__small__button">Structure D'appui</div>
                                </div>
                                <div class="section__title__heading heading__underline">
                                    <h2>Enregistrez votre Compte Obtenez un accès <small>gratuit</small> aux services d’accompagnement et de renforcement des compétences</h2>
                                </div>
                            </div>
                            <div class="registerarea__content">
                                <div class="registerarea__video">
                                    <div class="video__pop__btn">
                                        <a class="video-btn" href="https://www.youtube.com/watch?v=7BOKK1qBXK0"> <img loading="lazy"
                                                src="<?php echo base_url() ?>public/new/img/icon/video.png" alt=""></a>
                                    </div>
                                    <div class="registerarea__para">
                                        <p>Salon d'emploi
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12" data-aos="fade-up">
                        <div class="registerarea__form">
                            <div class="registerarea__form__heading">
                                <h4>Remplissez votre inscription</h4>
                            </div>
                            <form action="#">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <input class="register__input" type="text" placeholder="Nom" readonly>
                                    </div>
                                    <div class="col-xl-6">
                                        <input class="register__input" type="text" placeholder="Prénom" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <input class="register__input" type="text" placeholder="Email" readonly>
                                    </div>
                                    <div class="col-xl-6">
                                        <input class="register__input" type="text" placeholder="Téléphone" readonly>
                                    </div>
                                </div>
                                <input class="register__input" type="text" placeholder="Raison Sociale" readonly>
                                <!-- <select class="register__input" name="type_str" id="type_str" style="color:#767676">
                                    <option value="">Type Établissement</option>
                                    <option value="etab_public">Établissement Public</option>
                                    <option value="etab_prive">Établissement Privé</option>
                                </select> -->
                                <div class="registerarea__button">
                                    <a class="default__button" href="<?= base_url('register') ?>">S'inscrire
                                        <i class="icofont-long-arrow-right"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="registerarea__img">
                <img loading="lazy" class="register__1" src="<?php echo base_url() ?>public/new/img/register/register__1.png" alt="register">
                <img loading="lazy" class="register__2" src="<?php echo base_url() ?>public/new/img/register/register__2.png" alt="register">
                <img loading="lazy" class="register__3" src="<?php echo base_url() ?>public/new/img/register/register__3.png" alt="register">
            </div>
        </div>
        <!-- register__section__start-->

        <!-- Learning__section__start -->

        <!-- Learning__section__end-->

        <!-- about__section__3__start -->
        <div class="aboutarea__3 testimonial__area__2 sp_bottom_90 sp_top_120">
            <div class="container">
                <div class="row">
                    <!-- Section Title -->
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 custom__review__grid" data-aos="fade-up">
                        <div class="section__title aboutarea__3__section__title">
                            <div class="section__title__button">
                                <div class="default__small__button">Notre Equipe </div>
                            </div>
                            <div class="section__title__heading">
                                <h2>Notre Equipe/ Nos Conseillers
                                </h2>
                            </div>
                        </div>
                        <div class="aboutarea__3__content">
                            <p>Le 4C peut faire partie d'une communauté qui repose sur l'échange d'experiences, ceci grâce aux outils de communication
                                avec nos conseillers </p>
                        </div>
                        <div class="aboutarea__3__button">
                            <a class="default__button" href="<?= base_url() ?>nos_conseillers">Voir Plus
                                <i class="icofont-long-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Users Section Inside Box -->
                    <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12 custom__user__box">
                        <div class="row">
                            <?php
                            $counter = 0;
                            foreach ($conseillers as $conseiller) { ?>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 custom__review__grid" data-aos="fade-up">
                                    <div class="aboutarea__content__wraper__3">
                                        <div class="aboutarea__img__3">
                                            <img loading="lazy" src="<?= $conseiller['photo'] ? base_url('assets/assets/images/' . $conseiller['photo']) : base_url('public/new/img/about/user.png') ?>" width="50" height="50" alt="about">
                                            <div class="aboutarea__img__name">
                                                <h6><?= $conseiller['prenom'] . ' ' . $conseiller['nom'] ?></h6>
                                                <p><?= $conseiller['domaine'] ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>



            </div>
            <div class="aboutarea__img__3">
                <img loading="lazy" class="aboutarea__3__img__1" src="<?php echo base_url() ?>public/new/img/about/about_6.png" alt="about">
                <img loading="lazy" class="aboutarea__3__img__2" src="<?php echo base_url() ?>public/new/img/about/about_7.png" alt="about">
                <!-- <img loading="lazy" class="aboutarea__3__img__3" src="<?php echo base_url() ?>public/new/img/about/about_9.png" alt="about"> -->
            </div>
        </div>
        <!-- about__section__3__end -->

        <!-- blog__section__start -->
        <div class="blogarea sp_bottom_70 sp_top_100">
            <div class="container">
                <div class="row" data-aos="fade-up">
                    <div class="col-xl-12">
                        <div class="section__title text-center">
                            <div class="section__title__button">
                                <div class="default__small__button">Actualités</div>
                            </div>
                            <div class="section__title__heading">
                                <h2>Actualités Récentes</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php if (!empty($actualite_all) && is_array($actualite_all)): ?>
                        <!-- Main News -->
                        <div class="col-xl-8 col-lg-8" data-aos="fade-up">
                            <?php $mainNews = array_shift($actualite_all); // Get the first news for the main section 
                            ?>
                            <div class="blogarea__content__wraper">
                                <div class="blogarea__img">
                                    <img loading="lazy" src="<?php echo base_url() ?>assets/assets/images/<?php echo $mainNews['image']; ?>" alt="blog">
                                    <div class="blogarea__date">
                                        <?php
                                        $date = date_create($mainNews['created_at']);
                                        echo date_format($date, 'd');
                                        ?>
                                        <span><?php echo date_format($date, 'M'); ?></span>
                                    </div>
                                </div>
                                <div class="blogarea__text__wraper">
                                    <h3><a href="<?php echo base_url() ?>actualite"><?php echo $mainNews['titre']; ?></a></h3>
                                    <div class="blogarea__para">
                                        <p><?php echo $mainNews['content']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Side News -->
                        <div class="col-xl-4 col-lg-4" data-aos="fade-up">
                            <?php foreach ($actualite_all as $news): ?>
                                <div class="blogarea__content__wraper">
                                    <div class="blogarea__img">
                                        <img loading="lazy" src="<?php echo base_url() ?>assets/assets/images/<?php echo $news['image']; ?>" alt="blog">
                                        <div class="blogarea__date small__date">
                                            <?php
                                            $date = date_create($news['created_at']);
                                            echo date_format($date, 'd');
                                            ?>
                                            <span><?php echo date_format($date, 'M'); ?></span>
                                        </div>
                                    </div>
                                    <div class="blogarea__text__wraper blogarea__text__wraper__2">
                                        <h3><a href="<?php echo base_url() ?>actualite"><?php echo $news['titre']; ?></a></h3>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>No news available.</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <!-- blog__section__end -->


        <!-- view modal start -->
        <div class="modal login-pupup-modal fade" id="exampleModal-login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="transform: none;">
                    <div class="modal-header">

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="transform: none;">
                        <div class="blog-listing-content">
                            <div class="thumbnail" style="display:flex;justify-content: center;;height:100%;">
                                <img id="act-image" src="#" alt="Business-Blog" style="height: 80px;  max-width: 80%;max-height: 100%;object-fit: cover;">
                            </div>

                            <h4 class="title animated fadeIn" id="title" style="text-align:center"></h4>

                            <p class="disc" id="extract" style="text-align:center"></p>
                            <p class="disc" id="emailmail" style="text-align:center"></p>
                            <p class="disc" id="linkedinin" style="text-align:center"></p>

                            <!-- quote area start -->

                            <!-- quote area end -->

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- view modal end -->

        <script>
            function viewSubject(conseiller_id) {
                // Show the modal
                $("#exampleModal-login").modal('show');
                fetch(`tuteur/getTuteurInfo/${conseiller_id}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json(); // Parse the JSON response
                    })
                    .then(response => {
                        console.log(response); // Log the data to confirm structure

                        const {
                            nom,
                            prenom,
                            email,
                            linkedin,
                            photo,
                            domaines
                        } = response; // Access the data correctly
                        if (photo) {
                            conseiller_photo = document.querySelector('#act-image').setAttribute('src', "assets/assets/images/" + photo)
                        } else {
                            conseiller_photo = document.querySelector('#act-image').setAttribute('src', "public/new/img/about/user.png")
                        }
                        // Update the modal content
                        $('#title').html(prenom + ' ' + nom);
                        $('#extract').html('Domaine : ' + domaines);
                        $('#emailmail').html('<i class="icofont-ui-message"></i> ' + email);
                        $('#linkedinin').html('<i class="icofont-linkedin"></i> ' + linkedin);
                        conseiller_photo
                    })
                    .catch(error => {
                        console.error('There was a problem with the fetch operation:', error);
                    });
            }
        </script>