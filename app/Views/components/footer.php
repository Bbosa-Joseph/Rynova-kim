<!-- :: Newsletter -->
<div class="newsletter">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                    <div class="sec-title">
                    <h2>newsletter</h2>
                    <h3>Be the first to know!</h3>
                </div>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-5 d-flex align-items-center justify-content-between">
                <form>
                    <input type="email" name="email" placeholder="Enter Your Email Address!" required>
                    <button class="email-btn submit" type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- :: Footer -->

<style>
/* Footer background and overlay (scoped) */
.footer.bg-img {
    position: relative;
    background-color: #001f4d; /* solid dark blue base */
    background-image: radial-gradient(50% 50% at 50% 50%, #001f4d 0%, rgba(12,81,150,0) 100%), 
                                        url('/assets/images/globe.png');
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center right;
    color: #ffffff; /* switch text to white for contrast */
    padding-top: 3.5rem;
    padding-bottom: 2.5rem;
    overflow: hidden;
    animation: rotateGlobe 60s linear infinite;
}

@keyframes rotateGlobe {
    from { background-position: 100% 50%; }
    to   { background-position: 0% 50%; }
}

.footer .copyright {
    background: rgba(255, 255, 255, 0.05); /* subtle transparent overlay */
    color: rgba(255, 255, 255, 0.85);       /* slightly stronger text for readability */
    padding: 1rem 0;
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.footer .copyright a {
    color: rgba(255, 255, 255, 0.9);
}

.footer .copyright a:hover {
    color: #ffffff; /* full white on hover */
}

/* Improve contrast for footer links and paragraphs */
.footer p,
.footer a,
.footer .links li a {
    color: rgba(255,255,255,0.95);
    text-shadow: 0 1px 2px rgba(0,0,0,0.6);
}

/* Mobile: make background image fit and reduce motion */
@media (max-width: 767.98px) {
    .footer.bg-img {
        background-size: cover; /* fill the screen on mobile */
        background-position: center center;
        background-attachment: scroll;
        padding-top: 2rem;
        padding-bottom: 2rem;
        animation: none; /* disable background animation on mobile for performance */
    }

    .footer .logo img {
        max-width: 160px;
        height: auto;
    }

    .footer .logo p {
        font-size: 14px;
        line-height: 1.4;
    }
}

/* Reduce spacing and equalize column heights */
.footer .container {
    max-width: 1140px;
}

/* Make footer full-bleed on homepage to match hero background
   and prevent it appearing centered with gutters on left/right. */
main.home-modern + footer.footer,
.home-modern + .footer {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    box-sizing: border-box;
}

/* Allow the inner container to span full width on homepage
   while keeping the default max-width on other pages. */
main.home-modern + footer.footer .container,
.home-modern + .footer .container {
    max-width: 100% !important;
    padding-left: 0;
    padding-right: 0;
}
.footer .row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem; /* reduce horizontal gap between columns */
    align-items: stretch; /* make columns equal height */
}
.footer .row > [class*="col-"] {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding-bottom: 0.5rem;
}
.footer .logo {
    margin-bottom: 0.5rem;
}
.footer .links {
    padding-left: 0;
    list-style: none;
    margin: 0;
}
.footer .links li {
    margin: 0.25rem 0; /* tighter list spacing */
}
.footer .logo p {
    margin-bottom: 0.5rem;
}
.footer .copyright ul {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
    margin: 0.5rem 0 0 0;
    padding: 0;
}



</style>

<footer class="footer bg-img">

    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-6">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="logo">
                            <img class="img-fluid" src="/assets/images/logo/Rynova logo.png" alt="Rynova Technologies logo">
                            <p>Rynova Technologies Ltd provides IT solutions, cloud services, and software consulting for businesses and institutions.</p>
                            <ul>
                                <li><a href="#" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a></li>
                                <li><a href="#" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="#" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                <li><a href="#" aria-label="Dribbble"><i class="fab fa-dribbble" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>Quick Link</h4>
                </div>
                <ul class="links">
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/projects">Projects</a></li>
                    <li><a href="/blog">News & Media</a></li>
                    <li><a href="/contact">Contacts</a></li>
                </ul>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-2">
                <div class="footer-title">
                    <h4>IT Services</h4>
                </div>
                <ul class="links">
                    <li><a href="/services">Our Services</a></li>
                    <li><a href="#">Managed Services</a></li>
                    <li><a href="#">Cloud Solutions</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <p>© 2026 Rynova Technologies Ltd — Proudly built by <a href="#">Joseph</a></p>
            <!-- <ul>
                <li><a href="#">Terms & Conditions</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Sitemap</a></li>
            </ul> -->
        </div>
    </div>

</footer>

<!-- :: Scroll Up -->
<div class="scroll-up">
    <a class="move-section" href="#page">
        <i class="fas fa-long-arrow-alt-up"></i>
    </a>
</div>
<!-- Background rotation is handled by CSS `@keyframes rotateGlobe` for desktop. JS rotator removed to avoid conflicts. -->

<!-- :: JavaScript Files -->
<script src="/assets/js/jquery-3.6.0.min.js"></script>
<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/owl.carousel.min.js"></script>
<script src="/assets/js/lity.min.js"></script>
<script src="/assets/js/jquery.nice-select.min.js"></script>
<script src="/assets/js/jquery.waypoints.min.js"></script>
<script src="/assets/js/jquery.counterup.min.js"></script>
<script src="/assets/js/jquery.magnific-popup.min.js"></script>
<script src="/assets/js/main.js"></script>

</body>
</html>
