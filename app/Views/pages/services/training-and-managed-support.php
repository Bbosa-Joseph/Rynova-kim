<?= view('components/header', ['title' => $title ?? 'Training and Managed Support', 'currentPage' => 'services']) ?>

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

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/07_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>Training & Managed Support</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Training & Support</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Training, Managed Support and Helpdesk</h2>
            <p class="lead">Practical training and reliable managed support so your teams can operate technology confidently and securely.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h6 class="mt-2">Training</h6>
                    <p class="small text-muted">Hands-on courses for admin and support teams.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-tools"></i>
                    <h6 class="mt-2">Managed Support</h6>
                    <p class="small text-muted">SLA-driven operations and helpdesk services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-file-alt"></i>
                    <h6 class="mt-2">Runbooks</h6>
                    <p class="small text-muted">Operational playbooks and incident procedures.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Offerings</h4>
                <ul>
                    <li><a href="#technical-training">On-site and remote technical training</a></li>
                    <li><a href="#operational-runbooks">Operational runbooks and workshops</a></li>
                    <li><a href="#managed-support-plans">Managed support plans and SLA-backed helpdesk</a></li>
                    <li><a href="#patch-management">Patch management and proactive maintenance</a></li>
                </ul>

                <p>We provide structured training programs and long-term support contracts tailored to your organisation's needs, improving resilience and reducing downtime.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="technical-training">
                        <h6>Technical training</h6>
                        <p>Hands-on courses covering systems, networking, security and cloud platforms for operational teams and administrators.</p>
                    </section>

                    <section id="operational-runbooks">
                        <h6>Operational runbooks</h6>
                        <p>Create playbooks and runbooks to ensure consistent incident response, maintenance and handover procedures.</p>
                    </section>

                    <section id="managed-support-plans">
                        <h6>Managed support plans</h6>
                        <p>Tiered support levels, remote helpdesk and on-site response options to meet your SLA requirements.</p>
                    </section>

                    <section id="patch-management">
                        <h6>Patch management</h6>
                        <p>Scheduled patching, testing and verification processes to keep systems secure and compliant.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Enquire About Support</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Support options</h5>
                    <ul>
                        <li>Break/fix and preventative maintenance</li>
                        <li>Tiered SLAs and escalation</li>
                        <li>Training certificates and materials</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
