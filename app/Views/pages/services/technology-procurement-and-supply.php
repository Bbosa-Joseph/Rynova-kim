<?= view('components/header', ['title' => $title ?? 'Technology Procurement and Supply', 'currentPage' => 'services']) ?>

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

<section class="breadcrumb-header" id="page" style="background-image: url(/assets/images/header/06_header.jpg)">
    <div class="overlay"></div>
    <div class="container">
        <div class="banner">
            <h1>Technology Procurement & Supply</h1>
            <ul>
                <li><a href="/">Home</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li><a href="/services">Services</a></li>
                <li><i class="fas fa-angle-right"></i></li>
                <li>Procurement</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-space py-70">
    <div class="container">
        <div class="section-heading service-page">
            <h2>Technology Procurement and Supply</h2>
            <p class="lead">We source and deliver trusted hardware, software licences and services with transparent procurement and vendor management.</p>
        </div>

        <div class="service-features row mb-4">
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-search"></i>
                    <h6 class="mt-2">Advisory</h6>
                    <p class="small text-muted">Procurement strategy and specification services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-truck"></i>
                    <h6 class="mt-2">Logistics</h6>
                    <p class="small text-muted">Warehousing, shipping and local delivery.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature text-center p-3">
                    <i class="fas fa-handshake"></i>
                    <h6 class="mt-2">Vendor Management</h6>
                    <p class="small text-muted">Negotiation and warranty coordination.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <h4>Services</h4>
                <ul>
                    <li><a href="#procurement-advisory">Procurement advisory and specifications</a></li>
                    <li><a href="#supplier-sourcing">Supplier sourcing and tender management</a></li>
                    <li><a href="#bulk-supply">Bulk hardware and software supply</a></li>
                    <li><a href="#warranty-logistics">Warranty management and logistics</a></li>
                </ul>

                <p>We combine vendor relationships with independent advice to ensure you get the right products at competitive prices, and we manage delivery and onboarding.</p>

                <div class="service-subcategories mt-4">
                    <h5>Subcategories</h5>
                    <section id="procurement-advisory">
                        <h6>Procurement advisory</h6>
                        <p>Specification writing and total-cost-of-ownership analysis to ensure purchased solutions meet long-term needs.</p>
                    </section>

                    <section id="supplier-sourcing">
                        <h6>Supplier sourcing</h6>
                        <p>Manage vendor engagement, tendering and evaluation to secure competitive offers and compliance.</p>
                    </section>

                    <section id="bulk-supply">
                        <h6>Bulk supply</h6>
                        <p>Procure enterprise hardware and software at scale with consolidated logistics and deployment services.</p>
                    </section>

                    <section id="warranty-logistics">
                        <h6>Warranty & logistics</h6>
                        <p>Coordinate warranties, returns and local logistics to reduce downtime and simplify asset management.</p>
                    </section>
                </div>

                <a class="home-btn home-btn-primary" href="/contact">Request a Quote</a>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5>Procurement advantages</h5>
                    <ul>
                        <li>Reduced procurement risk</li>
                        <li>Consolidated vendor management</li>
                        <li>Local warehousing and logistics</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('components/footer') ?>
