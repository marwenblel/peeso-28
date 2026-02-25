<?php
$actualite = $this->model_news->news_section();

?>

<style>
    h3 {
        line-height: 64px;
        color: white;
        margin-bottom: 0;
    }

    h3 span {
        color: #fd951b;
    }

    .shape__icon__2 .shape__icon__img__5 {
        bottom: 45%;
        right: 5%;
    }

    .footerarea__wrapper {
        padding-bottom: 0px;
    }

    .footerarea__copyright__wrapper {
        padding-top: 0px;
    }
</style>
<!-- breadcrumbarea__section__start -->
<div class="breadcrumbarea" data-aos="fade-up">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Mot de pass oublié</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?= base_url() ?>">Home</a></li>
                            <li>Mot de passe oublié</li>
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
<div class="loginarea sp_top_100 sp_bottom_100">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-md-8 offset-md-2">
                <div class="loginarea__wraper">

                    <form id="motPass" action="<?= base_url() ?>users/passOublie" method="post">
                        <div class="login__form">
                            <label class="form__label" for="username">Identifiant</label>
                            <input class="common__login__input" id="username" type="text" name="username" placeholder="Identifiant" required>
                            <div id="username-error" class="error-message"></div>
                        </div>
                        <div class="login__form">
                            <label class="form__label" for="email">Entrez Votre E-mail</label>
                            <input class="common__login__input" id="email" type="email" name="email" placeholder="example@email.com" required>
                            <div id="email-error" class="error-message"></div>
                        </div>

                        <button
                            style=" padding: 10px 25px;
                                    background-color: var(--primaryColor);
                                    color: var(--whiteColor);
                                    display: inline-block;
                                    text-align: center;
                                    border-radius: var(--borderRadius);
                                    font-size: 15px;
                                    border: 1px solid var(--primaryColor);
                                    margin-top: 50px;
                                    width: -webkit-fill-available;"
                            type="submit">
                            Envoyer
                        </button>

                    </form>

                    <div style="text-align: end; margin: 10px 10px; font-size:18px; font-weight: 600;">
                        <a href="<?= base_url('logged') ?>">S'Identifier</a>
                    </div>
                </div>
            </div>


        </div>

        <div class=" login__shape__img educationarea__shape_image">
            <img loading="lazy" class="hero__shape hero__shape__1" src="<?= base_url() ?>public/new/img/education/hero_shape2.png" alt="Shape">
            <img loading="lazy" class="hero__shape hero__shape__2" src="<?= base_url() ?>public/new/img/education/hero_shape3.png" alt="Shape">
            <img loading="lazy" class="hero__shape hero__shape__3" src="<?= base_url() ?>public/new/img/education/hero_shape4.png" alt="Shape">
            <img loading="lazy" class="hero__shape hero__shape__4" src="<?= base_url() ?>public/new/img/education/hero_shape5.png" alt="Shape">
        </div>


    </div>
</div>

<div class="footerarea">
    <div class="container">
        <div class="footerarea__newsletter__wraper">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-up">
                    <div>
                        <h3>Vous Avez Encore Besoin De Notre <span>Soutien</span> ?</h3>
                        <p>N'attendez plus et faites un devis intelligent et logique ici. C'est assez simple.</p>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-up">
                    <div class="footerarea__newsletter">
                        <div class="footerarea__newsletter__input">
                            <form action="newsletter/add_subscriber" id="add_subscriber_form" method="post">
                                <input type="email" name="email" id="email_subscriber" placeholder="Entrez Votre Email" required>
                                <div class="footerarea__newsletter__button">
                                    <button type="submit" class="subscribe__btn">S'abonner</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footerarea__wrapper footerarea__wrapper__2">
            <div class="row">
                <div class="col-xl-5 col-lg-5 col-sm-12 col-md-12" data-aos="fade-up">
                    <div class="footerarea__inner footerarea__about__us">
                        <div class="footerarea__heading">
                            <h3>À propos de nous</h3>
                        </div>
                        <div class="footerarea__content">
                            <p>La Plateforme 4C de l’Université de
                                Sousse est une structure
                                d’accompagnement universitaire des
                                étudiants en vue de renforcer leur
                                employabilité.</p>
                        </div>
                        <div class="foter__bottom__text">
                            <div class="footer__bottom__icon">
                                <i class="icofont-clock-time"></i>
                            </div>
                            <div class="footer__bottom__content">
                                <h6>Horaires d'ouverture</h6>
                                <span>De lundi à vendredi : <br>de 9h à 17h</span>
                            </div>
                        </div>

                    </div>
                    <!-- <div class="headerarea__left__logo" style="display: flex; gap: 10px; align-items: center;margin-top:30px">
                            <a href="<?php echo base_url() ?>" style="display: flex;height: 45px;">
                                <img loading="lazy" src="<?php echo base_url() ?>public/new/img/logo/peeso-28.png" alt="logo">
                            </a>
                        </div> -->
                </div>
                <div class="col-xl-3 col-lg-3 col-sm-12 col-md-12" data-aos="fade-up"></div>

                <div class="col-xl-4 col-lg-4 col-sm-12" data-aos="fade-up">
                    <div class="footerarea__right__wraper footerarea__inner">
                        <div class="footerarea__heading">
                            <h3>Actualités récentes</h3>
                        </div>
                        <div class="footerarea__right__list">
                            <ul>
                                <?php foreach ($actualite as $a) { ?>
                                    <li>
                                        <a href="<?= base_url('actualite') ?>">
                                            <div class="footerarea__right__img">
                                                <img loading="lazy" src="<?= base_url('assets/assets/images/' . $a['image'])  ?>" width="61" height="54" alt="footerphoto">
                                            </div>
                                            <div class="footerarea__right__content">
                                                <span> <?= $a['created_at'] ?> </span>
                                                <h6> <?= $a['titre'] ?> </h6>
                                            </div>
                                        </a>
                                    </li>
                                <? } ?>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footerarea__copyright__wrapper footerarea__copyright__wrapper__2">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="copyright__logo">
                        <!-- <p>Copyright © <span>2024</span> by <a href="https://www.ama-business.com/">AMA BUSINESS</a>. All Rights Reserved.</p> -->
                        <!-- <a href="<?php echo base_url() ?>"><img loading="lazy"  src="<?php echo base_url() ?>public/new/img/logo/peeso.png" alt="logophoto" width="300"></a> -->
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div class="footerarea__copyright__content footerarea__copyright__content__2">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3">
                    <div class="footerarea__icon footerarea__icon__2">
                        <ul>
                            <li><a href="https://www.facebook.com/ccus.sousse/" target="_blank"><i class="icofont-facebook"></i></a></li>
                            <li>
                                <a href="https://x.com/Univsousse" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16.8" fill="white" class="bi bi-twitter-x" viewBox="0 0 16 16">
                                        <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"></path>
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.linkedin.com/company/peeso/?trk=similar-pages&amp;originalSubdomain=tn" target="_blank"><i class="icofont-linkedin"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- footer__section__end -->


</main>


<script>
    document.getElementById("motPass").addEventListener("submit", function(e) {
        e.preventDefault();
        const username = document.getElementById("username").value;
        const email = document.getElementById("email").value;
        const formdata = new FormData();
        formdata.append("username", username);
        formdata.append("email", email);

        // Clear previous error messages
        document.getElementById("username-error").innerText = "";
        document.getElementById("email-error").innerText = "";

        fetch('<?= base_url() ?>users/passOublie', {
                method: 'POST',
                body: formdata
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        text: 'Votre compte a été récupéré avec succès'
                    });
                } else if (data.messages.includes('Erreur lors de l\'envoi de l\'e-mail.') || data.messages.includes('Erreur lors de la récupération du compte.')) {
                    Swal.fire({
                        icon: 'error',
                        text: data.messages
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        text: 'Veuillez corriger les erreurs et réessayer.'
                    });

                    // Display validation error messages
                    if (data.messages.includes("Le champ Identifiant est obligatoire.")) {
                        document.getElementById("username-error").innerText = "Le champ Identifiant est obligatoire.";
                    }
                    if (data.messages.includes("Le champ Entrez Votre E-mail est obligatoire.")) {
                        document.getElementById("email-error").innerText = "Le champ Entrez Votre E-mail est obligatoire.";
                    }
                    if (data.messages.includes("L'e-mail doit contenir une adresse e-mail valide.")) {
                        document.getElementById("email-error").innerText = "L'e-mail doit contenir une adresse e-mail valide.";
                    }
                    if (data.messages.includes("Le champ Identifiant contient des caractères non valides.")) {
                        document.getElementById("username-error").innerText = "Le champ Identifiant contient des caractères non valides.";
                    }
                    if (data.messages.includes("E-mail ou identifiant incorrect.")) {
                        Swal.fire({
                            icon: 'error',
                            text: 'E-mail ou identifiant incorrect.'
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    text: 'Une erreur est survenue'
                });
            });
    });
</script>


<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- JS here -->
<script src="<?= base_url() ?>public/new/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="<?= base_url() ?>public/new/js/vendor/jquery-3.6.0.min.js"></script>
<script src="<?= base_url() ?>public/new/js/popper.min.js"></script>
<script src="<?= base_url() ?>public/new/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>public/new/js/isotope.pkgd.min.js"></script>
<script src="<?= base_url() ?>public/new/js/slick.min.js"></script>
<script src="<?= base_url() ?>public/new/js/jquery.meanmenu.min.js"></script>
<script src="<?= base_url() ?>public/new/js/ajax-form.js"></script>
<script src="<?= base_url() ?>public/new/js/wow.min.js"></script>
<script src="<?= base_url() ?>public/new/js/jquery.scrollUp.min.js"></script>
<script src="<?= base_url() ?>public/new/js/imagesloaded.pkgd.min.js"></script>
<script src="<?= base_url() ?>public/new/js/jquery.magnific-popup.min.js"></script>
<script src="<?= base_url() ?>public/new/js/waypoints.min.js"></script>
<script src="<?= base_url() ?>public/new/js/jquery.counterup.min.js"></script>
<script src="<?= base_url() ?>public/new/js/plugins.js"></script>
<script src="<?= base_url() ?>public/new/js/swiper-bundle.min.js"></script>
<script src="<?= base_url() ?>public/new/js/main.js"></script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>

</html>