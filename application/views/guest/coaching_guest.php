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
                                <h2 class="heading">Sessions de Coaching</h2>
                            </div>
                            <div class="breadcrumb__inner">
                                <ul>
                                    <li><a href="<?=base_url()?>">Accueil</a></li>
                                    <li>Sessions de Coaching</li>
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
        <div class="coursearea sp_top_100 sp_bottom_100">
            <div class="container">

                <div class="row">
                    <div class="col-xl-12">
                        <div class="course__text__wraper" data-aos="fade-up">
                            <div class="course__text">
                                <p>Affichage de 1-8 de Tous Les Résultats</p>
                            </div>
                            <div class="course__icon">
                                <ul class="nav property__team__tap" id="myTab" role="tablist">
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

                    <div class="col-xl-12" id="coaching_content">

                             
                    </div>    
                </div>   
            </div>
        </div>    
        <script>
        


        const content = document.querySelector('#coaching_content')
         const showHideLoader = (show) => {
            if (show) {
                overlayOn()
            }
            else {
                overlayOff()

            }
        }
        showHideLoader(true)
        setTimeout(() => {
            changePage(1)

        }, 1000)
        function choosePages(currentPage,numberOfPages){
            let pages = [{
                pageNumber:1,
                pageText:'1'
            }]
            if(currentPage==2){
                pages.push({
                    pageNumber:2,
                    pageText:'2'
                })
            }
            else if((currentPage-1)>1){
                pages.push({
                    pageNumber:2,
                    pageText:'..'
                })
                pages.push({
                    pageNumber:currentPage,
                    pageText:`${currentPage}`
                })
            }
            if(numberOfPages-currentPage==1){
                pages.push({
                    pageNumber:numberOfPages,
                    pageText:`${numberOfPages}`
                })
                
            }
            else if(numberOfPages-currentPage>1){
                pages.push({
                    pageNumber:currentPage+1,
                    pageText:`..`
                })
                pages.push({
                    pageNumber:numberOfPages,
                    pageText:`${numberOfPages}`
                })
            }
            return pages


        }
        function createPaginationNodes(currentPage, numberOfPages) {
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
                prevA.setAttribute('onclick', `changePage(${currentPage - 1})`);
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
                    a.setAttribute('onclick', `changePage(${p.pageNumber})`);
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
                nextA.setAttribute('onclick', `changePage(${currentPage + 1})`);
            }
            nextLi.appendChild(nextA);
            ul.appendChild(nextLi);

            // Append the list to the wrapper
            wrapperDiv.appendChild(ul);

            return wrapperDiv;
        }
        const changePage = (page) => {
            showHideLoader(true); // Show loader while fetching data

            fetch(`coaching/fetchDataCoachingFront/${page}`)
                .then((response) => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json(); // Parse JSON response
                })
                .then((response) => {
                    showHideLoader(false); // Hide loader after data is fetched

                    // Update the content with the fetched HTML
                    document.getElementById('coaching_content').innerHTML = response.html;

                    const { numberOfPages, currentPage } = response;
                    const paginationNodes = createPaginationNodes(parseInt(currentPage), parseInt(numberOfPages));
                    document.getElementById('coaching_content').appendChild(paginationNodes); // Ensure you append to the right element
                })
                .catch((error) => {
                    console.error('There was a problem with the fetch operation:', error);
                    showHideLoader(false); // Hide loader in case of an error
                });
        };

    </script>
     