<?= view('components/header', ['title' => $title ?? 'Service - Rynova Technologies Ltd', 'currentPage' => 'services']) ?>

<!-- :: Breadcrumb Header -->
<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="banner">
                    <h1><?= esc($service['title']) ?></h1>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li><a href="/services">Services</a></li>
                        <li><i class="fas fa-angle-right"></i></li>
                        <li><?= esc($service['title']) ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- :: Service Details -->
<section class="services py-100-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="single-services-content-box">
                    <h2><?= esc($service['title']) ?></h2>
                    <p><?= esc($service['overview']) ?></p>

                    <div class="single-services-img-box">
                        <img class="img-fluid" src="<?= esc($service['image']) ?>" alt="<?= esc($service['title']) ?>">
                    </div>

                    <h3>What We Offer</h3>
                    <ul class="core-services">
                        <?php foreach ($service['features'] as $feature): ?>
                        <li><?= esc($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <h3 class="last">Our Deliverables</h3>
                    <ul class="core-services">
                        <?php foreach ($service['deliverables'] as $deliverable): ?>
                        <li><?= esc($deliverable) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="about-btn mt-4">
                        <a class="btn-1 btn-3" href="/contact">Request A Quote</a>
                        <a class="btn-1 btn-2 ml-30" href="/services">All Services</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="widget">
                    <div class="widget-title">
                        <h3>Our Services</h3>
                    </div>
                    <ul class="single-services-list">
                        <?php foreach ($services as $item): ?>
                        <li class="<?= $item['slug'] === $service['slug'] ? 'active' : '' ?>">
                            <a href="/services/<?= esc($item['slug']) ?>">
                                <?= esc($item['title']) ?>
                                <i class="fas fa-angle-right"></i>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="widget">
                    <div class="widget-title">
                        <h3>Need Help?</h3>
                    </div>
                    <p>Talk to our team about your project requirements and get a tailored solution for your business.</p>
                    <a class="btn-1 btn-3 w-100 text-center" href="/contact">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
