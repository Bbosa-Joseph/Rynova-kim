<?= view('components/header', ['title' => $title ?? 'Web, Mobile and Custom Applications', 'currentPage' => 'services']) ?>

<style>
/* Polished service styles (scoped) */
.service-page .section-heading h2 { font-size: clamp(1.8rem, 2.6vw, 2.6rem); margin-bottom: .6rem; }
.service-page .lead { color: #475569; font-size: 1.05rem; }
.service-features .feature { border-radius: 12px; padding: 18px; background: #fff; box-shadow: 0 10px 30px rgba(15,23,42,0.06); }
.service-features .feature i { font-size: 28px; color: #0d6efd; margin-bottom: 8px; }
.service-aside .card { border-radius: 12px; box-shadow: 0 12px 30px rgba(15,23,42,0.06); }
.home-btn-primary { padding: 14px 22px; border-radius: 12px; }
.service-subcategories h5 { margin-top: 1.5rem; font-weight:700; }
</style>

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/01_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>Web, Mobile & Custom Applications</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Web & Mobile</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Custom Software, Web and Mobile Applications</h2>
            <p class="lead">We design, build and maintain high-quality digital products — from customer-facing websites and mobile apps to mission-critical backend systems.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-lightbulb"></i>
                    <h6 class="mt-2">Product Discovery</h6>
                    <p class="small text-muted">Workshops to align vision, roadmap and MVP.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-code"></i>
                    <h6 class="mt-2">Robust Engineering</h6>
                    <p class="small text-muted">API-first, test-driven development practices.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-users-cog"></i>
                    <h6 class="mt-2">Product Support</h6>
                    <p class="small text-muted">Maintenance, monitoring and product ops.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>What we do</h4>
                <p>Our team delivers end-to-end product development: discovery and UX, architecture, secure development, testing and long-term support. We focus on pragmatic engineering that reduces time-to-market while keeping costs predictable.</p>

                <h4>Core offerings</h4>
                <ul>
                    <li><a href="#discovery-product-workshops">Discovery & product workshops</a></li>
                    <li><a href="#api-first-web-applications">API-first web applications</a></li>
                    <li><a href="#native-cross-platform-apps">Native iOS/Android and cross-platform apps</a></li>
                    <li><a href="#integrations-3rd-party">Integrations with 3rd-party systems and payment providers</a></li>
                    <li><a href="#qa-automated-testing">QA, automated testing and CI/CD</a></li>
                </ul>

                <h4>Outcomes</h4>
                <p>Customers gain faster delivery, resilient platforms, and measurable business value such as improved customer experience, automation of manual work, and new digital revenue streams.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="discovery-product-workshops">
                        <h6>Discovery & product workshops</h6>
                        <p>We run focused workshops to define product scope, identify user journeys and prioritise MVP features so development starts with clear goals.</p>
                    </section>

                    <section id="api-first-web-applications">
                        <h6>API-first web applications</h6>
                        <p>Designing RESTful and GraphQL APIs that power web frontends and mobile clients with secure authentication and versioning strategies.</p>
                    </section>

                    <section id="native-cross-platform-apps">
                        <h6>Native & cross-platform apps</h6>
                        <p>We build performant native iOS/Android apps and cross-platform solutions depending on product needs.</p>
                    </section>

                    <section id="integrations-3rd-party">
                        <h6>Integrations & payments</h6>
                        <p>Payment gateways, external APIs and enterprise integrations with robust error handling, retries and observability.</p>
                    </section>

                    <section id="qa-automated-testing">
                        <h6>QA, automated testing and CI/CD</h6>
                        <p>Automated test suites, continuous integration and deployment pipelines to keep releases safe and predictable.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Get Started</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Why choose us</h5>
                    <ul>
                        <li>Senior engineers and product designers</li>
                        <li>Security and performance best practices</li>
                        <li>Local support with international delivery standards</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
