<div class="tab-content tab__content__wrapper" id="myTabContent">


                            <div class="tab-pane fade" id="projects__one" role="tabpanel" aria-labelledby="projects__one">

                                <div class="row">
                                    <?php
                                      foreach($coaching_sessions as $coaching){        
                                        $profile_picture = base_url('assets/assets/images/'.$coaching['profile_picture']) ;
                                        if($coaching['thumbnail']){
                                            $photo = base_url('assets/assets/images/'.$coaching['thumbnail']) ;
                                        }
                                        else{
                                            $photo = base_url('public/new/img/grid/grid_1.png') ;
                                        }
                                    
                                    ?>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                                        <div class="gridarea__wraper gridarea__wraper__2">
                                            <div class="gridarea__img">
                                                <a href="#"><img loading="lazy"  src="<?=$photo?>" alt="grid"></a>
                                                
                                                <div class="gridarea__small__icon">
                                                    <a href="#"><i class="icofont-heart-alt"></i></a>
                                                </div>

                                            </div>
                                            <div class="gridarea__content">
                                                <div class="gridarea__list">
                                                    <ul>
                                                        <li>
                                                            <i class="icofont-book-alt"></i> <?=$coaching['nb_seance']?>


                                                        </li>
                                                        <li>
                                                            <i class="icofont-clock-time"></i>  <?=$coaching['date_debut']?> Séances

                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="gridarea__heading">
                                                    <h3><a href="#"><?=$coaching['nom']?></a></h3>
                                                </div>
                                               
                                                <div class="gridarea__bottom">

                                                    <a href="#">
                                                        <div class="gridarea__small__img">
                                                            <img loading="lazy"  src="<?=$profile_picture?>" alt="grid">
                                                            <div class="gridarea__small__content">
                                                                <h6><?=$coaching['referent']?></h6>
                                                            </div>
                                                        </div>
                                                    </a>

                                               
                                                </div>
                                                <a class="default__button" style="margin-top:15px;width:100%" href="<?=base_url('logged')?>">S'inscrire</a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                      }
                                    
                                    ?>
                         
                                  </div>
                                </div>      
                            </div>  
                            <div class="tab-pane fade active show" id="projects__two" role="tabpanel" aria-labelledby="projects__two">
                                    <?php
                                      foreach($coaching_sessions as $coaching){        
                                        $profile_picture = base_url('assets/assets/images/'.$coaching['profile_picture']) ;
                                        if($coaching['thumbnail']){
                                            $photo = base_url('assets/assets/images/'.$coaching['thumbnail']) ;
                                        }
                                        else{
                                            $photo = base_url('public/new/img/grid/grid_1.png') ;
                                        }
                                    
                                    ?>       
                                <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
                                    <div class="gridarea__img">
                                        <a href="#"><img loading="lazy"  src="<?=$photo?>" alt="grid"></a>
                                        <div class="gridarea__small__icon">
                                            <a href="#"><i class="icofont-heart-alt"></i></a>
                                        </div>

                                    </div>
                                    <div class="gridarea__content">
                                        <div class="gridarea__list">
                                            <ul>
                                                <li>
                                                    <i class="icofont-book-alt"></i> <?=$coaching['nb_seance']?> Séances
                                                </li>
                                                <li>
                                                    <i class="icofont-clock-time"></i> <?=$coaching['date_debut']?>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="gridarea__heading">
                                            <h3><a href="#"><?=$coaching['nom']?>
                                                        </a></h3>
                                        </div>
                                        
                                        <div class="gridarea__bottom">
                                            <div class="gridarea__bottom__left">
                                                <a href="#">
                                                    <div class="gridarea__small__img">
                                                        <img loading="lazy"  src="<?=$profile_picture?>" alt="grid">
                                                        <div class="gridarea__small__content">
                                                            <h6><?=$coaching['referent']?></h6>
                                                        </div>
                                                    </div>
                                                </a>

                                              
                                            </div>


                                           
                                        </div>
                                        <a class="default__button" style="margin-top:15px;width:100%" href="<?=base_url('logged')?>">S'inscrire</a>
                                    </div>
                                </div>
                                <?php
                                      }
                                ?>
                            </div>
 </div> 