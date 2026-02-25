<?php

$userRole = $this->session->userdata()['logged']['type'];

$referent = $info['referent'];

$members = $info['members'];

$members[] = $referent;

$randezVous = $info['randezVous'];

function upperCaseName($etudiant)

{

    return ucfirst($etudiant['nom']) . " " . ucfirst($etudiant['prenom']);

}

function getEtudiantNames($etudiants)

{

    if (count($etudiants) > 3) {

        $autres = count($etudiants) - 2;

        return implode(",", array_map('upperCaseName', array_splice($etudiants, 2))) . ' et ' . $autres . ' Autres';

    } else {

        return implode(",", array_map('upperCaseName', $etudiants));

    }

}

function getImageFullUrl($etudiant)

{

    return base_url('assets/assets/images/' . trim($etudiant['profile_picture']));

}

function getEtudiantPhotos($etudiant)

{

    if (count($etudiant) > 3) {

        return array_map('getImageFullUrl', array_splice($etudiant, 3));

    } else {

        return array_map('getImageFullUrl', $etudiant);

    }

}

function getWidthProfilePicture($etudiants)

{

    if (count(getEtudiantPhotos($etudiants)) > 2) {

        return '15%';

    } else {

        return '10%';

    }

}

$etudiantsNames = getEtudiantNames($members);





?>





<div class="modal-content bd-0 tx-14 loginarea__" style="border:none !important;">



    <div class="modal-header login__heading">

        <div class="row">



            <div class="col-xl-12 col-lg-12 col-md-12 col-12">

                <div class="dashboard__meessage__content__wrap">

                    <div class="dashboard__meessage__profile" style="padding-left: 100px !important;">

                        <div class="dashboard__meessage__profile__img">

                            <?php

                            $photos = getEtudiantPhotos($members);

                            $widthOffset = 5;

                            ?>

                            <?php

                            for ($i = 0; $i < count($photos); $i++) {

                                $photo = $photos[$i];

                            ?>

                                <img loading="lazy" style="left: <?= ((count($photos) - ($i + 1)) * $widthOffset) ?>%;" src="<?= $photo ?>" alt="">

                            <?php

                            }

                            ?>

                        </div>

                        <div class="dashboard__meessage__profile__meta">

                            <h5>Membres Du Rendez-vous</h5>

                            <p><?= $etudiantsNames ?></p>

                        </div>

                        <div class="course__summery__lists">

                            <ul>

                                <li>





                                    <div class="course__summery__item">

                                        <span class="sb_label">Titre:</span><span class="sb_content"><?= $randezVous['titre'] ?></span>

                                    </div>

                                </li>

                                <li>





                                    <div class="course__summery__item">

                                        <span class="sb_label">Organisateur:</span><span class="sb_content"><?= $referent['nom'] ?> <?= $referent['prenom'] ?></a></span>

                                    </div>

                                </li>



                                <li>

                                    <div class="course__summery__item">

                                        <span class="sb_label">Date Début :</span><span class="sb_content"><?= $randezVous['formatted_date_debut'] ?> à <?= $randezVous['hour_min_deb'] ?> </span>

                                    </div>

                                </li>

                                <li>

                                    <div class="course__summery__item">

                                        <span class="sb_label">Date Fin :</span><span class="sb_content"><?= $randezVous['formatted_date_fin'] ?> à <?= $randezVous['hour_min_fin'] ?></span>

                                    </div>

                                </li>











                            </ul>

                        </div>

                        <?php

                        if ($userRole != 'Administrateur') {







                        ?>

                            <div style="margin-top: 20px;

                                    display: flex;

                                    align-items: center;

                                    justify-content: space-between;

                                "><a class="detail_link" id="calender_link" href="<?= $randezVous['calender_link'] ?>">

                                    <img src="https://ssl.gstatic.com/calendar/images/dynamiclogo_2020q4/calendar_31_2x.png">

                                    Calendrier

                                </a>

                                <a class="detail_link" id="meet_link" href="<?= $randezVous['meet_link'] ?>">

                                    <img src="https://www.gstatic.com/meet/icons/logo_meet_2020q4_512dp_4ac4a724a69a35b5b08c6a711c9717c2.png">

                                    Participer</a>

                            </div>

                        <?php

                        }



                        ?>



                    </div>

                </div>



            </div>

        </div>

    </div>

    <div class="modal-footer">

        <!-- <button type="button" class="close rts-btn btn-secondary" style="color:#fff;" data-dismiss="modal" aria-label="Close">Fermer</button> -->

        <button type="button" style="color: white;" class="btn  btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium mg-b-20" data-bs-dismiss="modal" aria-label="Close">Fermer</button>

    </div>

</div>