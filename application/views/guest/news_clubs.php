<div class="tab-content tab__content__wrapper" id="myTabContent">


    <div class="tab-pane fade" id="projects__one" role="tabpanel" aria-labelledby="projects__one">

        <div class="row">
            <?php
            foreach ($news_clubs as $new_club) {
                print_r($new_club);
                if ($new_club['image']) {
                    $photo = base_url('assets/assets/images/' . $new_club['image']);
                } else {
                    $photo = base_url('public/new/img/grid/grid_1.png');
                }

            ?>
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                    <div class="gridarea__wraper gridarea__wraper__2">
                        <div class="gridarea__img">
                            <a href="#"><img loading="lazy" src="<?= $photo ?>" alt="grid"></a>

                            <div class="gridarea__small__icon">
                                <a href="#"><i class="icofont-heart-alt"></i></a>
                            </div>

                        </div>
                        <div class="gridarea__content">
                            <div class="gridarea__list">
                                <ul>
                                    <li>
                                        <i class="icofont-book-alt"></i> <?= $new_club['nom_du_club'] . '/' . $new_club['type'] ?>


                                    </li>

                                </ul>
                            </div>
                            <div class="gridarea__heading">
                                <h3><a href="#"><?= $new_club['titre'] ?></a></h3>
                            </div>

                            <div class="gridarea__bottom">

                                <a href="#">
                                    <div class="gridarea__small__img">

                                        <div class="gridarea__small__content">
                                            <h6><?= $new_club['titre'] ?></h6>
                                        </div>
                                    </div>
                                </a>


                            </div>
                            <button class="default__button" style="margin-top:15px;width:100%" onclick="ViewSubject(<?= $new_club['id_news_club'] ?>)">detail</button>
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
    foreach ($news_clubs as $new_club) {
        

        if ($new_club['image']) {
            $photo = base_url('assets/assets/images/' . $new_club['image']);
        } else {
            $photo = base_url('public/new/img/grid/grid_1.png');
        }


    ?>
        <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
            <div class="gridarea__img">
                <a href="#"><img loading="lazy" src="<?= $photo ?>" alt="grid" style="width:80%"></a>
                <div class="gridarea__small__icon">
                    <a href="#"><i class="icofont-heart-alt"></i></a>
                </div>

            </div>
            <div class="gridarea__content">
                <div class="gridarea__list">
                    <ul>
                        <li>
                            <i class="icofont-book-alt"></i> <?= $new_club['nom_du_club'] . '/' . $new_club['type'] ?>
                        </li>
                        <li>
                            <i class="icofont-clock-time"></i> <?= date('Y-m-d', strtotime($new_club['created_at'])); ?>
                        </li>
                    </ul>
                </div>
                <div class="gridarea__heading">
                    <h3><a href="#"><?= $new_club['titre'] ?>
                        </a></h3>
                </div>

                <div class="gridarea__bottom">
                    <div class="gridarea__bottom__left">
                        <a href="#">
                            <div class="gridarea__small__img">
                                <p><?= $new_club['content'] ?></p>

                            </div>
                        </a>


                    </div>



                </div>
                <button class="default__button" style="margin-top:15px;width:100%" onclick="ViewSubject(<?= $new_club['id_news_club'] ?>)">detail</>
            </div>
        </div>
    <?php
    }
    ?>
</div>
</div>