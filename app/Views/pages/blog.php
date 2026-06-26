<?= view('components/header', ['title' => $title ?? 'Blog - GateData', 'currentPage' => 'blog']) ?>

<!-- :: Breadcrumb Header -->
<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner">
                    <h1>Our Blog</h1>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li>Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Blog -->
<section class="blog py-100-70">
    <div class="container">
        <div class="sec-title">
            <div class="row">
                <div class="col-lg-5">
                    <h2>Read All News</h2>
                    <h3>Recent Articles</h3>
                </div>
                <div class="col-lg-5 d-flex align-items-center">
                    <p class="sec-explain">GateData Are A IT Solutions & Technology Services Provider Institutions.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="blog-item">
                    <div class="img-box">
                        <a class="open-post" href="#">
                            <img class="img-fluid" src="/assets/images/blog/01_blog.jpg" alt="Blog">
                        </a>
                        <span class="blog-date">25<br>Jan</span>
                    </div>
                    <div class="text-box">
                        <ul class="blog-tags">
                            <li><a href="#">Data Center</a></li>
                        </ul>
                        <a class="title-blog" href="#">
                            <h5>Benefits of Data Center Consolidation</h5>
                        </a>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusm tempor incididunt ut labore et dolore magna aliqua...</p>
                        <a class="link" href="#">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="blog-item">
                    <div class="img-box">
                        <a class="open-post" href="#">
                            <img class="img-fluid" src="/assets/images/blog/02_blog.jpg" alt="Blog">
                        </a>
                        <span class="blog-date">20<br>May</span>
                    </div>
                    <div class="text-box">
                        <ul class="blog-tags">
                            <li><a href="#">Managed Services</a></li>
                        </ul>
                        <a class="title-blog" href="#">
                            <h5>The 2021 Investment Adviser Adaptation</h5>
                        </a>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusm tempor incididunt ut labore et dolore magna aliqua...</p>
                        <a class="link" href="#">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="blog-item">
                    <div class="img-box">
                        <a class="open-post" href="#">
                            <img class="img-fluid" src="/assets/images/blog/03_blog.jpg" alt="Blog">
                        </a>
                        <span class="blog-date">15<br>May</span>
                    </div>
                    <div class="text-box">
                        <ul class="blog-tags">
                            <li><a href="#">Managed Services</a></li>
                        </ul>
                        <a class="title-blog" href="#">
                            <h5>Promising prospects for MSPs</h5>
                        </a>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusm tempor incididunt ut labore et dolore magna aliqua...</p>
                        <a class="link" href="#">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
