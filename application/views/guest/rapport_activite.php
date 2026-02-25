<div class="tab-content tab__content__wrapper" id="myTabContent">


                            <div class="tab-pane fade" id="projects__one" role="tabpanel" aria-labelledby="projects__one">

                                <div class="row">
                                    <?php
                                      foreach($rapport_activites as $formation){        
                                       
                                        
                                        
                                            $photo = base_url('/public/new/images/dashboard/pdf.png') ;
                                        
                                    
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
                                                            <i class="icofont-book-alt"></i> <?=$formation['nom_du_club'] . '/'. $formation['type']?>


                                                        </li>
                                               
                                                    </ul>
                                                </div>
                                                <div class="gridarea__heading">
                                                    <h3><a href="#"><?=$formation['nom']?></a></h3>
                                                </div>
                                               
                                                <div class="gridarea__bottom">

                                                    <a href="#">
                                                        <div class="gridarea__small__img">
                                                            
                                                            <div class="gridarea__small__content">
                                                                <h6><?=$formation['nom']?></h6>
                                                            </div>
                                                        </div>
                                                    </a>

                                               
                                                </div>
                                                <a class="default__button" style="margin-top:15px;width:100%" href="<?= base_url('assets/assets/images/'. $formation['pdf']);?>">Rapport PDF</a>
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
                                      foreach($rapport_activites as $formation){        
                                        
                                      
                                            $photo = base_url('/public/new/images/dashboard/pdf.png') ;
                                        
                                    
                                    ?>       
                                <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
                                    <div class="gridarea__img">
                                        <a href="#"><img loading="lazy"  src="<?=$photo?>" alt="grid" style="width:50%"></a>
                                        <div class="gridarea__small__icon">
                                            <a href="#"><i class="icofont-heart-alt"></i></a>
                                        </div>

                                    </div>
                                    <div class="gridarea__content">
                                        <div class="gridarea__list">
                                            <ul>
                                                <li>
                                                <i class="icofont-book-alt"></i> <?=$formation['nom_du_club'] . '/'. $formation['type']?>
                                                </li>
                                                <li>
                                                    <i class="icofont-clock-time"></i> <?= date('Y-m-d', strtotime($formation['date_creation'])); ?>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="gridarea__heading">
                                            <h3><a href="#"><?=$formation['nom']?>
                                                        </a></h3>
                                        </div>
                                        
                                        <div class="gridarea__bottom">
                                            <div class="gridarea__bottom__left">
                                                <a href="#">
                                                    <div class="gridarea__small__img">
                                                        
                                                       
                                                    </div>
                                                </a>

                                              
                                            </div>


                                           
                                        </div>
                                        <a class="default__button" style="margin-top:15px;width:100%" href="<?= base_url('assets/assets/images/'. $formation['pdf']);?>">Rapport PDF</a>
                                    </div>
                                </div>
                                <?php
                                      }
                                ?>
                            </div>
 </div> 