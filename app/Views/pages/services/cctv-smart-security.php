<?= view('components/header', ['title' => $title ?? 'CCTV and Smart Security Systems', 'currentPage' => 'services']) ?>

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

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/05_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>CCTV & Smart Security Systems</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Security</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Video Surveillance and Smart Security</h2>
            <p class="lead">Protection for people, premises and critical assets using modern IP CCTV, analytics and integrated access control systems.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-video"></i>
                    <h6 class="mt-2">Surveillance</h6>
                    <p class="small text-muted">Reliable camera systems with intelligent storage.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-robot"></i>
                    <h6 class="mt-2">Analytics</h6>
                    <p class="small text-muted">AI-assisted detection and alerting.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-door-closed"></i>
                    <h6 class="mt-2">Access Control</h6>
                    <p class="small text-muted">Integrated entry systems and biometrics.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Offerings</h4>
                <ul>
                    <li><a href="#ip-cctv-design">IP CCTV design and installation</a></li>
                    <li><a href="#ai-video-analytics">AI-assisted video analytics</a></li>
                    <li><a href="#access-control">Access control, doors and intercoms</a></li>
                    <li><a href="#central-monitoring">Centralised monitoring and maintenance</a></li>
                </ul>

                <p>We tailor security designs to your risk profile and integrate with existing systems for efficient management and response.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="ip-cctv-design">
                        <h6>IP CCTV design & installation</h6>
                        <p>Professional camera selection, coverage planning and neat installation for reliable video capture.</p>
                    </section>

                    <section id="ai-video-analytics">
                        <h6>AI-assisted video analytics</h6>
                        <p>Object detection, people counting and behavioural analytics to provide actionable insights from video streams.</p>
                    </section>

                    <section id="access-control">
                        <h6>Access control</h6>
                        <p>Electronic access solutions, biometrics and intercom integrations to secure buildings and sensitive areas.</p>
                    </section>

                    <section id="central-monitoring">
                        <h6>Centralised monitoring</h6>
                        <p>Remote monitoring, alarm handling and preventative maintenance to keep your security systems operational.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Request a Security Assessment</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Why Rynova</h5>
                    <ul>
                        <li>Certified installers</li>
                        <li>Local support and maintenance</li>
                        <li>Scalable solutions for any site size</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
