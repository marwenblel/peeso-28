     
        <style>
            .type_reclamation{
                
                padding: 16px;
                border: 1px solid var(--borderColor2);
                margin-bottom: 30px;
                justify-content: space-between;
                align-items: center;
                display: flex;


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

        <div class="breadcrumbarea"  style="padding-top: 50px;padding-bottom: 50px;">

            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="breadcrumb__content__wraper" data-aos="fade-up">
                            <div class="breadcrumb__title">
                                <h2 class="heading">Réclamation En Ligne</h2>
                            </div>
                            <div class="breadcrumb__inner">
                                <ul>
                                    <li><a href="<?= base_url() ?>">Home</a></li>
                                    <li>Réclamation En Ligne</li>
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

        <!-- .contact__section__start -->
      
        <!-- .contact__section__end -->


        <!-- contact__form__start -->
        <div class="contact__from__wraper sp_bottom_100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="contact__form__inner">
                            <div class="contact__form__heading" data-aos="fade-up">
                                <h3>Réclamation En Ligne</h3>
                                <p>Votre Réclamation Sera Traitée Par Notre Équipe  </p>
                            </div>


                            <form id="contactForm" action="<?=base_url('reclamation/createReclamation')?>"  class="contact-form">
                                <div class="row">

                                    <div class="col-xl-6" data-aos="fade-up">
                                        <div class="contact__input__wraper">
                                            <input type="text" name="name" id="name" placeholder="Entrez votre nom et prénom*">
                                            <div class="contact__icon">
                                                <i class="icofont-businessman"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6" data-aos="fade-up">
                                        <div class="contact__input__wraper">
                                            <input type="email" name="email" id="email" placeholder="Entrez votre adresse e-mail*">
                                            <div class="contact__icon">
                                                <i class="icofont-envelope"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12" data-aos="fade-up">
                                        <div class="contact__input__wraper">
                                            <input type="text" name="phone" id="phone" placeholder="Entrez votre Numéro De Téléphone*">
                                            <div class="contact__icon">
                                              <i class="icofont-phone"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="login__form type_reclamation">
                                            <label class="form__label">Type De La Demande</label>
                                                                        
                                            <div style="display:flex;align-items: center;gap: 10px;">
                                                    <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;"> 
                                                    <input class="input_member" type="radio" name="type_reclamation" value="Suggestion D'Amélioaration" id="suggestion">
                                                    <label style="margin-bottom: 0px;" for="suggestion">Suggestion D'Amélioaration</label>
                                                </div>
                                                <div style="/* height: 4px; */ justify-content: center;display: flex;align-items: center;gap: 5px;">
                                                    <input type="radio" class="input_member" name="type_reclamation" value="Réclamation" id="reclamation" checked>
                                                    <label style="margin-bottom: 0px;" for="reclamation">Réclamation</label><br>

                                                </div>
                                            </div>
                                                    
                                                    
                                
                                        </div>
                                    </div>    

                                    
                                    <div class="col-xl-12" data-aos="fade-up">
                                        <div class="contact__input__wraper">
                                            <textarea name="message" id="message" cols="30" rows="10" placeholder="Entrez votre message ici*"></textarea>
                                            <div class="contact__icon">
                                                <i class="icofont-pen-alt-2"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12" data-aos="fade-up">
                                        <div class="contact__button">

                                            <button type="submit" value="submit" class="default__button" name="submit">Envoyez un message</button>

                                            <p class="form-messege"></p>

                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
      
        <!-- contact__form__end-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      window.addEventListener('load',loadEvent=>{
        $('#contactForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission
               const action  = $('#contactForm').attr('action')
                var formData = new FormData(this)
                fetch(action,{
                    method:'POST',
                    body:formData
                }).then(data=>{
                    return data.json()

                }).then(data=>{
                        if(data.success){
                        Swal.fire({
                                icon:'success' ,
                                title: 'Succés',
                                text: data.message
                        });  
                         // document.location = '<?=base_url('')?>'
                        }
                        else{
                            Swal.fire({
                                    icon:'error' ,
                                    title: 'Erreur',
                                    text: data.message
                            });  
                        }
                        overlayOff()
                        
                    }).catch(e=>{
                        alert(e.message)
                        overlayOff()
                    })
                
            });
      
      })      
 
        
    </script>