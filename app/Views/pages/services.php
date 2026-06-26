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
                <i class="icon-services-item icon-big-data-3"></i>
                <div class="content-box">
                    <h4>Workplace Technology</h4>
                    <p>The workplace of the future empowering your people.</p>
                    <ul class="core-services">
                        <li>Smart Office</li>
                        <li>Digital User Experience</li>
                        <li>Network, WiFi & IoT</li>
                        <li>Audio-Visual Solutions</li>
                    </ul>
                    <a class="more" href="#">Learn More</a>
                </div>
            </div>
            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-big-data"></i>
                <div class="content-box">
                    <h4>Data Center Solutions</h4>
                    <p>Leverage design and build infrastructure experts.</p>
                    <ul class="core-services">
                        <li>Expansion & Consolidations</li>
                        <li>Design & Build</li>
                        <li>Revit Design Services</li>
                        <li>Hot/Cold Aisle Containment</li>
                    </ul>
                    <a class="more" href="#">Learn More</a>
                </div>
            </div>
            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-computing"></i>
                <div class="content-box">
                    <h4>Migrations & Cloud</h4>
                    <p>We take you from complexity to confidence</p>
                    <ul class="core-services">
                        <li>Asset Inventory & Validation</li>
                        <li>Project Management</li>
                        <li>Application Assessment</li>
                        <li>Consolidation Strategy</li>
                    </ul>
                    <a class="more" href="#">Learn More</a>
                </div>
            </div>
            <div class="services-item">
                <span></span>
                <i class="icon-services-item icon-processing"></i>
                <div class="content-box">
                    <h4>Managed Services</h4>
                    <p>Innovative, fully-managed IT and cyber advisory solutions</p>
                    <ul class="core-services">
                        <li>Managed Platform</li>
                        <li>Private and Public Iaas</li>
                        <li>Service Desk & NOC</li>
                        <li>Cybersecurity</li>
                    </ul>
                    <a class="more" href="#">Learn More</a>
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
