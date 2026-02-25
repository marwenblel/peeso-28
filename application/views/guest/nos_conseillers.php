<?php 
    $conseillers = $this->model_tuteur->getALLTuteur();
?>
<style>
            .card {
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                margin: 15px 0;
                overflow: hidden;
                transition: transform 0.2s;
            }

            .card:hover {
                transform: scale(1.05);
            }

            .card-img {
                width: 100%;
                height: 200px;
                object-fit: cover;
            }

            .card-body {
                padding: 20px;
                text-align: center;
            }

            .card-title {
                font-size: 1.5em;
                margin-bottom: 10px;
            }

            .card-text {
                color: #555;
                margin-bottom: 15px;
            }

            .btn {
                background-color: #007bff;
                color: #fff;
                border: none;
                padding: 10px 15px;
                text-decoration: none;
                border-radius: 5px;
                cursor: pointer;
            }

            .btn:hover {
                background-color: #0056b3;
            }
            .shape__icon__2 .shape__icon__img__5 {
                bottom: 45%;
                right: 5%;
            }
        </style>
        <!-- theme fixed shadow -->
        <div>
            <div class="theme__shadow__circle"></div>
            <div class="theme__shadow__circle shadow__right"></div>
        </div>
        <!-- theme fixed shadow -->
        <!-- breadcrumbarea__section__start -->

        <div class="breadcrumbarea">

            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="breadcrumb__content__wraper" data-aos="fade-up">
                            <div class="breadcrumb__title">
                                <h2 class="heading">Nos Conseillers</h2>
                            </div>
                            <div class="breadcrumb__inner">
                                <ul>
                                    <li><a href="<?= base_url() ?>">Home</a></li>
                                    <li>Nos Conseillers</li>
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


        <!-- start -->
        <div class="body_card">
    <div class="container">
       
        <div class="row">

            <!-- Card -->
            <?php foreach($conseillers as $conseiller): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="<?= $conseiller['photo'] ? base_url('assets/assets/images/'.$conseiller['photo']) : base_url('public/new/img/about/user.png') ?>" alt="conseiller Image" width="184.2" height="184.2" style="display:block; margin:auto;">
                        <div class="card-body">
                            <p class="card-text" style="font-weight:bold;"><?= $conseiller['prenom'].' '.$conseiller['nom'] ?></p>
                            <button onclick="viewSubject(<?= $conseiller['id'] ?>)" class="btn btn-primary">Voir plus</button>
                        </div>
                    </div>
                </div>
           <?php endforeach; ?>
        </div>
    </div>
</div>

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
        <!-- end -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                    
                    const { nom, prenom, email, linkedin, photo, domaines } = response; // Access the data correctly
                    if(photo){
                        conseiller_photo = document.querySelector('#act-image').setAttribute('src',"assets/assets/images/"+photo)
                    } else {
                        conseiller_photo = document.querySelector('#act-image').setAttribute('src',"public/new/img/about/user.png")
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