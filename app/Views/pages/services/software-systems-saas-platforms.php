<?= view('components/header', ['title' => $title ?? 'Software Systems and SaaS Platforms', 'currentPage' => 'services']) ?>

<style>
/* Scoped styles to polish service detail pages */
.service-page .section-heading h2 { font-size: clamp(1.8rem, 2.6vw, 2.6rem); margin-bottom: .6rem; }
.service-page .lead { color: #475569; font-size: 1.05rem; }
.service-features .feature { border-radius: 12px; padding: 18px; background: #fff; box-shadow: 0 10px 30px rgba(15,23,42,0.06); }
.service-features .feature i { font-size: 28px; color: #0d6efd; margin-bottom: 8px; }
.service-aside .card { border-radius: 12px; box-shadow: 0 12px 30px rgba(15,23,42,0.06); }
.home-btn-primary { padding: 14px 22px; border-radius: 12px; }
.service-subcategories h5 { margin-top: 1.5rem; font-weight:700; }
</style>

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/03_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>Software Systems & SaaS Platforms</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>SaaS & Platforms</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Enterprise Software and SaaS Development</h2>
            <p class="lead">We build secure, scalable platforms and SaaS products designed for multi-tenant efficiency and operational stability.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-server"></i>
                    <h6 class="mt-2">Scalable Architecture</h6>
                    <p class="small text-muted">Designs that grow with your users and data.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-lock"></i>
                    <h6 class="mt-2">Security & Compliance</h6>
                    <p class="small text-muted">Built-in controls and encryption for peace of mind.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-rocket"></i>
                    <h6 class="mt-2">Fast Time-to-Market</h6>
                    <p class="small text-muted">Product-focused delivery with predictable releases.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Capabilities</h4>
                <ul>
                    <li><a href="#multi-tenant-architecture">Multi-tenant SaaS architecture</a></li>
                    <li><a href="#high-availability-caching">High-availability services and caching</a></li>
                    <li><a href="#billing-subscriptions">Billing, metering and subscription management</a></li>
                    <li><a href="#analytics-reporting">Analytics, dashboards and reporting</a></li>
                </ul>

                <h4>Security & Compliance</h4>
                <p>We embed security into the platform lifecycle, including secure coding, encryption, and privacy controls suitable for regulated industries.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="multi-tenant-architecture">
                        <h6>Multi-tenant architecture</h6>
                        <p>Design patterns for tenant isolation, data partitioning and cost-effective resource sharing across customers.</p>
                    </section>

                    <section id="high-availability-caching">
                        <h6>High-availability & caching</h6>
                        <p>Implement caches, CDNs and redundancy to deliver low-latency experiences at scale.</p>
                    </section>

                    <section id="billing-subscriptions">
                        <h6>Billing & subscriptions</h6>
                        <p>Subscription models, metering and integration with payment providers for recurring revenue management.</p>
                    </section>

                    <section id="analytics-reporting">
                        <h6>Analytics & reporting</h6>
                        <p>Dashboards and metrics to help you measure adoption, performance and business KPIs.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Discuss Your Platform</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Platform engineering</h5>
                    <ul>
                        <li>Automated scaling and resilience</li>
                        <li>Service-oriented design</li>
                        <li>Operational runbooks & playbooks</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
