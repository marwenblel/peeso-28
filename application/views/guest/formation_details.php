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
                        <h2 class="heading">Détails de la Formation</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?= base_url() ?>">Accueil</a></li>
                            <li>Détails de la Formation</li>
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
    <div class="blogarea__2 sp_top_100 sp_bottom_100">
        <div class="container">
            <div class="row">

                <div class="col-xl-8 col-lg-8">

                    <div class="blogarae__img__2 course__details__img__2" data-aos="fade-up">
                        <img loading="lazy" src="<?= base_url('/assets/assets/images/') . $info['thumbnail'] ?>" alt="blog">


                    </div>

                    <div class="blog__details__content__wraper">
                        <div class="course__button__wraper" data-aos="fade-up">
                            <div class="course__button">
                                <!-- <a href="#">Featured</a>
                                <a class="course__2" href="#">Ux Design</a> -->
                            </div>
                            <div class="course__date">
                                <p>Date début:<span> <?= $info['date_debut'] ?></span></p>
                            </div>
                        </div>
                        <div class="course__details__heading" data-aos="fade-up">
                            <h3><?= $info['nom'] ?></h3>
                        </div>
                        <div class="course__details__price" data-aos="fade-up">
                            <ul>
                                <li>
                                    <div class="course__price">
                                        <i class="icofont-money-bag"></i> <?= $info['paid'] ?? 'N/A' ?>
                                    </div>
                                </li>
                                <li>
                                    <div class="course__details__date">
                                        <i class="icofont-book-alt"></i> <?= $info['nb_seance'] ?> Séance(s)
                                    </div>

                                </li>
                            </ul>
                        </div>
                        <div class="course__details__paragraph" data-aos="fade-up">
                            <p><?= $info['description'] ?> </p>
                        </div>


                        <div class="course__details__tab__wrapper" data-aos="fade-up">
                            <div class="row">
                                <div class="col-xl-12">
                                    <ul class="nav  course__tap__wrap" id="myTab" role="tablist">

                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#projects__one" type="button"><i class="icofont-book-alt"></i>Curriculum</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__two" type="button"><i class="icofont-paper"></i>Description</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__three" type="button"><i class="icofont-teacher"></i>Formateur</button>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content tab__content__wrapper" id="myTabContent">
                                <div class="tab-pane fade  active show" id="projects__one" role="tabpanel" aria-labelledby="projects__one">

                                    <div class="accordion content__cirriculum__wrap" id="accordionExample">
                                        <?Php $seances = $this->db->order_by('id', 'ASC')->get_where('seances', ['formation_id' => $info['id']])->result_array(); ?>

                                        <?php foreach ($seances as $s) : ?>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading<?= $s['id'] ?>">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $s['id'] ?>" aria-expanded="false" aria-controls="collapse<?= $s['id'] ?>">
                                                        <?= $s['nom'] ?>
                                                    </button>
                                                </h2>
                                                <div id="collapse<?= $s['id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $s['id'] ?>" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">


                                                        <div class="scc__wrap">
                                                            <div class="scc__info">
                                                                <i class="icofont-video-alt"></i>
                                                                <h5> <span>Date et heure de début :</span> </h5>
                                                            </div>
                                                            <div class="scc__meta">
                                                                <span class="time"> <i class="icofont-clock-time"></i> <?= $s['date_debut'] ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="scc__wrap">
                                                            <div class="scc__info">
                                                                <i class="icofont-video-alt"></i>
                                                                <h5> <span>Date et heure de fin :</span></h5>
                                                            </div>
                                                            <div class="scc__meta">
                                                                <span class="time"> <i class="icofont-clock-time"></i> <?= $s['date_fin'] ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>

                                    </div>

                                </div>

                                <div class="tab-pane fade" id="projects__two" role="tabpanel" aria-labelledby="projects__two">
                                    <div class="experence__heading">
                                        <h5> Description</h5>
                                    </div>
                                    <div class="experence__description">
                                        <p class="description__1">
                                            <?= $info['description'] ?>
                                        </p>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="projects__three" role="tabpanel" aria-labelledby="projects__three">
                                    <div class="blogsidebar__content__wraper__2 tab__instructor">
                                        <div class="blogsidebar__content__inner__2">
                                            <div class="blogsidebar__img__2">
                                                <img style="border-radius: 50%;" loading="lazy" src="<?= base_url('assets/assets/images/') . $info['photo'] ?>" width="96" height="96" alt="formateur_image">
                                            </div>

                                            <div class="tab__instructor__inner">
                                                <div class="blogsidebar__name__2">
                                                    <h5>
                                                        <a href="javascript:void(0)" onclick="viewSubject(<?= $info['referent_id'] ?>)"><?= $info['teacher_name'] ?></a>

                                                    </h5>
                                                    <p><?= $info['diplome'] ?></p>
                                                </div>
                                                <div class="blog__sidebar__text__2">
                                                    <p>Cette formation est assurée par <?= $info['teacher_name'] ?> qualifié(e), disposant d’une solide expérience dans son domaine.</p>
                                                </div>
                                                <div class="blogsidbar__icon__2">
                                                    <ul>
                                                        <li>
                                                            <a href="<?= $info['linkedin'] ?>" target="_blank"><i class="icofont-linkedin"></i></a>
                                                        </li>

                                                        <li>
                                                            <a href="mailto:<?= $info['email'] ?>"><i class="icofont-email"></i></a>
                                                        </li>
                                                    </ul>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="blog__details__tag" data-aos="fade-up">
                            <ul class="share__list">
                                <li class="heading__tag">
                                    Partagez
                                </li>
                                <li>
                                    <a href="https://twitter.com/intent/tweet?url=<?= base_url('formation_details?id_formation=') . $info['id'] ?>&text=Découvrez cette formation"
                                        target="_blank"><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="15"
                                            height="16.8"
                                            fill="#191b1e"
                                            class="bi bi-twitter-x"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"></path>
                                        </svg></a>
                                </li>
                                <li>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= base_url('formation_details?id_formation=') . $info['id'] ?>"
                                        target="_blank"><i class="icofont-facebook"></i></a>
                                </li>

                            </ul>
                        </div>



                        <div class="online__course__wrap">
                            <div class="instructor__heading__2" data-aos="fade-up">
                                <h3 style="color: #191b1e; margin-bottom: 30px;">Autres formatoins de <?= $info['teacher_name'] ?></h3>
                            </div>

                            <div class="row instructor__slider__active row__custom__class" data-aos="fade-up">
                                <?php
                                $formations_teacher = $this->db->order_by('RAND()')->limit(2)
                                    ->get_where('formations', ['referent_id' => $info['referent_id']])->result_array();
                                ?>
                                <?php foreach ($formations_teacher as $ft) : ?>
                                    <div class="col-xl-6 column__custom__class">
                                        <div class="gridarea__wraper">
                                            <div class="gridarea__img">
                                                <a href="<?= base_url('formation_details?id_formation=') . $ft['id'] ?>"><img loading="lazy" src="<?= base_url('assets/assets/images/') . $ft['thumbnail'] ?>" width="340" height="213" alt="Bannière de la formation indisponible"></a>
                                            </div>
                                            <div class="gridarea__content">
                                                <div class="gridarea__list">
                                                    <ul>
                                                        <li>
                                                            <i class="icofont-book-alt"></i> <?= $ft['nb_seance'] ?> Séance(s)
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="gridarea__heading">
                                                    <h3><a href="<?= base_url('formation_details?id_formation=') . $ft['id'] ?>"><?= $ft['nom'] ?></a></h3>
                                                </div>
                                                <div class="gridarea__price">
                                                    <?= $ft['paid'] ?>
                                                </div>
                                                <div class="gridarea__bottom">
                                                    <?php
                                                    $teacher = $this->db->select('e.id, CONCAT(e.nom," ", e.prenom) as t_name, u.photo')
                                                        ->from('enseignant e')->join('users u', 'e.id = u.enseignant_id')
                                                        ->where('e.id', $ft['referent_id'])->get()->row_array();
                                                    ?>
                                                    <a href="javascript:void(0)" onclick="viewSubject(<?= $teacher['id'] ?>)">
                                                        <div class="gridarea__small__img">
                                                            <img loading="lazy" src="<?= base_url('assets/assets/images/') . $teacher['photo'] ?>" width="30" height="30" style="border-radius:50%;" alt="Photo enseignant indisponible">
                                                            <div class="gridarea__small__content">
                                                                <h6><?= $teacher['t_name'] ?? 'N/A' ?></h6>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>


                    </div>
                </div>


                <div class="col-xl-4 col-lg-4">

                    <div class="course__details__sidebar">
                        <div class="event__sidebar__wraper" data-aos="fade-up">

                            <div class="course__summery__lists">
                                <ul>
                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Formateur:</span><span class="sb_content"><a href="instructor-details.html"><?= $info['teacher_name'] ?></a></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Présentielle / en ligne ?</span><span class="sb_content"><?= $info['type_formation'] ?></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Date début</span><span class="sb_content"><?= $info['date_debut'] ?></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Date fin</span><span class="sb_content"><?= $info['date_fin'] ?></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Nombre de séances</span><span class="sb_content"><?= $info['nb_seance'] ?></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Langue</span><span class="sb_content"><?= $info['langue'] ?? 'N/A' ?></span>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="course__summery__item">
                                            <span class="sb_label">Certificat</span><span class="sb_content"><?= $info['certif'] ?? 'N/A' ?></span>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <div class="course__summery__button">
                                <p>Renseignez-vous davantage sur le cours.</p>
                                <a class="default__button default__button--3" href="tel:+21673368000"><i class="icofont-phone"></i>(+216) 73 368 000</a>
                            </div>


                        </div>


                        <div class="blogsidebar__content__wraper__2" data-aos="fade-up">

                            <h4 class="sidebar__title">Suivez-nous</h4>
                            <div class="follow__icon">
                                <ul>
                                    <li>
                                        <a href="https://www.facebook.com/ccus.sousse/"><i class="icofont-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="https://x.com/Univsousse"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="16.8" fill="#191b1e" class="bi bi-twitter-x" viewBox="0 0 16 16">
                                                <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"></path>
                                            </svg>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.linkedin.com/company/peeso/?trk=similar-pages&amp;originalSubdomain=tn"><i class="icofont-linkedin"></i></a>
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <div class="blogsidebar__content__wraper__2" data-aos="fade-up">

                            <h4 class="sidebar__title">Dernières Formations</h4>
                            <ul class="course__details__populer__list">
                                <?php $formations = $this->db->order_by('id', 'DESC')->limit(3)->get('formations')->result_array(); ?>
                                <?php foreach ($formations as $f) : ?>
                                    <li>
                                        <div class="course__details__populer__img">
                                            <img loading="lazy" src="<?= base_url('assets/assets/images/') . $f['thumbnail'] ?>" width="91" height="74" alt="formation">
                                        </div>
                                        <div class="course__details__populer__content">
                                            <span><?= $f['paid'] ?></span>
                                            <h6>
                                                <a href="<?= base_url('formation_details?id_formation=') . $f['id'] ?>"><?= $f['nom'] ?></a>

                                            </h6>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                        </div>


                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- aboutarea__5__section__end -->

<!-- about__tap__section__start -->
<div class="abouttabarea sp_bottom_70">
    <div class="container">
        <div class="row">

        </div>
    </div>
</div>
<!-- .about__tap__section__end -->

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