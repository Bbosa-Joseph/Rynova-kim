<?= view('components/header', ['title' => $title ?? 'Cloud, Hosting and DevOps', 'currentPage' => 'services']) ?>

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

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/02_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>Cloud, Hosting & DevOps</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Cloud & DevOps</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Cloud Architecture, Managed Hosting and DevOps</h2>
            <p class="lead">We help organisations adopt cloud-native practices, run secure hosting, and automate delivery pipelines for consistent, reliable releases.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-cloud"></i>
                    <h6 class="mt-2">Cloud Migration</h6>
                    <p class="small text-muted">Assessments and structured migration paths.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-cogs"></i>
                    <h6 class="mt-2">Automation</h6>
                    <p class="small text-muted">CI/CD, IaC and automated deployments.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-shield-alt"></i>
                    <h6 class="mt-2">Resilience</h6>
                    <p class="small text-muted">Backups, DR and observability for reliability.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Services</h4>
                <ul>
                    <li><a href="#cloud-readiness-migration">Cloud readiness assessment and migration</a></li>
                    <li><a href="#managed-hosting-backups">Managed hosting with backups and DR</a></li>
                    <li><a href="#infrastructure-as-code">Infrastructure as Code (Terraform, Ansible)</a></li>
                    <li><a href="#cicd-containers">CI/CD pipelines, containerisation and orchestration</a></li>
                    <li><a href="#observability-monitoring">Observability: monitoring, logging and alerts</a></li>
                </ul>

                <h4>Benefits</h4>
                <p>Reduce operational risk, improve uptime, and accelerate releases while optimising costs through right-sized infrastructure and automation.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="cloud-readiness-migration">
                        <h6>Cloud readiness & migration</h6>
                        <p>Assess applications and infrastructure, plan lift-and-shift or refactor migrations with minimal disruption.</p>
                    </section>

                    <section id="managed-hosting-backups">
                        <h6>Managed hosting & DR</h6>
                        <p>Provisioned hosting with regular backups, recovery plans and SLA-backed support to keep services available.</p>
                    </section>

                    <section id="infrastructure-as-code">
                        <h6>Infrastructure as Code</h6>
                        <p>Automate provisioning using Terraform and configuration management to enable repeatable, versioned infrastructure.</p>
                    </section>

                    <section id="cicd-containers">
                        <h6>CI/CD & containers</h6>
                        <p>Build pipelines, container images and orchestration strategies to enable fast, safe deployments.</p>
                    </section>

                    <section id="observability-monitoring">
                        <h6>Observability</h6>
                        <p>Centralised monitoring, logging and alerting so teams can detect and resolve issues quickly.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Talk to an Architect</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Typical outcomes</h5>
                    <ul>
                        <li>Predictable deployments with rollbacks</li>
                        <li>Improved system resilience and recovery</li>
                        <li>Lower operational overhead</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
