<div class="tab-content tab__content__wrapper" id="myTabContent">


    <div class="tab-pane fade" id="projects__one" role="tabpanel" aria-labelledby="projects__one">

        <div class="row">
            <?php
            foreach ($formations as $formation) {
                $profile_picture = base_url('assets/assets/images/' . $formation['profile_picture']);
                if ($formation['thumbnail']) {
                    $photo = base_url('assets/assets/images/' . $formation['thumbnail']);
                } else {
                    $photo = base_url('public/new/img/grid/grid_1.png');
                }

                if ($formation['program_file']) {
                    $program = "<a href= '" . base_url('assets/assets/images/' . $formation['program_file']) . "'><i class='icofont-eye-open'></i> &nbsp;Voir programme de la formation </a>";
                } else {
                    $program = 'Pas de programme disponible.';
                }

                if ($formation['document_file']) {
                    $document = "<a href= '" . base_url('assets/assets/images/' . $formation['document_file']) . "'><i class='icofont-eye-open'></i> &nbsp;Voir document présentatif de la formation </a>";
                } else {
                    $document = 'Pas de document disponible.';
                }

            ?>
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12" data-aos="fade-up">

                    <div class="gridarea__wraper gridarea__wraper__2">

                        <div class="gridarea__img">
                            <a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><img loading="lazy" src="<?= $photo ?>" alt="grid"></a>

                            <div class="gridarea__small__icon">
                                <a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><i class="icofont-heart-alt"></i></a>
                            </div>

                        </div>
                        <div class="gridarea__content">
                            <a style="font-size:small; width: -webkit-fill-available; margin-bottom: 10px;" class="btn btn-danger" href="<?= base_url('tcgv') ?>">TCGV</a>
                            <div class="gridarea__list">
                                <ul>
                                    <li>
                                        <i class="icofont-book-alt"></i> <?= $formation['nb_seance'] ?> Séances


                                    </li>
                                    <li>
                                        <i class="icofont-clock-time"></i> <?= $formation['date_debut'] ?>

                                    </li>
                                    <li>
                                        <i class="icofont-money-bag"></i> <?= $formation['paid'] ?? '' ?>
                                    </li>

                                </ul>
                            </div>
                            <div class="gridarea__heading">
                                <h3><a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><?= $formation['nom'] ?></a> <span style="font-size: small;"><?= $formation['type_formation'] ?? '' ?></span></h3>
                            </div>

                            <div class="gridarea__bottom">

                                <a href="javascript:void(0)" onclick="viewSubject(<?= $formation['enseignant_id'] ?>)">
                                    <div class="gridarea__small__img">
                                        <img loading="lazy" src="<?= $profile_picture ?>" alt="grid">
                                        <div class="gridarea__small__content">
                                            <h6><?= $formation['referent'] ?></h6>
                                        </div>
                                    </div>
                                </a>


                            </div>
                            <p style="margin-top: 20px;">
                                <?= $program ?> <br>
                                <?= $document ?>
                            </p>
                            <a class="default__button" style="margin-top:15px;width:100%" href="<?= base_url('logged') ?>">S'inscrire</a>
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
    foreach ($formations as $formation) {
        $profile_picture = base_url('assets/assets/images/' . $formation['profile_picture']);
        if ($formation['thumbnail']) {
            $photo = base_url('assets/assets/images/' . $formation['thumbnail']);
        } else {
            $photo = base_url('public/new/img/grid/grid_1.png');
        }

        if ($formation['program_file']) {
            $program = "<a href= '" . base_url('assets/assets/images/' . $formation['program_file']) . "'><i class='icofont-eye-open'></i> &nbsp;Voir programme de la formation </a>";
        } else {
            $program = 'Pas de programme disponible.';
        }

        if ($formation['document_file']) {
            $document = "<a href= '" . base_url('assets/assets/images/' . $formation['document_file']) . "'><i class='icofont-eye-open'></i> &nbsp;Voir document présentatif de la formation </a>";
        } else {
            $document = 'Pas de document disponible.';
        }

    ?>
        <div class="gridarea__wraper gridarea__wraper__2 gridarea__course__list" data-aos="fade-up">
            <div class="gridarea__img">
                <a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><img loading="lazy" src="<?= $photo ?>" alt="grid"></a>
                <div class="gridarea__small__icon">
                    <a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><i class="icofont-heart-alt"></i></a>
                </div>

            </div>
            <div class="gridarea__content">
                <div class="gridarea__list">
                    <ul>
                        <li>
                            <i class="icofont-book-alt"></i> <?= $formation['nb_seance'] ?> Séances
                        </li>
                        <li>
                            <i class="icofont-clock-time"></i> <?= $formation['date_debut'] ?>
                        </li>
                        <li>
                            <i class="icofont-money-bag"></i> <?= $formation['paid'] ?? '' ?>
                        </li>
                        <li>
                            <a class="btn btn-danger" style="font-size: small; width: 60%;" href="<?= base_url('tcgv') ?>">TCGV</a>
                        </li>
                    </ul>
                </div>
                <div class="gridarea__heading">
                    <h3><a href="<?= base_url('formation_details?id_formation='). $formation['id'] ?>"><?= $formation['nom'] ?>
                        </a><span style="font-size: small;"><?= $formation['type_formation'] ?? '' ?></span></h3>
                </div>

                <div class="gridarea__bottom" style="display: block !important;">
                    <div class="gridarea__bottom__left">
                        <a href="javascript:void(0)" onclick="viewSubject(<?= $formation['enseignant_id'] ?>)">
                            <div class="gridarea__small__img">
                                <img loading="lazy" src="<?= $profile_picture ?>" alt="grid">
                                <div class="gridarea__small__content">
                                    <h6><?= $formation['referent'] ?></h6>
                                </div>
                            </div>

                        </a>


                    </div>


                    <div style="margin-top: 20px;">
                        <?= $program ?> <br>
                        <?= $document ?>
                    </div>
                </div>
                <a class="default__button" style="margin-top:15px;width:100%" href="<?= base_url('logged') ?>">S'inscrire</a>
            </div>
        </div>
    <?php
    }
    ?>
</div>
</div>