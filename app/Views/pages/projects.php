<?= view('components/header', ['title' => $title ?? 'Projects - GateData', 'currentPage' => 'projects']) ?>

<!-- :: Breadcrumb Header -->
<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner">
                    <h1>Our Projects</h1>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li>Projects</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Works -->
<section class="works py-100-70">
    <div class="container">
        <div class="sec-title">
            <div class="row">
                <div class="col-lg-5">
                    <h2>Feature's Gallery</h2>
                    <h3>Some Of Our Work</h3>
                </div>
                <div class="col-lg-5 d-flex align-items-center">
                    <p class="sec-explain">GateData Are A IT Solutions & Technology Services Provider Institutions.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/01_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">IT Technology</a></div>
                            <h4><a href="#">Product Engineering</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/02_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">Design</a></div>
                            <h4><a href="#">Virtual Reality</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/03_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">Managed Services</a></div>
                            <h4><a href="#">Analysis of Security</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/04_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">Idea</a></div>
                            <h4><a href="#">Product Design</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/05_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">Development</a></div>
                            <h4><a href="#">Research Now</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="work-item">
                    <span></span>
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/work/06_work.jpg" alt="Work">
                    </div>
                    <div class="hover-box">
                        <div class="text-box">
                            <div class="tags"><a href="#">IT Services</a></div>
                            <h4><a href="#">Growth Strategies</a></h4>
                        </div>
                    </div>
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
