<?= view('components/header', ['title' => $title ?? 'About Us - GateData', 'currentPage' => 'about']) ?>

<!-- :: Breadcrumb Header -->
<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner">
                    <h1>About Us</h1>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: About Us -->
<section class="about-us py-100" id="start">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 d-flex align-items-center justify-content-between">
                <div class="about-img-box">
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/about/01_about.jpg" alt="About">
                    </div>
                    <div class="about-project">
                        <i class="icon-about-project icon-folder"></i>
                        <div class="counter project-counter">4.457</div>
                        <h5>project done</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center justify-content-between">
                <div class="about-text-box">
                    <div class="sec-title">
                        <h2>Innovative IT Solution & Technology</h2>
                        <h3>We design, deploy, migrate & manage results driven</h3>
                        <p class="sec-explain">GateData Are A IT Solutions & Technology Services Provider Institutions.</p>
                    </div>
                    <div class="about-core">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="about-core-item">
                                    <i class="icon-item icon-technical-support"></i>
                                    <div class="content-box">
                                        <h4>Warranty<br>Management</h4>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry simply.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="about-core-item">
                                    <i class="icon-item icon-filter"></i>
                                    <div class="content-box">
                                        <h4>Quality<br>control system</h4>
                                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry simply.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="about-btn">
                        <a class="btn-1 btn-3" href="/about">More About Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Team -->
<section class="team py-100-70">
    <div class="container">
        <div class="sec-title">
            <div class="row">
                <div class="col-lg-5">
                    <h2>Leadership</h2>
                    <h3>Meet Our Team</h3>
                </div>
                <div class="col-lg-5 d-flex align-items-center">
                    <p class="sec-explain">GateData Are A IT Solutions & Technology Services Provider Institutions.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="team-box">
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/team/02_team.jpg" alt="Team">
                        <div class="img-box-hover">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-box text-center">
                        <h5>Mohamed said</h5>
                        <span>Director Of IT</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="team-box">
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/team/01_team.jpg" alt="Team">
                        <div class="img-box-hover">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-box text-center">
                        <h5>Anwar Ramadan</h5>
                        <span>President & CEO</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="team-box">
                    <div class="img-box">
                        <img class="img-fluid" src="/assets/images/team/03_team.jpg" alt="Team">
                        <div class="img-box-hover">
                            <ul>
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-box text-center">
                        <h5>Sana El-Shamy</h5>
                        <span>Director Of Managed Services</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
