<?= view('components/header', ['title' => $title ?? 'ICT Infrastructure and Networking', 'currentPage' => 'services']) ?>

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

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/04_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>ICT Infrastructure & Networking</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Infrastructure</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Reliable ICT Infrastructure & Networking</h2>
            <p class="lead">We design and implement robust networks, Wi‑Fi, data centre infrastructure and telephony systems that keep your operations running.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-network-wired"></i>
                    <h6 class="mt-2">Network Design</h6>
                    <p class="small text-muted">Structured, secure LAN/WAN solutions.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-server"></i>
                    <h6 class="mt-2">Server Infrastructure</h6>
                    <p class="small text-muted">Racks, storage and data centre services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-headset"></i>
                    <h6 class="mt-2">Managed Services</h6>
                    <p class="small text-muted">Monitoring, maintenance and SLAs.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Services</h4>
                <ul>
                    <li><a href="#network-architecture">Network architecture, switching and routing</a></li>
                    <li><a href="#enterprise-wifi">Enterprise Wi‑Fi design and deployment</a></li>
                    <li><a href="#server-rack-installations">Server & rack installations, cabling and power</a></li>
                    <li><a href="#infra-assessments">Infrastructure assessments and optimisation</a></li>
                </ul>

                <p>We partner with leading hardware vendors to deliver cost-effective, resilient infrastructure and provide on-going maintenance and monitoring.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="network-architecture">
                        <h6>Network architecture</h6>
                        <p>Design and implementation of enterprise-grade switching, routing and border security for corporate networks.</p>
                    </section>

                    <section id="enterprise-wifi">
                        <h6>Enterprise Wi‑Fi</h6>
                        <p>Site surveys, controller-based Wi‑Fi, and roaming solutions that provide secure wireless access at scale.</p>
                    </section>

                    <section id="server-rack-installations">
                        <h6>Server & rack installations</h6>
                        <p>Rack design, power provisioning, cable management and equipment installation for data centres and server rooms.</p>
                    </section>

                    <section id="infra-assessments">
                        <h6>Infrastructure assessments</h6>
                        <p>Audits and optimisation recommendations to reduce cost, increase reliability and improve capacity planning.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Request a Site Survey</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Our approach</h5>
                    <ul>
                        <li>Standards-based designs</li>
                        <li>Capacity planning and redundancy</li>
                        <li>Proactive maintenance contracts</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
