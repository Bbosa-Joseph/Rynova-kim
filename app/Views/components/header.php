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

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;600;700&display=swap">
    <style>
        /* Global font overrides for a more professional, modern appearance */
        :root { --ui-font: 'Inter', system-ui, -apple-system, 'Segoe UI', 'Helvetica Neue', Arial, sans-serif; --display-font: 'Poppins', system-ui, sans-serif; }
        html, body { font-family: var(--ui-font); }
        h1, h2, h3, h4, h5, h6 { font-family: var(--display-font); font-weight: 600; }
        .home-modern, .home-modern p, .home-modern li, .home-modern a, .home-modern span { font-family: var(--ui-font); }
    </style>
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
    <?php if (isset($currentPage) && $currentPage === 'about'): ?>
        <link rel="stylesheet" href="/assets/css/about.css">
    <?php endif; ?>

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        /* Desktop: show services submenu on hover */
        @media (min-width: 992px) {
            .nav-bar .level-1 { list-style: none; margin: 0; padding: 0; }
            .nav-bar .item-level-1 { position: relative; }
            .nav-bar .level-2 {
                    position: absolute;
                    left: 0;
                    top: 100%;
                    display: none !important;
                    background: #ffffff;
                    min-width: 260px;
                    box-shadow: 0 8px 24px rgba(15,23,42,0.12);
                    border-radius: 6px;
                    padding: 8px 0;
                    z-index: 99999;
                    transform: none !important;
                }
                /* Mega-menu layout for Services (inspired, responsive) */
                .nav-bar .level-2.mega-menu {
                    min-width: 680px;
                    padding: 18px;
                }
                .nav-bar .mega-inner { display: flex; gap: 20px; }
                .nav-bar .mega-col { flex: 1 1 0; }
                .nav-bar .mega-col h4 { margin: 0 0 8px 0; font-size: 14px; color: #0f172a; }
                .nav-bar .mega-col .link-level-2 { display: block; padding: 8px 10px; color: #0f172a; border-radius: 6px; font-size: 14px; text-decoration: none; }
                .nav-bar .mega-col .link-level-2:hover { background: rgba(13,110,253,0.06); }
                /* service item with icon + description */
                .service-item { display: flex; gap: 12px; align-items: flex-start; }
                .service-icon { font-size: 20px; color: #0b63e4; width: 28px; }
                .service-meta { display: block; }
                .service-title { font-weight: 600; font-size: 14px; color: #0f172a; }
                .service-desc { font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.2; }
                .nav-bar .mega-col.small { max-width: 260px; }
                .nav-bar .mega-image { flex: 0 0 220px; border-radius: 6px; overflow: hidden; background: linear-gradient(135deg,#eef2ff,#fff); display:flex; align-items:center; justify-content:center; }
                .nav-bar .mega-image svg { width: 140px; height: 80px; opacity: .85 }
            .nav-bar .level-2 .item-level-2 { padding: 0; }
            .nav-bar .level-2 .link-level-2 {
                display: block;
                padding: 10px 18px;
                color: #0f172a;
                white-space: nowrap;
            }
            .nav-bar .level-2 .link-level-2:hover { background: rgba(13,110,253,0.04); }
            .nav-bar .item-level-1:hover > .level-2,
            .nav-bar .item-level-1:focus-within > .level-2 { display: block !important; }
        }
    </style>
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
                        <li class="item-level-1 has-menu">
                            <a class="link-level-1 <?= $currentPage === 'services' ? 'color-active' : '' ?>" href="#">Services</a>
                            <div class="level-2 mega-menu" aria-hidden="true">
                                <div class="mega-inner">
                                    <div class="mega-col">
                                        <h4>Applications</h4>
                                        <a class="link-level-2" href="/services/web-mobile-custom-applications">
                                            <div class="service-item">
                                                <i class="fas fa-laptop-code service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">Web, Mobile & Custom Apps</div>
                                                    <div class="service-desc">Custom web and mobile applications built for scale and performance.</div>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="link-level-2" href="/services/software-systems-saas-platforms">
                                            <div class="service-item">
                                                <i class="fas fa-cubes service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">Software Systems & SaaS</div>
                                                    <div class="service-desc">Enterprise software and SaaS platforms with secure integrations.</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="mega-col">
                                        <h4>Cloud & Infrastructure</h4>
                                        <a class="link-level-2" href="/services/cloud-hosting-devops">
                                            <div class="service-item">
                                                <i class="fas fa-cloud service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">Cloud, Hosting & DevOps</div>
                                                    <div class="service-desc">Managed cloud infrastructure, CI/CD and hosting optimized for uptime.</div>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="link-level-2" href="/services/ict-infrastructure-networking">
                                            <div class="service-item">
                                                <i class="fas fa-network-wired service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">ICT Infrastructure & Networking</div>
                                                    <div class="service-desc">Design and deploy resilient network and on-prem infrastructure solutions.</div>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="link-level-2" href="/services/cctv-smart-security">
                                            <div class="service-item">
                                                <i class="fas fa-video service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">CCTV & Smart Security</div>
                                                    <div class="service-desc">Smart CCTV and access control systems for secure premises.</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="mega-col small">
                                        <h4>Support & Supply</h4>
                                        <a class="link-level-2" href="/services/technology-procurement-and-supply">
                                            <div class="service-item">
                                                <i class="fas fa-shopping-cart service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">Technology Procurement & Supply</div>
                                                    <div class="service-desc">Procurement and supply of certified hardware and licensed software.</div>
                                                </div>
                                            </div>
                                        </a>
                                        <a class="link-level-2" href="/services/training-and-managed-support">
                                            <div class="service-item">
                                                <i class="fas fa-chalkboard-teacher service-icon" aria-hidden="true"></i>
                                                <div class="service-meta">
                                                    <div class="service-title">Training & Managed Support</div>
                                                    <div class="service-desc">Training programs and ongoing managed support for your teams.</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="mega-image" aria-hidden="true">
                                        <svg viewBox="0 0 600 340" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                                            <defs>
                                                <linearGradient id="g" x1="0" x2="1">
                                                    <stop offset="0" stop-color="#eef2ff"/>
                                                    <stop offset="1" stop-color="#fff"/>
                                                </linearGradient>
                                            </defs>
                                            <rect width="100%" height="100%" fill="url(#g)" />
                                            <g transform="translate(40,60)" fill="#0f172a" opacity="0.08">
                                                <rect x="0" y="0" width="220" height="120" rx="10" />
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>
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

<style>
    @media (min-width: 992px) {
        .nav-bar .item-level-1.open > .level-2 { display: block !important; }
    }
</style>

<script>
(function initHeaderMenu() {
    function setup() {
        document.querySelectorAll('.nav-bar .item-level-1').forEach(function (li) {
            var anchor = li.querySelector('a.link-level-1');
            if (!anchor) return;

            var submenu = li.querySelector('.level-2');
            if (!submenu) return;

            function showSub() {
                if (window.innerWidth < 992) return;
                var rect = li.getBoundingClientRect();
                submenu.style.position = 'fixed';
                submenu.style.left = rect.left + 'px';
                submenu.style.top = (rect.bottom) + 'px';
                submenu.style.display = 'block';
                submenu.style.zIndex = '99999';
            }

            function hideSub() {
                if (window.innerWidth < 992) return;
                submenu.style.display = 'none';
                submenu.style.position = '';
                submenu.style.left = '';
                submenu.style.top = '';
                submenu.style.zIndex = '';
            }

            li.addEventListener('mouseenter', showSub);
            li.addEventListener('mouseleave', hideSub);

            anchor.addEventListener('click', function (e) {
                if (window.innerWidth < 992) return;
                var href = anchor.getAttribute('href');
                if (href === '#' || href === '') {
                    e.preventDefault();
                    if (submenu.style.display === 'block') hideSub(); else showSub();
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setup);
    } else {
        setup();
    }
})();
</script>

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
                    <a class="mail" href="mailto:support@rynova.com">support@rynova.com</a>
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
