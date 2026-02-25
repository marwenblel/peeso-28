<?php
$nb_formations =$this->model_news->nbFormations();
$nb_students = $this->model_news->nbStudents();
$nb_conseillers = $this->model_news->nbConseillers();
$nb_coaching =$this->model_news->nbCoaching();
$nb_partenaires = $this->model_news->nbPartenanires();
?>
<div class="col-xl-9 col-lg-9 col-md-12">
                            <div class="dashboard__content__wraper">
                                <div class="dashboard__section__title">
                                    <h4>Dashboard</h4>
                                </div>
                                <div class="row">
                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__1.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter">13</span>+

                                                    </div>
                                                    <p>Certificats</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__2.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter"><?= $nb_formations ?></span>

                                                    </div>
                                                    <p>Formations</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__3.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter"><?= $nb_coaching ?></span>

                                                    </div>
                                                    <p>Sessions de Coaching</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__4.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter"><?= $nb_conseillers ?></span>

                                                    </div>
                                                    <p>Total Conseillers</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__3.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter"><?= $nb_students ?></span>

                                                    </div>
                                                    <p>Total Étudiants</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-12 col-12">
                                        <div class="dashboard__single__counter">
                                            <div class="counterarea__text__wraper">
                                                <div class="counter__img">
                                                    <img loading="lazy"  src="<?=base_url()?>public/new/img/counter/counter__4.png" alt="counter">
                                                </div>
                                                <div class="counter__content__wraper">
                                                    <div class="counter__number">
                                                        <span class="counter"><?= $nb_partenaires ?></span>

                                                    </div>
                                                    <p>Partenaires</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                         
                    </div>