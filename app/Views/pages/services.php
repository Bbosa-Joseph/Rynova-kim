<?= view('components/header', ['title' => $title ?? 'Services - GateData', 'currentPage' => 'services']) ?>

<!-- :: Breadcrumb Header -->
<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner">
                    <h1>Our Services</h1>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li>Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Services -->
<section class="services py-100-70">
    <div class="container">
        <div class="sec-title">
            <div class="row">
                <div class="col-lg-5">
                    <h2>Technology & IT Services</h2>
                    <h3>GateData Named Best Cloud Services Provider</h3>
                </div>
                <div class="col-lg-5 d-flex align-items-center">
                    <p class="sec-explain">GateData Are A IT Solutions & Technology Services Provider Institutions.</p>
                </div>
            </div>
        </div>
        <div class="services-carousel owl-carousel owl-theme">
            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-computing"></i>
                <div class="content-box">
                    <h4>Web, Mobile and Custom Applications</h4>
                    <p>Designing and building modern web, mobile and bespoke applications tailored to your business needs.</p>
                    <ul class="core-services">
                        <li>Web App Development (Laravel, CI4, React)</li>
                        <li>Native & Cross-platform Mobile Apps</li>
                        <li>Custom Integrations & APIs</li>
                        <li>UX/UI and Product Design</li>
                    </ul>
                    <a class="more" href="/services/web-mobile-custom-applications">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-cloud"></i>
                <div class="content-box">
                    <h4>Cloud, Hosting and DevOps</h4>
                    <p>Secure, scalable cloud and hosting solutions with automated DevOps practices for reliability.</p>
                    <ul class="core-services">
                        <li>Cloud Migration & Architecture</li>
                        <li>Managed Hosting & Backup</li>
                        <li>CI/CD Pipelines & Automation</li>
                        <li>Monitoring & SRE Services</li>
                    </ul>
                    <a class="more" href="/services/cloud-hosting-devops">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-processing"></i>
                <div class="content-box">
                    <h4>Software Systems and SaaS Platforms</h4>
                    <p>Enterprise software and SaaS platforms built for performance, multi-tenancy and scale.</p>
                    <ul class="core-services">
                        <li>SaaS Architecture & Multi-tenant Design</li>
                        <li>Platform Engineering & APIs</li>
                        <li>Billing, Subscriptions & Analytics</li>
                        <li>Compliance & Data Protection</li>
                    </ul>
                    <a class="more" href="/services/software-systems-saas-platforms">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-network-1"></i>
                <div class="content-box">
                    <h4>ICT Infrastructure and Networking</h4>
                    <p>Design, deploy and maintain resilient ICT infrastructure for offices and data centers.</p>
                    <ul class="core-services">
                        <li>Network Design & Implementation</li>
                        <li>Wi-Fi, Switching & Routing</li>
                        <li>Data Center Cabling & Rack Build</li>
                        <li>Infrastructure Audits & Optimization</li>
                    </ul>
                    <a class="more" href="/services/ict-infrastructure-networking">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-security"></i>
                <div class="content-box">
                    <h4>CCTV and Smart Security Systems</h4>
                    <p>Advanced video surveillance and smart security solutions to protect people and assets.</p>
                    <ul class="core-services">
                        <li>IP CCTV & Analytics</li>
                        <li>Access Control & Intrusion</li>
                        <li>Integrated Alarm & Monitoring</li>
                        <li>Maintenance & Remote Monitoring</li>
                    </ul>
                    <a class="more" href="/services/cctv-smart-security">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-logistics"></i>
                <div class="content-box">
                    <h4>Technology Procurement and Supply</h4>
                    <p>Trusted sourcing and procurement of IT equipment, licenses and enterprise solutions.</p>
                    <ul class="core-services">
                        <li>Procurement Advisory</li>
                        <li>Vendor Management</li>
                        <li>Hardware & Software Supply</li>
                        <li>Warranty & After-sales Support</li>
                    </ul>
                    <a class="more" href="/services/technology-procurement-and-supply">Learn More</a>
                </div>
            </div>

            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-training"></i>
                <div class="content-box">
                    <h4>Training and Managed Support</h4>
                    <p>Ongoing managed IT support and practical training to empower your teams.</p>
                    <ul class="core-services">
                        <li>Managed Support & Helpdesk</li>
                        <li>Technical & Leadership Training</li>
                        <li>On-site & Remote Support</li>
                        <li>Service Level Agreements (SLAs)</li>
                    </ul>
                    <a class="more" href="/services/training-and-managed-support">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Statistic -->
<div class="statistic">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-3">
                <div class="statistic-item">
                    <i class="icon-user"></i>
                    <div class="content">
                        <div class="counter statistic-counter">3.998</div>
                        <div class="counter-name">Happy Clients</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="statistic-item">
                    <i class="icon-development"></i>
                    <div class="content">
                        <div class="counter statistic-counter">4.112</div>
                        <div class="counter-name">companies</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="statistic-item">
                    <i class="icon-network-1"></i>
                    <div class="content">
                        <div class="counter statistic-counter">2.978</div>
                        <div class="counter-name">Countries worldwide</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="statistic-item">
                    <i class="icon-pie-chart"></i>
                    <div class="content">
                        <div class="counter statistic-counter">4.457</div>
                        <div class="counter-name">Project Done</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('components/footer') ?>
