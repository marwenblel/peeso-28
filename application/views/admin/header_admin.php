<?php
$etabs = $this->model_etablissement->getAllActiveEtabs();
?>

<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Espace Admin | 4cUSo</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url() ?>public/images/Logo_4CUSo.png" height="60">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/animate.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/aos.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/magnific-popup.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/icofont.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/slick.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/new/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?= base_url() ?>custom/css/select2.min.css" rel="stylesheet" type="text/css" />


    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem("theme-color") === "dark" || (!("theme-color" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("is_dark");
        }
        if (localStorage.getItem("theme-color") === "light") {
            document.documentElement.classList.remove("is_dark");
        }

        function overlayOn() {
            document.querySelector('#overlay').style.display = "flex"
        }

        function overlayOff() {
            document.querySelector('#overlay').style.display = "none"
        }

        function closeModal(modalId) {
            $(`${modalId}`).modal('hide')

        }
    </script>
    <script>
        window.addEventListener('load', e => {
            document.querySelectorAll('.parent-menu-item').forEach(element => {
                console.log(element)
                element.addEventListener('click', e => {
                    e.preventDefault()
                    const targetId = element.dataset.target
                    $(targetId).collapse('toggle')


                })
            });


        })
    </script>
</head>



<style>
    /* Modern Header Styles - Unique Classes to Avoid Conflicts */
    .new-modern-header * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Modern Header with Glassmorphism */
    .new-modern-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid rgba(253, 149, 27, 0.2);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .new-header-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Top Bar */
    .new-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .new-logo-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .new-logo-section a {
        text-decoration: none;
    }

    .new-logo-section img {
        height: 50px;
        width: auto;
    }

    .new-user-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .new-btn {
        padding: 10px 24px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .new-btn-login {
        background: transparent;
        color: #333;
        border: 2px solid #fd951b;
    }

    .new-btn-login:hover {
        background: #fd951b;
        color: white;
        transform: translateY(-2px);
    }

    .new-btn-register {
        background: linear-gradient(135deg, #fd951b 0%, #ff7b00 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(253, 149, 27, 0.3);
    }

    .new-btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(253, 149, 27, 0.4);
        background: #fd951b2e;
        color: #044f9e;
    }

    .new-btn-dashboard {
        background: #333;
        color: white;
    }

    .new-btn-dashboard:hover {
        background: #fd951b;
        transform: translateY(-2px);
    }

    /* Navigation */
    .new-main-nav {
        padding: 12px 0;
        background: linear-gradient(to bottom, rgba(253, 149, 27, 0.02), transparent);
    }

    .new-nav-menu {
        display: flex;
        list-style: none;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    .new-nav-item {
        position: relative;
    }

    .new-nav-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 22px;
        color: #2c3e50;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        letter-spacing: 0.3px;
        background: #f8921a6e;
    }

    .new-nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(253, 149, 27, 0.15), transparent);
        transition: left 0.6s ease;
    }

    .new-nav-link:hover::before {
        left: 100%;
    }

    .new-nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #fd951b, #ff7b00);
        transform: translateX(-50%);
        transition: width 0.4s ease;
        border-radius: 3px 3px 0 0;
    }

    .new-nav-link:hover {
        color: #fd951b;
        background: rgba(253, 149, 27, 0.1);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(253, 149, 27, 0.15);
    }

    .new-nav-link:hover::after {
        width: 80%;
    }

    .new-nav-link i {
        font-size: 11px;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .new-nav-item:hover>.new-nav-link i {
        transform: rotate(180deg);
    }

    /* Dropdown Menus - CRITICAL FIX */
    .new-dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        background: white !important;
        min-width: 260px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(253, 149, 27, 0.1);
        opacity: 0 !important;
        visibility: hidden !important;
        transform: translateY(10px);
        transition: all 0.3s ease;
        list-style: none;
        padding: 12px;
        z-index: 9999 !important;
        margin-top: 5px;
        display: block !important;
        background: #f8921a6e;
    }

    .new-nav-item:hover .new-dropdown-menu {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
    }

    .new-dropdown-menu::before {
        content: '';
        position: absolute;
        top: -6px;
        left: 30px;
        width: 12px;
        height: 12px;
        background: white;
        transform: rotate(45deg);
        border-top: 1px solid rgba(253, 149, 27, 0.1);
        border-left: 1px solid rgba(253, 149, 27, 0.1);
    }

    .new-dropdown-item {
        position: relative;
        margin: 4px 0;
        list-style: none;
        display: block;
    }

    .new-dropdown-link {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        background: #f8921a6e;
    }

    .new-dropdown-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #fd951b, #ff7b00);
        transform: scaleY(0);
        transition: transform 0.3s ease;
        border-radius: 0 4px 4px 0;
    }

    .new-dropdown-link:hover::before {
        transform: scaleY(1);
    }

    .new-dropdown-link:hover {
        background: linear-gradient(135deg, rgba(253, 149, 27, 0.12), rgba(255, 123, 0, 0.08));
        color: #fd951b;
        padding-left: 26px;
        transform: translateX(4px);
    }

    .new-dropdown-link i {
        transition: transform 0.3s ease;
        color: #fd951b;
        opacity: 0.7;
    }

    .new-dropdown-link:hover i {
        transform: translateX(4px);
        opacity: 1;
    }

    /* Nested Dropdown */
    .new-dropdown-nested {
        position: absolute !important;
        left: 100% !important;
        top: 0 !important;
        background: white !important;
        min-width: 240px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(253, 149, 27, 0.1);
        opacity: 0 !important;
        visibility: hidden !important;
        transform: translateX(10px);
        transition: all 0.3s ease;
        list-style: none;
        padding: 12px;
        z-index: 10000 !important;
        margin-left: 5px;
        display: block !important;
    }

    .new-dropdown-item:hover .new-dropdown-nested {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateX(0) !important;
    }

    .new-dropdown-nested::before {
        content: '';
        position: absolute;
        left: -6px;
        top: 20px;
        width: 12px;
        height: 12px;
        background: white;
        transform: rotate(45deg);
        border-left: 1px solid rgba(253, 149, 27, 0.1);
        border-bottom: 1px solid rgba(253, 149, 27, 0.1);
    }

    .new-dropdown-nested .new-dropdown-link {
        padding: 12px 16px;
    }

    .new-dropdown-nested .new-dropdown-link:hover {
        background: linear-gradient(135deg, rgba(253, 149, 27, 0.15), rgba(255, 123, 0, 0.1));
    }

    /* Mobile Menu Toggle */
    .new-mobile-toggle {
        display: none;
        background: #fd951b;
        color: white;
        border: none;
        padding: 12px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 20px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .new-nav-menu {
            flex-direction: column;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 20px;
            display: none;
        }

        .new-nav-menu.active {
            display: flex;
        }

        .new-mobile-toggle {
            display: block;
        }

        .new-dropdown-menu,
        .new-dropdown-nested {
            position: static !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: none !important;
            box-shadow: none;
            margin-left: 20px;
            display: none !important;
        }

        .new-nav-item.active>.new-dropdown-menu,
        .new-dropdown-item.active>.new-dropdown-nested {
            display: block !important;
        }

        .new-user-actions {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 640px) {
        .new-btn {
            padding: 8px 16px;
            font-size: 13px;
        }

        .new-top-bar {
            flex-wrap: wrap;
            gap: 15px;
        }
    }

    /* ================================================== */
    .activity-title {
        font-weight: 700;
        font-size: 0.9rem;

    }

    .activity-file {
        margin-top: 10px;
        padding: 5px;
        position: relative;
        width: 10%;
    }

    .activity-file .activity-file-action {

        height: 100%;
        width: 100%;
        position: absolute;
        left: 0;
        top: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .activity-file-action a {
        display: none;
    }

    .activity-file-action:hover a {
        display: block;

    }

    .block-item-content {
        padding: 16px;

    }

    .detail-item {
        border: 2px solid var(--whitegrey3);
        border-radius: 6px;
        margin-bottom: 12px;
    }

    .block-item {
        font-size: 0.8rem;
        font-weight: 700;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        background-color: var(--lightGrey5);
        cursor: pointer;
    }

    .block-item .block-item-title {
        display: flex;
        align-items: center;
        gap: 5px;


    }

    .block-item-title .block-item-image {
        width: 30px;
        height: 30px;
        background-size: cover;
    }

    textarea {
        height: 150px !important;

    }

    .accordion-body-item .action {
        display: inline-block;
        height: 24px;
        line-height: 23px;
        color: var(--whiteColor);
        padding: 0 10px;
        border-radius: var(--borderRadius);
        background: #ffc107;
        margin-left: 20px;
        color: white;

    }

    .question {
        cursor: pointer;


    }

    .modal {
        top: 10%;
    }

    /* Modal-specific styles for dark theme */
    .is_dark .modal-content {
        background-color: #0C0E2B;
        color: #fff;
    }

    /* Modal-specific styles for light theme */
    .modal-content {
        background-color: #fff;
        color: #000;
    }

    .accordion-body-item {
        justify-content: space-between;
        border-radius: 6px;
        font-weight: 700;
        margin-bottom: 15px;
        border: 1px solid var(--borderColor);
        display: flex;
        align-items: center;
        width: 100%;
        padding: .75rem 0.75rem;
        font-size: 1rem;
        color: var(--bs-accordion-btn-color);
        text-align: left;
        background-color: var(--bs-accordion-btn-bg);
        overflow-anchor: none;
        transition: var(--bs-accordion-transition);
    }

    .formateur_item {
        background: var(--borderColor);
        padding: 6px 10px;
        line-height: 13px;
        font-size: 12px;
        border-radius: 50px;
    }


    .menu-item-children {
        gap: 10px;
        display: flex;
        flex-direction: column;
    }

    .domain_item_large {
        height: 26px;
        width: 114px;
        background: var(--primaryColor);
        color: var(--whiteColor);
        display: inline-block;
        text-align: center;
        line-height: 23px;
        font-weight: 600;
        font-size: 14px;
        margin-right: 20px;
        border-radius: var(--borderRadius);
        border: 1px solid var(--primaryColor);
    }

    .domaine_item {

        padding: 5px 7px;
        font-size: 12px;
        display: flex;
        height: 22px;
        align-items: center;
        border-radius: 6px;
        justify-content: center;
        width: max-content;
        color: var(--whiteColor);
    }

    .action-button {
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;

        height: 36px;
        width: 36px;
    }

    .btn-group {
        border-bottom: none;
    }

    .dataTables_filter input {
        width: 100%;
        background-color: transparent;
        border: 2px solid var(--borderColor);
        border-radius: 6px;
        line-height: 23px;
        padding: 10px 20px;
        font-size: 14px;
        color: var(--contentColor);


    }

    .buttons-html5,
    .buttons-print {
        padding: 5px 25px;
        background-color: var(--primaryColor);
        color: var(--whiteColor);
        display: inline-block;
        text-align: center;
        border-radius: var(--borderRadius) !important;
        font-size: 15px;
        border: 1px solid var(--primaryColor);

    }

    .buttons-print:hover,
    .buttons-html5:hover {
        background-color: var(--whiteColor);
        color: var(--primaryColor);
        border-color: var(--primaryColor);
        border: 1px solid var(--primaryColor);
    }

    .btn-group {

        display: block;
    }

    .calender-and-tab-btn-between {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;


    }

    .lds-ripple {
        /* change color here */
        color: var(--color-primary)
    }

    .lds-ripple,
    .lds-ripple div {
        box-sizing: border-box;
    }

    .lds-ripple {
        display: inline-block;
        position: relative;
        width: 80px;
        height: 80px;
    }

    .lds-ripple div {
        position: absolute;
        border: 4px solid currentColor;
        opacity: 1;
        border-radius: 50%;
        animation: lds-ripple 1s cubic-bezier(0, 0.2, 0.8, 1) infinite;
    }

    .lds-ripple div:nth-child(2) {
        animation-delay: -0.5s;
    }

    @keyframes lds-ripple {
        0% {
            top: 36px;
            left: 36px;
            width: 8px;
            height: 8px;
            opacity: 0;
        }

        4.9% {
            top: 36px;
            left: 36px;
            width: 8px;
            height: 8px;
            opacity: 0;
        }

        5% {
            top: 36px;
            left: 36px;
            width: 8px;
            height: 8px;
            opacity: 1;
        }

        100% {
            top: 0;
            left: 0;
            width: 80px;
            height: 80px;
            opacity: 0;
        }
    }

    #overlay {
        align-items: center;
        justify-content: center;
        position: fixed;
        display: none;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        cursor: pointer;
    }

    .parent-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;


    }

    .menu-item-children {
        margin-left: 1.5vw;


    }

    .hov:hover {
        color: #49a3dc !important;
    }

    /* Style for the main submenu */
    .headerarea__submenu--third {
        display: flex;
        flex-wrap: wrap;
        /*gap: 10px;  Adjust spacing between items */
        /* padding: 10px; */
        list-style: none;
        max-width: 800px;
        /* Set a maximum width for the dropdown */
        background-color: white;
        /* Adjust to match your theme */
        border: 1px solid #ddd;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .is_dark .headerarea__submenu--third {
        display: flex;
        flex-wrap: wrap;
        list-style: none;
        max-width: 800px;
        background-color: #0C0E2B;
        color: #fff;
        border: 1px solid #0C0E2B;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    /* Individual columns */
    .headerarea__submenu--third li {
        width: 45%;
        /* Adjust width for each item */
        margin-bottom: 10px;
    }

    /* Adjust anchor links */
    .headerarea__submenu--third a {
        text-decoration: none;
        color: #333;
        font-size: 14px;
    }

    .headerarea__submenu--third a:hover {
        color: #6c63ff;
        /* Adjust hover color */
    }

    .headerarea__main__menu nav ul>li a {
        font-size: 13px !important;
        padding-right: 1px !important;
    }

    select {
        height: 60px;
        width: 100%;
        padding-left: 27px;
        border: 1px solid #dddddd;
        margin-bottom: 30px;
        border-radius: var(--borderRadius);
        background: transparent;
        color: #5F6C76;
    }

    .dashboardarea__inner.admin__dashboard__inner {
        background: #fc941b !important;
    }

    .topbararea {
        background: #fc941b !important;
    }

    .footerarea {
        background: #fc941b !important;
    }

    .logout_bu:hover {
        background: #fc941b !important;
        color: white;
    }

    .submenu {
        max-height: 300px;
        /* Adjust the height as needed */
        overflow-y: auto;
        /* Enables vertical scrolling */
        overflow-x: hidden;
        /* Hides horizontal scrolling */
        padding: 0;
        margin: 0;
        list-style: none;
        background-color: #fff;
        /* Ensure consistent styling */
        border: 1px solid #ddd;
        /* Optional border for separation */
        position: absolute;
        /* Ensure it stays within the dropdown */
        z-index: 1000;
        /* Keep it on top */
    }

    @media (min-width: 1012px) and (max-width: 1500px) {
        .headerarea__main__menu nav ul>li a {
            font-size: 10px !important;
            padding-right: 1px !important;
        }
    }
</style>

<body class="body__wrapper">
    <div id="overlay">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- pre loader area start -->
    <div id="back__preloader">
        <div id="back__circle_loader"></div>
        <div class="back__loader_logo">
            <img loading="lazy" src="<?= base_url() ?>public/new/img/rocket.png" style="width:80px !important" alt="Preload">
        </div>
    </div>
    <!-- pre loader area end -->

    <!-- Dark/Light area start -->
    <div class="mode_switcher my_switcher">
        <button id="light--to-dark-button" class="light align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon dark__mode" viewBox="0 0 512 512">
                <path
                    d="M160 136c0-30.62 4.51-61.61 16-88C99.57 81.27 48 159.32 48 248c0 119.29 96.71 216 216 216 88.68 0 166.73-51.57 200-128-26.39 11.49-57.38 16-88 16-119.29 0-216-96.71-216-216z"
                    fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="32" />
            </svg>

            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon light__mode" viewBox="0 0 512 512">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32"
                    d="M256 48v48M256 416v48M403.08 108.92l-33.94 33.94M142.86 369.14l-33.94 33.94M464 256h-48M96 256H48M403.08 403.08l-33.94-33.94M142.86 142.86l-33.94-33.94" />
                <circle cx="256" cy="256" r="80" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-miterlimit="10" stroke-width="32" />
            </svg>

            <span class="light__mode">Light</span>
            <span class="dark__mode">Dark</span>
        </button>
    </div>
    <!-- Dark/Light area end -->

    <main class="main_wrapper overflow-hidden">


        <!-- topbar__section__stert -->
        <div class="topbararea">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="topbar__left">
                            <ul>
                                <li>
                                    <a class="hov" href="mailto:peeso.univ.sousse@u-sousse.tn" class="email" style="color:white">
                                        <i class="icofont-envelope"></i>
                                        peeso.univ.sousse@u-sousse.tn
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="topbar__right">
                            <div class="topbar__icon">
                                <!-- <i class="icofont-location-pin"></i> -->
                            </div>
                            <div class="topbar__text">
                                <!-- <p>684 West College St. Sun City, USA</p> -->
                            </div>
                            <div class="topbar__list">
                                <ul>
                                    <li>
                                        <a href="https://www.facebook.com/ccus.sousse/" target="_blank"><i class="icofont-facebook"></i></a>
                                    </li>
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
        <!-- topbar__section__end -->


        <!-- headar section start -->
        <header class="new-modern-header">
            <div class="new-header-container">
                <!-- Top Bar -->
                <div class="new-top-bar">
                    <div class="new-logo-section">
                        <a href="<?php echo base_url() ?>">
                            <img src="<?php echo base_url() ?>public/new/img/logo/peeso-28.png" alt="Logo">
                        </a>
                    </div>

                    <button class="new-mobile-toggle" onclick="toggleNewMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="new-user-actions">
                        <span class="new-btn new-btn-register">
                            <i class="fas fa-user"></i> Administrateur
                        </span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="new-main-nav">
                    <ul class="new-nav-menu" id="newNavMenu">
                        <li class="new-nav-item">
                            <a href="<?php echo base_url() ?>" class="new-nav-link">
                                Accueil <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>qui_sommes_nous" class="new-dropdown-link">Qui Sommes Nous?</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>nos_objectifs" class="new-dropdown-link">Missions</a></li>
                                <li class="new-dropdown-item">
                                    <a href="#" class="new-dropdown-link">
                                        Actualités & Événements <i class="fas fa-chevron-right"></i>
                                    </a>
                                    <ul class="new-dropdown-nested">
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>actualite" class="new-dropdown-link">Actualités</a></li>
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>evenement" class="new-dropdown-link">Événements</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="#" class="new-nav-link">
                                Activités <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item">
                                    <a href="#" class="new-dropdown-link">
                                        Certification <i class="fas fa-chevron-right"></i>
                                    </a>
                                    <ul class="new-dropdown-nested">
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>certifications_disponibles" class="new-dropdown-link">Certifications Ouvertes</a></li>
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>liste_candidat_resultat" class="new-dropdown-link">Liste Candidats/Résultat</a></li>
                                    </ul>
                                </li>
                                <li class="new-dropdown-item">
                                    <a href="#" class="new-dropdown-link">
                                        Compétitions <i class="fas fa-chevron-right"></i>
                                    </a>
                                    <ul class="new-dropdown-nested">
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>competition" class="new-dropdown-link">Evènements Disponibles</a></li>
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>competition_resultat" class="new-dropdown-link">Résultat</a></li>
                                    </ul>
                                </li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>formations_guest" class="new-dropdown-link">Formation</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>coaching_guest" class="new-dropdown-link">Coaching</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>profiling" class="new-dropdown-link">Profiling</a></li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="#" class="new-nav-link">
                                Offres Stages/Emploi <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>journee_carriere" class="new-dropdown-link">Journée Carrière</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>salon_emploi" class="new-dropdown-link">Salon d'Emploi</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>stage_emploi" class="new-dropdown-link">Offres Spontanées</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>mobilite_stage_emploi" class="new-dropdown-link">Offres Mobilités</a></li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="#" class="new-nav-link">
                                Partenariat <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>nos_partenaires" class="new-dropdown-link">Nos Partenaires</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>nos_projets" class="new-dropdown-link">Nos Projets</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>actualite_partenaire" class="new-dropdown-link">Actualités & Événements</a></li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="#" class="new-nav-link">
                                Démarche Qualité <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>enquete_satisfaction" class="new-dropdown-link">Enquête de Satisfaction (étudiant/diplômé)</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>enquete_satisfaction_employeur" class="new-dropdown-link">Enquête de Satisfaction (employeur)</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>reclamation_en_ligne" class="new-dropdown-link">Réclamation En Ligne</a></li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="<?php echo base_url() ?>reseau_4c" class="new-nav-link">
                                Réseau 4C <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <?php foreach ($etabs as $etab): ?>
                                    <li class="new-dropdown-item"><a href="<?php echo base_url() . '?etab_id=' . $etab['id'] ?>" class="new-dropdown-link">4C-<?= $etab['nom'] ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="#" class="new-nav-link">
                                Clubs & Associations <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="new-dropdown-menu">
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>institutionnel" class="new-dropdown-link">Club Universitaire</a></li>
                                <li class="new-dropdown-item"><a href="<?php echo base_url() ?>local" class="new-dropdown-link">Association Locale</a></li>
                                <li class="new-dropdown-item">
                                    <a href="#" class="new-dropdown-link">
                                        Actualités & Événements <i class="fas fa-chevron-right"></i>
                                    </a>
                                    <ul class="new-dropdown-nested">
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>actualites" class="new-dropdown-link">Actualités</a></li>
                                        <li class="new-dropdown-item"><a href="<?php echo base_url() ?>evenements" class="new-dropdown-link">Événements</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <li class="new-nav-item">
                            <a href="<?php echo base_url() ?>contactez_nous" class="new-nav-link">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </header>
        <!-- header section end -->

        <!-- Mobile Menu Start Here -->
        <div class="mobile-off-canvas-active">
            <a class="mobile-aside-close"><i class="icofont  icofont-close-line"></i></a>
            <div class="header-mobile-aside-wrap">
                <div class="mobile-search">
                    <!-- <form class="search-form" action="#">
                        <input type="text" placeholder="Search entire store…">
                        <button class="button-search"><i class="icofont icofont-search-2"></i></button>
                    </form> -->
                    <span style="background: #cb2f95; border:1px solid #cb2f95;margin-right: 40px;" class="btn btn-primary">Administrateur</span>
                </div>
                <div class="mobile-menu-wrap headerarea">

                    <div class="mobile-navigation">

                        <nav>
                            <ul class="mobile-menu">
                                <li class="menu-item-has-children"><a href="<?php echo base_url() ?>">Accueil</a>
                                    <ul class="dropdown">
                                        <li class="menu-item-has-children">
                                            <a href="<?php echo base_url() ?>qui_sommes_nous">Qui Sommes Nous?</a>
                                        </li>

                                        <li class="menu-item-has-children">
                                            <a href="<?php echo base_url() ?>nos_objectifs">Missions</a>
                                        </li>
                                        <li class="menu-item-has-children"><a>Actualités & Événements</a>
                                            <ul class="dropdown">
                                                <li><a href="<? echo base_url() ?>actualite">Actualités</a></li>
                                                <li><a href="<? echo base_url() ?>evenement">Événements</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>


                                <li class="menu-item-has-children"><a>Activités</a>

                                    <ul class="dropdown">
                                        <li class="menu-item-has-children">
                                            <a>Certification</a>

                                            <ul class="dropdown">
                                                <li><a href="<? echo base_url() ?>certifications_disponibles">Certifications Ouvertes</a></li>
                                                <li><a href="<? echo base_url() ?>liste_candidat_resultat">Liste Candidats/Résultat</a></li>
                                            </ul>
                                        </li>

                                        <!-- <li class="menu-item-has-children">
                                            <a>Appel à Candidature</a>
                                            <ul class="dropdown">
                                                <li><a href="<? echo base_url() ?>appel_a_candidature_active">Appel à Candidature Disponibles</a></li>
                                                <li><a href="<? echo base_url() ?>appel_a_candidature_resultat">Résultat</a></li>
                                            </ul>
                                        </li> -->

                                        <li class="menu-item-has-children">
                                            <a>Compétitions</a>
                                            <ul class="dropdown">
                                                <li><a href="<? echo base_url() ?>competition">Evènements Disponibles</a></li>
                                                <li><a href="<? echo base_url() ?>competition_resultat">Résultat</a></li>
                                            </ul>
                                        </li>

                                        <li class="menu-item-has-children">
                                            <a href="<? echo base_url() ?>formations_guest">Formation</a>
                                        </li>

                                        <li class="menu-item-has-children">
                                            <a href="<? echo base_url() ?>coaching_guest">Coaching</a>
                                        </li>

                                        <li class="menu-item-has-children">
                                            <a href="<? echo base_url() ?>Profiling">Profiling</a>
                                        </li>
                                    </ul>
                                </li>



                                <li class="menu-item-has-children "><a>Offres Stages/Emploi</a>

                                    <ul class="dropdown">
                                        <li><a href="<? echo base_url() ?>journee_carriere">Journée Carrière</a></li>
                                        <li><a href="<? echo base_url() ?>salon_emploi">Salon d'Emploi</a></li>
                                        <li><a href="<? echo base_url() ?>stage_emploi">Offres Spontanées</a></li>
                                    </ul>
                                </li>


                                <li class="menu-item-has-children "><a>Partenariat</a>

                                    <ul class="dropdown">
                                        <li><a href="<?php echo base_url() ?>nos_partenaires">Nos Partenaires</a></li>
                                        <li><a href="<?php echo base_url() ?>nos_projets">Nos Projets</a></li>
                                        <li><a href="<?php echo base_url() ?>actualite_partenaire">Actualités & Événements</a></li>
                                    </ul>
                                </li>

                                <li class="menu-item-has-children"><a>Démarche de Qualité</a>
                                    <ul class="dropdown">
                                        <li><a href="<?php echo base_url() ?>enquete_satisfaction">Enquête de Satisfaction <span style="font-family:cursive">(étudiant/diplômé)</span></a></li>
                                        <li><a href="<?php echo base_url() ?>enquete_satisfaction_employeur">Enquête de Satisfaction <span style="font-family:cursive">(employeur)</span></a></li>
                                        <li><a href="<?php echo base_url() ?>reclamation_en_ligne">Réclamation En Ligne</a></li>
                                    </ul>
                                </li>

                                <li class="menu-item-has-children "><a>Réseau 4C</a>

                                    <ul class="dropdown">
                                        <?php foreach ($etabs as $etab): ?>
                                            <li><a href="<? echo base_url() . '?etab_id=' . $etab['id'] ?>">4C-<?= $etab['nom'] ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>

                                <li class="menu-item-has-children"><a>Clubs & Associations</a>

                                    <ul class="dropdown">
                                        <li><a href="<?php echo base_url() ?>institutionnel">Club Universitaire</a></li>
                                        <li><a href="<?php echo base_url() ?>local">Association Locale</a></li>
                                        <li class="menu-item-has-children">
                                            <a>Actualités & Événements</a>
                                            <ul class="dropdown">
                                                <li><a href="<? echo base_url() ?>actualites">Actualités</a></li>
                                                <li><a href="<? echo base_url() ?>evenements">Événements</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item-has-children ">
                                    <a href="<?php echo base_url() ?>contactez_nous">Contact</a>
                                </li>
                            </ul>
                        </nav>

                    </div>

                </div>
                <div class="mobile-curr-lang-wrap">
                    <div class="single-mobile-curr-lang">
                        <!-- <a class="mobile-language-active" href="#">Language <i class="icofont-thin-down"></i></a>
                        <div class="lang-curr-dropdown lang-dropdown-active">
                            <ul>
                                <li><a href="#">English (US)</a></li>
                                <li><a href="#">English (UK)</a></li>
                                <li><a href="#">Spanish</a></li>
                            </ul>
                        </div> -->
                    </div>

                    <!-- <div class="single-mobile-curr-lang">
                                <a class="mobile-currency-active" href="#">Currency <i class="icofont-thin-down"></i></a>
                                <div class="lang-curr-dropdown curr-dropdown-active">
                                    <ul>
                                        <li><a href="#">USD</a></li>
                                        <li><a href="#">EUR</a></li>
                                        <li><a href="#">Real</a></li>
                                        <li><a href="#">BDT</a></li>
                                    </ul>
                                </div>
                            </div> -->

                    <div class="single-mobile-curr-lang">
                        <a class="mobile-account-active">My Account <i class="icofont-thin-down"></i></a>
                        <div class="lang-curr-dropdown account-dropdown-active">
                            <ul>
                                <li><a href="<?= base_url('auth/loggedout') ?>">Logout</a></li>
                                <br>
                                <li><a href="<?= base_url('mise_a_jour_profile_admin') ?>">Mise À Jour Profil</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="mobile-social-wrap">
                    <a class="facebook" href="https://www.facebook.com/ccus.sousse/" target="_blank"><i class="icofont icofont-facebook"></i></a>
                    <a class="twitter" href="https://x.com/Univsousse" target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16.8" fill="#3b5999" class="bi bi-twitter-x" viewBox="0 0 16 16">
                            <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"></path>
                        </svg></a>
                    <a href="https://www.linkedin.com/company/peeso/?trk=similar-pages&amp;originalSubdomain=tn" target="_blank"><i class="icofont-linkedin"></i></a>
                </div>
            </div>
        </div>
        <!-- Mobile Menu end Here -->


        <!-- theme fixed shadow -->
        <div>
            <div class="theme__shadow__circle"></div>
            <div class="theme__shadow__circle shadow__right"></div>
        </div>
        <div class="dashboardarea sp_bottom_100" style="margin-top: 30px;">
            <div class="container-fluid full__width__padding">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="dashboardarea__wraper">
                            <div class="dashboardarea__img">
                                <div class="dashboardarea__inner admin__dashboard__inner">
                                    <div class="dashboardarea__left">
                                        <div class="dashboardarea__left__img">
                                            <?php
                                            $photo = base_url() . 'public/new/img/dashbord/dashbord__2.jpg';
                                            if ($this->session->userdata('logged')['photo']) {
                                                $photo = base_url() . 'assets/assets/images/' . $this->session->userdata('logged')['photo'];
                                            }
                                            ?>
                                            <img loading="lazy" src="<?= $photo ?>" alt="admin_photo">
                                        </div>
                                        <div class="dashboardarea__left__content">
                                            <h5>Hello</h5>
                                            <h4><?= $this->session->userdata('logged')['username'] ?></h4>
                                        </div>
                                    </div>

                                    <div class="dashboardarea__right">
                                        <div class="dashboardarea__right__button">
                                            <a style="background: #49a3dc;" class="default__button logout_bu" href="<?= base_url('auth/loggedout') ?>">Logout
                                                <i class="icofont-power"></i></a>
                                        </div>
                                        <div style="padding:5% 5%; text-align:end;">
                                            <button type="button" id="btn-retour" class="btn btn-outline-danger" aria-label="Retour">
                                                Retour
                                            </button>
                                            <noscript>
                                                <a class="btn btn-outline-secondary" href="<?= base_url('dashboard'); ?>">Retour</a>
                                            </noscript>
                                        </div>

                                        <script>
                                            (function() {
                                                const btn = document.getElementById('btn-retour');
                                                if (!btn) return;

                                                btn.addEventListener('click', function() {
                                                    const hasSameOriginReferrer = document.referrer && (new URL(document.referrer).origin === location.origin);
                                                    if (hasSameOriginReferrer && history.length > 1) {
                                                        history.back();
                                                    } else {
                                                        window.location.href = '<?= base_url('dashboard'); ?>';
                                                    }
                                                });
                                            })();
                                        </script>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dashboard">
                <div class="container-fluid full__width__padding">
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-12">
                            <!-- <div class="dashboard__inner sticky-top"> -->
                            <div class="dashboard__inner">
                                <div class="dashboard__nav__title">
                                    <h6>Welcome, <?= $this->session->userdata('logged')['username'] ?></h6>
                                </div>
                                <div class="dashboard__nav">
                                    <ul>
                                        <li>
                                            <a class="active" href="<?= base_url('dashboard') ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-home">
                                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                                </svg>
                                                Dashboard</a>
                                        </li>

                                        <li class="toggle-menu-item">
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_comptes">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="feather feather-user">
                                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                    Gestion Des Comptes
                                                </div>
                                                <i class="icofont-rounded-down"></i>
                                            </a>
                                            <div class="menu-item-children collapse in" id="gestion_comptes">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_etudiant') ?>">
                                                    <i class="icofont-users"></i>
                                                    Compte Étudiants/diplômés </a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('list_referents') ?>">
                                                    <i class="icofont-architecture-alt"></i>
                                                    Compte Conseillers</a>
                                                <a class="toggle-menu-item parent-menu-item" style="font-size: 0.9rem;" data-toggle="collapse" data-target="#gestion_structure">
                                                    <i class="icofont-support"></i>
                                                    Compte Structure d'appui <i class="icofont-rounded-down"></i></a>
                                                <div class="menu-item-children collapse in" id="gestion_structure">
                                                    <a href="<?= base_url('demande_creation_comptes_stucture_appuie') ?>">Valider Comptes</a>
                                                    <a href="<?= base_url('list_structures_appuies') ?>">Liste Comptes</a>
                                                </div>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('list_comp_etab') ?>">
                                                    <i class="icofont-building"></i>
                                                    Compte établissement</a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_comp_club_association') ?>">
                                                    <i class="icofont-star-shape"></i>
                                                    Compte Club & Association </a>

                                            </div>
                                        </li>
                                        <li style="white-space: nowrap;">
                                            <a href="<?= base_url('gestion_etablissement') ?>">
                                                <i class="icofont-building-alt"></i>
                                                Gestion des établissements</a>
                                        </li>
                                        <li style="white-space: nowrap;">
                                            <a href="<?= base_url('gestion_partenaire') ?>">
                                                <i class="icofont-users-alt-5"></i>
                                                Gestion des partenaires</a>
                                        </li>
                                        <li style="white-space: nowrap;">
                                            <a href="<?= base_url('gestion_nos_projets') ?>">
                                                <i class="icofont-folder-open"></i>
                                                Gestion de nos projets</a>
                                        </li>
                                        <li>
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_emploi">
                                                <i class="icofont-worker"></i>
                                                Gestion des Offres d'emploi/stages <i class="icofont-rounded-down"></i></a>

                                            <div class="menu-item-children collapse in" id="gestion_emploi">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('gestion_stage_emploi') ?>">
                                                    <i class="icofont-list"></i>
                                                    Offres spontanées</a>

                                                <a style="font-size: 0.9rem;" href="<?= base_url('gestion_salon_emploi') ?>">
                                                    <i class="icofont-pie"></i>
                                                    Salon d'emploi </a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('gestion_journee_carriere') ?>">
                                                    <i class="icofont-safety-hat"></i>
                                                    Journée carrière </a>
                                            </div>
                                        </li>
                                        <li>
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_club">
                                                <i class="icofont-star-shape"></i>
                                                Gestion des clubs & Associations <i class="icofont-rounded-down"></i></a>
                                            <div class="menu-item-children collapse in" id="gestion_club">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('list_club') ?>">
                                                    <i class="icofont-list"></i>
                                                    Liste des clubs & Associations</a>

                                                <a style="font-size: 0.9rem;" href="<?= base_url('list_act_even') ?>">
                                                    <i class="icofont-black-board"></i>
                                                    Actualités & Événement </a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('rapport_activite') ?>">
                                                    <i class="icofont-paperclip"></i>
                                                    Rapport D'activité </a>
                                            </div>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('enquete_satisfaction_admin') ?>">
                                                <i class="icofont-send-mail"></i>
                                                Gestion des Enquetes De Satisfaction</a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('list_reclamations') ?>">
                                                <i class="icofont-google-buzz"></i>
                                                Gestion des Réclamations</a>
                                        </li>
                                        <li class="toggle-menu-item">
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_demande">
                                                <div>
                                                    <i class="icofont-list"></i>
                                                    Demandes
                                                </div>
                                                <i class="icofont-rounded-down"></i>
                                            </a>
                                            <div class="menu-item-children collapse in" id="gestion_demande">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('demande_formation_en_cours') ?>">
                                                    <i class="icofont-book"></i>
                                                    Formations</a>

                                                <a style="font-size: 0.9rem;" href="<?= base_url('demande_coaching_en_cours') ?>">
                                                    <i class="icofont-black-board"></i>
                                                    Coaching</a>
                                                <!-- <a style="font-size: 0.9rem;" href="<?= base_url('#') ?>">
                                                    <i class="icofont-paper"></i>
                                                    Certification</a> -->
                                                <!-- <a style="font-size: 0.9rem;" href="<?= base_url('#') ?>">
                                                    <i class="icofont-user"></i>
                                                    Profiling</a> -->
                                            </div>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('all_formations') ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-bookmark">
                                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                                </svg>
                                                Formations</a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('all_coaching') ?>">
                                                <i class="icofont-hand-thunder"></i>
                                                Coaching</a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('all_certification') ?>">
                                                <i class="icofont-paper"></i>
                                                Certification</a>
                                        </li>
                                        <li>
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_profiling">
                                                <i class="icofont-user" style="margin-right: 15px;"></i>
                                                Gestion des Profilings <i class="icofont-rounded-down"></i></a>
                                            <div class="menu-item-children collapse in" id="gestion_profiling">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_profiling') ?>">
                                                    <i class="icofont-list"></i>
                                                    Liste des Profilings </a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_inscrits_accepte_refuse_profiling') ?>">
                                                    <i class="icofont-users-social"></i>
                                                    Liste Des Inscrits Acceptés/Refusés</a>
                                            </div>
                                        </li>
                                        <!-- <li>
                                                <a href="<?= base_url('liste_appel_candidature') ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                    <polyline points="14 2 14 8 20 8" />
                                                    <line x1="16" x2="8" y1="13" y2="13" />
                                                    <line x1="16" x2="8" y1="17" y2="17" />
                                                    <polyline points="10 9 9 9 8 9" />
                                                    </svg>

                                                    Gestion des appels à candidature</a>
                                            </li> -->
                                        <li>
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_competition">
                                                <i class="icofont-win-trophy" style="margin-right: 15px;"></i>
                                                Gestion des compétitions <i class="icofont-rounded-down"></i></a>
                                            <div class="menu-item-children collapse in" id="gestion_competition">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_competitions') ?>">
                                                    <i class="icofont-list"></i>
                                                    Liste des compétitions </a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_inscrits_accepte_refuse') ?>">
                                                    <i class="icofont-users-social"></i>
                                                    Liste Des Inscrits Acceptés/Refusés</a>
                                            </div>
                                        </li>
                                        <li>
                                            <a href="#" class="parent-menu-item" data-toggle="collapse" data-target="#gestion_actualite">
                                                <i class="icofont-ui-settings"></i>
                                                Gestion des pages <i class="icofont-rounded-down"></i></a>
                                            <div class="menu-item-children collapse in" id="gestion_actualite">
                                                <a style="font-size: 0.9rem;" href="<?= base_url('list_actualite') ?>">
                                                    <i class="icofont-newspaper"></i>
                                                    Liste actualité</a>
                                                <a style="font-size: 0.9rem;" href="<?= base_url('liste_evenements') ?>">
                                                    <i class="icofont-multimedia"></i>
                                                    Liste événement</a>
                                            </div>
                                        </li>

                                    </ul>
                                </div>

                                <div class="dashboard__nav__title mt-40">
                                    <h6>user</h6>
                                </div>

                                <div class="dashboard__nav">
                                    <ul>
                                        <li>
                                            <a href="<?= base_url('mise_a_jour_profile_admin') ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-settings">
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                    <path
                                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                                                    </path>
                                                </svg>
                                                Mise À Jour Profil</a>
                                        </li>
                                        <li>
                                            <a href="<?= base_url('auth/loggedout') ?>">
                                                <i class="icofont-power"></i>
                                                Logout</a>
                                        </li>



                                    </ul>
                                </div>


                            </div>
                        </div>


                        <script>
                            function toggleNewMobileMenu() {
                                const menu = document.getElementById('newNavMenu');
                                menu.classList.toggle('active');
                            }

                            // Wait for DOM to load before attaching event listeners
                            document.addEventListener('DOMContentLoaded', function() {
                                // Mobile dropdown toggle
                                document.querySelectorAll('.new-nav-item > .new-nav-link').forEach(link => {
                                    link.addEventListener('click', function(e) {
                                        if (window.innerWidth <= 1024) {
                                            e.preventDefault();
                                            this.parentElement.classList.toggle('active');
                                        }
                                    });
                                });

                                document.querySelectorAll('.new-dropdown-item > .new-dropdown-link').forEach(link => {
                                    link.addEventListener('click', function(e) {
                                        if (window.innerWidth <= 1024) {
                                            e.preventDefault();
                                            this.parentElement.classList.toggle('active');
                                        }
                                    });
                                });
                            });
                        </script>