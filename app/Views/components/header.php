<?php
$pageTitle = $title ?? 'Rynova Technologies Ltd - IT Solutions & Technology';
$currentPage = $currentPage ?? 'home';
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Rynova Technologies Ltd is a IT Solutions & Technology HTML5 Template">
    <meta name="keywords" content="IT service, IT solutions, technology, digital business">

    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    <title><?= esc($pageTitle) ?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Teko:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/assets/fonts/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/assets/fonts/icomoon/style.css">
    <link rel="stylesheet" href="/assets/css/animate.css">
    <link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/assets/css/lity.min.css">
    <link rel="stylesheet" href="/assets/css/nice-select.css">
    <link rel="stylesheet" href="/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>

<!-- :: Loading -->
<div class="loading">
    <div class="loading-box">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</div>

<!-- :: All Navbar -->
<header class="all-navbar fixed-top">
    <nav class="nav-bar">
        <div class="container">
            <div class="content-box d-flex align-items-center justify-content-between">
                <div class="logo">
                    <a class="logo-nav" href="/">
                        <img class="img-fluid one" src="/assets/images/logo/Rynova logo.png" alt="Logo">
                        <img class="img-fluid two" src="/assets/images/logo/Rynova logo.png" alt="Logo">
                    </a>
                    <a href="#open-nav-bar-menu" class="open-nav-bar">
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>
                </div>
                <div class="nav-bar-links" id="open-nav-bar-menu">
                    <ul class="level-1">
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'home' ? 'color-active' : '' ?>" href="/">Home</a>
                        </li>
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'about' ? 'color-active' : '' ?>" href="/about">About Us</a>
                        </li>
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'services' ? 'color-active' : '' ?>" href="/services">Services</a>
                        </li>
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'projects' ? 'color-active' : '' ?>" href="/projects">Projects</a>
                        </li>
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'blog' ? 'color-active' : '' ?>" href="/blog">Blog</a>
                        </li>
                        <li class="item-level-1">
                            <a class="link-level-1 <?= $currentPage === 'contact' ? 'color-active' : '' ?>" href="/contact">Contact</a>
                        </li>
                    </ul>
                </div>
                <ul class="nav-bar-tools d-flex align-items-center justify-content-between">
                    <li class="item">
                        <span class="search-icon open"><i class="fas fa-search"></i></span>
                    </li>
                    <li class="item phone">
                        <div class="nav-bar-contact">
                            <i class="icon-call"></i>
                            <div class="content-box">
                                <span>Phone Number</span>
                                <a href="tel:00201212843661">0121-2843-661</a>
                            </div>
                        </div>
                    </li>
                    <li class="item">
                        <span class="menu-icon open"><i class="fas fa-list"></i></span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- :: Search Box -->
<div class="search-box">
    <form>
        <input type="search" placeholder="Search Here.....">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>
    <span class="search-box-icon exit"><i class="fas fa-times"></i></span>
</div>

<!-- :: Menu Box -->
<div class="menu-box">
    <div class="inner-menu">
        <div class="website-info">
            <a class="logo" href="/"><img class="img-fluid" src="/assets/images/logo/Rynova logo.png" alt="Logo"></a>
            <p>Rynova Technologies Ltd are a IT Solutions & Technology Services Provider Institutions.</p>
        </div>
        <div class="contact-info">
            <h4>Contact Info</h4>
            <div class="contact-box">
                <i class="icon-call"></i>
                <div class="box">
                    <a class="phone" href="tel:00201212843661">+(002) 0121-2843-661</a>
                    <a class="phone" href="tel:00201029134630">+(002) 0102-9134-630</a>
                </div>
            </div>
            <div class="contact-box">
                <i class="icon-email"></i>
                <div class="box">
                    <a class="mail" href="mailto:support@Rynova Technologies Ltd.com">Support@Rynova Technologies Ltd.com</a>
                </div>
            </div>
            <div class="contact-box">
                <i class="icon-location"></i>
                <div class="box">
                    <p>Kampala Uganda.</p>
                </div>
            </div>
        </div>
        <div class="follow-us">
            <h4>Follow Us</h4>
            <ul class="icon-follow">
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
            </ul>
        </div>
        <span class="menu-box-icon exit"><i class="fas fa-times"></i></span>
    </div>
</div>
