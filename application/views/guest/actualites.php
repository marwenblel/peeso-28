<style>
    .shape__icon__2 .shape__icon__img__5 {

        bottom: 45%;

        right: 5%;

    }
</style>

<div class="breadcrumbarea" style="padding-top: 50px;padding-bottom: 50px;">



    <div class="container">

        <div class="row">

            <div class="col-xl-12">

                <div class="breadcrumb__content__wraper" data-aos="fade-up">

                    <div class="breadcrumb__title">

                        <h2 class="heading">Actualité et évenements</h2>

                    </div>

                    <div class="breadcrumb__inner">

                        <ul>

                            <li><a href="<?= base_url() ?>">Accueil</a></li>

                            <li>Actualités</li>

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

<div class="coursearea sp_top_100 sp_bottom_100" style=" margin-top: -30px;">

    <div class="container">



        <div class="row">

            <div class="col-xl-12">

                <div class="course__text__wraper" data-aos="fade-up">



                    <div class="course__text">

                        <p>Affichage de 1-8 de Tous Les Résultats</p>

                    </div>

                    <div class="course__icon">

                        <ul class="nav property__team__tap" id="myTab1" role="tablist">

                            <li class="nav-item" role="presentation">

                                <a href="#" class="single__tab__link" data-bs-toggle="tab" data-bs-target="#projects__one"><i class="icofont-layout"></i>

                                </a>

                            </li>

                            <li class="nav-item" role="presentation">

                                <a href="#" class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#projects__two"><i class="icofont-listine-dots"></i>

                                </a>

                            </li>





                        </ul>

                    </div>

                </div>



            </div>



            <div class="col-xl-12" id="newsclub_content_1">





            </div>

        </div>

    </div>

</div>
<div class="modal login-pupup-modal fade" id="ViewSubjectModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog">
           <div class="modal-content" style="transform: none;">
               <div class="modal-header">

                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body" style="transform: none;">
                   <div class="blog-listing-content">
                       <div class="user-info" style="
                                    display: flex;
                                    align-items: center;
                                    margin-bottom: 15px;
                                    flex-wrap: wrap;
                                    ">
                           <div class="single">
                               <i class="far fa-clock"></i>
                               <span id="created_at"></span>

                           </div>
                           /
                           <div class="single">
                               <i class="far fa-clock"></i>
                               <span id="club"></span>

                           </div>
                       </div>
                       <div class="thumbnail" style="display:flex;justify-content: center;;height:100%;">
                           <img id="image" alt="image de l'actualité" style="height: 200px;  max-width: 100%;max-height: 100%;object-fit: cover;">
                       </div>
                       <h3 class="title animated fadeIn" id="title" style="text-align:center"></h3>

                       <p class="disc" id="extract" style="text-align:center">

                       </p>
                   </div>
               </div>
           </div>
       </div>
   </div>
<script>
    const showHideLoader = (show) => {

        if (show) {

            overlayOn();

        } else {

            overlayOff();

        }

    };



    const ajaxUrls = {

        'newsclub_content_1': 'Clubs/fetchDataNewsClubFront/1', // URL for the first section

    };



    const changePage = (page, sectionId) => {

        showHideLoader(true); // Show loader while fetching data



        fetch(`${ajaxUrls[sectionId].split('/1')[0]}/${page}`)

            .then((response) => {

                if (!response.ok) {

                    throw new Error('Network response was not ok');

                }

                return response.json(); // Parse JSON response

            })

            .then((response) => {

                showHideLoader(false); // Hide loader after data is fetched



                // Update the content with the fetched HTML

                document.getElementById(sectionId).innerHTML = response.html;



                const {
                    numberOfPages,
                    currentPage
                } = response;

                const paginationNodes = createPaginationNodes(parseInt(currentPage), parseInt(numberOfPages), sectionId);

                document.getElementById(sectionId).appendChild(paginationNodes); // Ensure you append to the right element

            })

            .catch((error) => {

                console.error('There was a problem with the fetch operation:', error);

                showHideLoader(false); // Hide loader in case of an error

            });

    };



    const choosePages = (currentPage, numberOfPages) => {

        let pages = [{
            pageNumber: 1,
            pageText: '1'
        }];

        if (currentPage === 2) {

            pages.push({
                pageNumber: 2,
                pageText: '2'
            });

        } else if ((currentPage - 1) > 1) {

            pages.push({
                pageNumber: 2,
                pageText: '..'
            });

            pages.push({
                pageNumber: currentPage,
                pageText: `${currentPage}`
            });

        }

        if (numberOfPages - currentPage === 1) {

            pages.push({
                pageNumber: numberOfPages,
                pageText: `${numberOfPages}`
            });

        } else if (numberOfPages - currentPage > 1) {

            pages.push({
                pageNumber: currentPage + 1,
                pageText: '..'
            });

            pages.push({
                pageNumber: numberOfPages,
                pageText: `${numberOfPages}`
            });

        }

        return pages;

    };



    const createPaginationNodes = (currentPage, numberOfPages, sectionId) => {

        // Create main pagination wrapper

        const wrapperDiv = document.createElement('div');

        wrapperDiv.className = "main__pagination__wrapper";

        wrapperDiv.setAttribute('data-aos', 'fade-up');



        // Create the unordered list for pagination

        const ul = document.createElement('ul');

        ul.className = "main__page__pagination";



        // Create the "previous" button

        const prevLi = document.createElement('li');

        const prevA = document.createElement('a');

        prevA.href = "#";

        prevA.innerHTML = `<i class="icofont-double-left"></i>`;

        if (currentPage === 1) {

            prevA.className = "disable";

        } else {

            prevA.setAttribute('onclick', `changePage(${currentPage - 1}, '${sectionId}')`);

        }

        prevLi.appendChild(prevA);

        ul.appendChild(prevLi);



        // Generate page numbers

        const pages = choosePages(currentPage, numberOfPages);

        pages.forEach(p => {

            const li = document.createElement('li');

            const a = document.createElement('a');

            a.href = "#";

            a.innerText = p.pageText;

            if (p.pageNumber === currentPage) {

                a.className = "active";

            } else {

                a.setAttribute('onclick', `changePage(${p.pageNumber}, '${sectionId}')`);

            }

            li.appendChild(a);

            ul.appendChild(li);

        });



        // Create the "next" button

        const nextLi = document.createElement('li');

        const nextA = document.createElement('a');

        nextA.href = "#";

        nextA.innerHTML = `<i class="icofont-double-right"></i>`;

        if (currentPage === numberOfPages) {

            nextA.className = "disable";

        } else {

            nextA.setAttribute('onclick', `changePage(${currentPage + 1}, '${sectionId}')`);

        }

        nextLi.appendChild(nextA);

        ul.appendChild(nextLi);



        // Append the list to the wrapper

        wrapperDiv.appendChild(ul);



        return wrapperDiv;

    };

    function ViewSubject(module_id = null) {
            $("#ViewSubjectModal").modal('show');
 
            $.post("News_Club/get_news_club/" + module_id).done(function(response) {
                let data = JSON.parse(response)
                           
                    const {titre,content,created_at,image,nom_du_club} = data
                    const base_url = "<?php echo base_url('/assets/assets/images'); ?>";

                    $('#title').html(titre)
                    $('#created_at').html(created_at)
                    $('#extract').html(content)
                    $('#club').html(nom_du_club)
                    $('#image').attr('src', base_url + '/' + image)
                           
                    //manageModuleTable.ajax.reload(null, false);
            });
    }
       

    // Initialize both sections

    document.addEventListener('DOMContentLoaded', () => {

        showHideLoader(true);

        Object.keys(ajaxUrls).forEach((sectionId) => {

            setTimeout(() => changePage(1, sectionId), 1000);

        });

    });
</script>