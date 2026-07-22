<?= view('components/header', ['title' => $title ?? 'Contact Us - Rynova', 'currentPage' => 'contact']) ?>

<?php $success = session()->getFlashdata('success'); ?>

<section class="contact-hero-modern" id="page">
	<div class="contact-hero-orb orb-one" aria-hidden="true"></div>
	<div class="contact-hero-orb orb-two" aria-hidden="true"></div>
	<div class="container">
		<div class="contact-hero-grid">
			<div class="contact-hero-copy">
				<span class="contact-kicker">Contact Rynova</span>
				<h1>Talk to a team that can design, ship, and support your next technology initiative.</h1>
				<p class="lead">Whether you need software delivery, infrastructure modernization, cybersecurity support, or managed services, we will help you define the right next step and respond with clarity.</p>
				<div class="contact-hero-actions">
					<a class="btn contact-btn-primary" href="#contact-form-card">Start Your Request</a>
					<a class="btn contact-btn-secondary" href="mailto:support@rynova.com">Email Support</a>
				</div>
				<div class="contact-trust-grid">
					<div class="trust-item">
						<strong>24 hrs</strong>
						<span>Target response window for new enquiries</span>
					</div>
					<div class="trust-item">
						<strong>End-to-end</strong>
						<span>Coverage from planning through managed support</span>
					</div>
					<div class="trust-item">
						<strong>Uganda-based</strong>
						<span>Local presence with enterprise delivery mindset</span>
					</div>
				</div>
			</div>
			<div class="contact-hero-panel">
				<div class="hero-panel-topline">Best for teams that need practical answers fast</div>
				<h3>Share your priorities and we will route you to the right specialists.</h3>
				<ul class="contact-panel-list">
					<li>Custom software platforms and internal systems</li>
					<li>Cloud, networking, and resilient infrastructure planning</li>
					<li>Cybersecurity, surveillance, and access control programmes</li>
					<li>Ongoing technical support and managed service delivery</li>
				</ul>
				<div class="hero-panel-footnote">Prefer direct contact? Call or email and we will connect you with the relevant team.</div>
			</div>
		</div>
	</div>
</section>

<section class="contact-main-section">
	<div class="container">
		<div class="contact-main-grid">
			<div class="contact-form-wrap">
				<div class="contact-form-card" id="contact-form-card">
					<div class="section-intro">
						<span class="contact-kicker dark">Send a Message</span>
						<h2>Tell us what you are working on.</h2>
						<p>Provide a few details about your project, environment, or support need. We will follow up with the right next step.</p>
					</div>

					<?php if ($success): ?>
						<div class="contact-alert success"><?= esc($success) ?></div>
					<?php endif; ?>

					<?php if (isset($validation)): ?>
						<div class="contact-alert error">
							<?= $validation->listErrors() ?>
						</div>
					<?php endif; ?>

					<form id="contactForm" method="post" action="/contact" novalidate>
						<?= csrf_field() ?>
						<div class="form-grid">
							<div class="form-field">
								<label for="name">Full Name</label>
								<input type="text" class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>" required>
								<div class="invalid-feedback">Please enter your name.</div>
							</div>
							<div class="form-field">
								<label for="email">Work Email</label>
								<input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email')) ?>" required>
								<div class="invalid-feedback">Please enter a valid email address.</div>
							</div>
						</div>
						<div class="form-field">
							<label for="subject">Subject</label>
							<input type="text" class="form-control" id="subject" name="subject" value="<?= esc(old('subject')) ?>" placeholder="Example: Infrastructure upgrade, product build, ongoing support">
						</div>
						<div class="form-field">
							<label for="message">Project or Support Details</label>
							<textarea class="form-control" id="message" name="message" rows="6" required placeholder="Briefly describe your goals, systems, timeline, or challenge."><?= esc(old('message')) ?></textarea>
							<div class="invalid-feedback">Please enter a message.</div>
						</div>
						<div class="contact-form-footer">
							<button type="submit" class="btn contact-btn-primary">Submit Enquiry</button>
							<p class="contact-form-note">By contacting us, you are asking Rynova to respond about your enquiry and service needs.</p>
						</div>
					</form>
				</div>
			</div>
			<div class="contact-side-stack">
				<div class="contact-side-card primary">
					<span class="contact-kicker dark">Direct Contact</span>
					<h3>Reach us through the channel that suits your team.</h3>
					<div class="contact-detail-list">
						<a class="detail-item" href="tel:00201212843661">
							<span class="detail-icon"><i class="fas fa-phone-alt"></i></span>
							<span>
								<strong>Call</strong>
								<small>+(002) 0121-2843-661</small>
							</span>
						</a>
						<a class="detail-item" href="tel:00201029134630">
							<span class="detail-icon"><i class="fas fa-headset"></i></span>
							<span>
								<strong>Support Line</strong>
								<small>+(002) 0102-9134-630</small>
							</span>
						</a>
						<a class="detail-item" href="mailto:support@rynova.com">
							<span class="detail-icon"><i class="fas fa-envelope"></i></span>
							<span>
								<strong>Email</strong>
								<small>support@rynova.com</small>
							</span>
						</a>
						<div class="detail-item static">
							<span class="detail-icon"><i class="fas fa-map-marker-alt"></i></span>
							<span>
								<strong>Location</strong>
								<small>Kampala, Uganda</small>
							</span>
						</div>
					</div>
				</div>

				<div class="contact-side-card slim">
					<h4>What happens next</h4>
					<div class="process-list">
						<div>
							<strong>1. Review</strong>
							<p>We assess your enquiry and identify the right delivery or support path.</p>
						</div>
						<div>
							<strong>2. Response</strong>
							<p>A team member follows up to clarify scope, urgency, and constraints.</p>
						</div>
						<div>
							<strong>3. Next Step</strong>
							<p>We recommend a practical call, workshop, or technical review based on fit.</p>
						</div>
					</div>
				</div>

				<div class="contact-side-card footprint">
					<span class="contact-kicker dark">Service Focus</span>
					<h4>Built for serious operating environments.</h4>
					<div class="focus-tags">
						<span>Business Systems</span>
						<span>Infrastructure</span>
						<span>Security</span>
						<span>Managed Support</span>
						<span>Cloud Delivery</span>
						<span>Enterprise Modernization</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<style>
:root{
	--contact-ink:#081a35;
	--contact-copy:#53627c;
	--contact-soft:#f4f8ff;
	--contact-line:rgba(8,26,53,0.08);
	--contact-accent:#0a1e7d;
	--contact-accent-2:#012150;
	--contact-glow:rgba(66, 133, 244, 0.28);
	--contact-shadow:0 30px 80px rgba(8, 26, 53, 0.16);
	--contact-radius:28px;
}

.contact-hero-modern{
	position:relative;
	overflow:hidden;
	padding:120px 0 88px;
	background:
		linear-gradient(145deg, rgb(10 30 125), rgb(1 33 80)),
		radial-gradient(circle at top right, rgba(255,255,255,0.12), transparent 30%);
	color:#fff;
}

.contact-hero-modern .container,
.contact-main-section .container{
	position:relative;
	z-index:1;
}

.contact-hero-orb{
	position:absolute;
	border-radius:50%;
	filter:blur(10px);
	opacity:.9;
	pointer-events:none;
}

.contact-hero-orb.orb-one{
	width:360px;
	height:360px;
	top:-90px;
	right:-60px;
	background:radial-gradient(circle, rgba(126, 178, 255, 0.34), rgba(126, 178, 255, 0));
}

.contact-hero-orb.orb-two{
	width:280px;
	height:280px;
	left:-100px;
	bottom:-120px;
	background:radial-gradient(circle, rgba(0, 217, 255, 0.16), rgba(0, 217, 255, 0));
}

.contact-hero-grid{
	display:grid;
	grid-template-columns:minmax(0, 1.15fr) minmax(320px, .85fr);
	gap:36px;
	align-items:center;
}

.contact-kicker{
	display:inline-flex;
	align-items:center;
	gap:10px;
	padding:8px 14px;
	margin-bottom:20px;
	border-radius:999px;
	border:1px solid rgba(255,255,255,0.18);
	background:rgba(255,255,255,0.12);
	font-size:12px;
	font-weight:700;
	letter-spacing:.14em;
	text-transform:uppercase;
}

.contact-kicker.dark{
	color:var(--contact-accent);
	background:rgba(10,30,125,0.08);
	border-color:rgba(10,30,125,0.10);
}

.contact-hero-copy h1{
	font-size:clamp(38px, 5vw, 64px);
	line-height:1.04;
	margin-bottom:18px;
	max-width:11ch;
	color:#fff;
}

.contact-hero-copy .lead{
	max-width:680px;
	margin-bottom:30px;
	font-size:18px;
	line-height:1.75;
	color:rgba(255,255,255,0.82);
}

.contact-hero-actions{
	display:flex;
	gap:14px;
	flex-wrap:wrap;
	margin-bottom:34px;
}

.contact-btn-primary,
.contact-btn-secondary{
	display:inline-flex;
	align-items:center;
	justify-content:center;
	padding:14px 22px;
	border-radius:999px;
	font-weight:700;
	text-decoration:none;
	transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease;
}

.contact-btn-primary{
	color:#fff;
	background:linear-gradient(135deg, #3d7bff, #1ac7ff);
	box-shadow:0 20px 40px rgba(15, 82, 186, 0.28);
}

.contact-btn-secondary{
	color:#fff;
	background:rgba(255,255,255,0.08);
	border:1px solid rgba(255,255,255,0.18);
	box-shadow:inset 0 1px 0 rgba(255,255,255,0.12);
}

.contact-btn-primary:hover,
.contact-btn-secondary:hover{
	transform:translateY(-2px);
	color:#fff;
}

.contact-trust-grid{
	display:grid;
	grid-template-columns:repeat(3, minmax(0, 1fr));
	gap:14px;
}

.trust-item,
.contact-hero-panel{
	position:relative;
	overflow:hidden;
	border:1px solid rgba(255,255,255,0.14);
	border-radius:28px;
	background:rgba(255,255,255,0.09);
	backdrop-filter:blur(16px) saturate(150%);
	-webkit-backdrop-filter:blur(16px) saturate(150%);
	box-shadow:0 24px 60px rgba(0, 18, 46, 0.24), inset 0 1px 0 rgba(255,255,255,0.14);
}

.trust-item{
	padding:18px;
}

.trust-item strong{
	display:block;
	margin-bottom:8px;
	font-size:20px;
	line-height:1.1;
	color:#fff;
}

.trust-item span{
	display:block;
	font-size:13px;
	line-height:1.6;
	color:rgba(255,255,255,0.78);
}

.contact-hero-panel{
	padding:30px;
	background:linear-gradient(145deg, rgb(10 30 125), rgb(1 33 80));
}

.hero-panel-topline{
	margin-bottom:14px;
	font-size:12px;
	font-weight:700;
	letter-spacing:.16em;
	text-transform:uppercase;
	color:rgba(255,255,255,0.72);
}

.contact-hero-panel h3{
	margin-bottom:18px;
	font-size:28px;
	line-height:1.2;
	color:#fff;
}

.contact-panel-list{
	margin:0;
	padding:0;
	list-style:none;
	display:grid;
	gap:14px;
}

.contact-panel-list li{
	position:relative;
	padding-left:22px;
	font-size:15px;
	line-height:1.7;
	color:rgba(255,255,255,0.84);
}

.contact-panel-list li::before{
	content:"";
	position:absolute;
	left:0;
	top:10px;
	width:8px;
	height:8px;
	border-radius:50%;
	background:linear-gradient(135deg, #76a7ff, #78f0ff);
	box-shadow:0 0 0 6px rgba(118,167,255,0.08);
}

.hero-panel-footnote{
	margin-top:22px;
	padding-top:18px;
	border-top:1px solid rgba(255,255,255,0.12);
	font-size:14px;
	line-height:1.6;
	color:rgba(255,255,255,0.74);
}

.contact-main-section{
	padding:86px 0 110px;
	background:
		radial-gradient(circle at top left, rgba(61, 123, 255, 0.08), transparent 30%),
		linear-gradient(180deg, #f8fbff 0%, #f2f7ff 100%);
}

.contact-main-grid{
	display:grid;
	grid-template-columns:minmax(0, 1.2fr) minmax(300px, .8fr);
	gap:30px;
	align-items:start;
}

.contact-form-card,
.contact-side-card{
	background:#fff;
	border:1px solid var(--contact-line);
	border-radius:var(--contact-radius);
	box-shadow:var(--contact-shadow);
}

.contact-form-card{
	padding:34px;
}

.section-intro h2{
	margin-bottom:12px;
	font-size:34px;
	line-height:1.12;
	color:var(--contact-ink);
}

.section-intro p,
.contact-form-note,
.process-list p,
.focus-tags span,
.detail-item small{
	color:var(--contact-copy);
}

.contact-alert{
	margin:18px 0 24px;
	padding:14px 16px;
	border-radius:18px;
	font-size:14px;
	line-height:1.6;
}

.contact-alert.success{
	background:#ecfff3;
	border:1px solid rgba(36, 157, 85, 0.18);
	color:#0c6b34;
}

.contact-alert.error{
	background:#fff5f5;
	border:1px solid rgba(209, 58, 58, 0.15);
	color:#8a1f1f;
}

.contact-alert ul{
	margin:0;
	padding-left:18px;
}

.form-grid{
	display:grid;
	grid-template-columns:repeat(2, minmax(0, 1fr));
	gap:18px;
}

.form-field{
	margin-bottom:18px;
}

.form-field label{
	display:block;
	margin-bottom:10px;
	font-size:14px;
	font-weight:700;
	color:var(--contact-ink);
}

.contact-form-card .form-control{
	height:auto;
	padding:15px 18px;
	border:1px solid rgba(8,26,53,0.12);
	border-radius:18px;
	background:#f9fbff;
	color:var(--contact-ink);
	box-shadow:none;
	transition:border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
}

.contact-form-card textarea.form-control{
	min-height:170px;
	resize:vertical;
}

.contact-form-card .form-control:focus{
	border-color:rgba(10,30,125,0.36);
	background:#fff;
	box-shadow:0 0 0 4px rgba(61, 123, 255, 0.12);
}

.contact-form-card .invalid-feedback{
	font-size:13px;
	margin-top:8px;
}

.contact-form-footer{
	display:flex;
	align-items:center;
	justify-content:space-between;
	gap:18px;
	padding-top:10px;
}

.contact-form-note{
	margin:0;
	max-width:380px;
	font-size:13px;
	line-height:1.7;
}

.contact-side-stack{
	display:grid;
	gap:22px;
}

.contact-side-card{
	padding:28px;
}

.contact-side-card.primary{
	background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
}

.contact-side-card h3,
.contact-side-card h4,
.detail-item strong{
	color:var(--contact-ink);
}

.contact-detail-list{
	display:grid;
	gap:14px;
	margin-top:20px;
}

.detail-item{
	display:flex;
	gap:16px;
	align-items:center;
	padding:16px 18px;
	border-radius:20px;
	background:var(--contact-soft);
	border:1px solid rgba(8,26,53,0.06);
	text-decoration:none;
	transition:transform .2s ease, border-color .2s ease, box-shadow .2s ease;
}

.detail-item:hover{
	transform:translateY(-2px);
	border-color:rgba(61,123,255,0.18);
	box-shadow:0 18px 30px rgba(8,26,53,0.08);
	text-decoration:none;
}

.detail-item.static:hover{
	transform:none;
	box-shadow:none;
	border-color:rgba(8,26,53,0.06);
}

.detail-icon{
	display:inline-flex;
	align-items:center;
	justify-content:center;
	width:52px;
	height:52px;
	border-radius:16px;
	background:linear-gradient(135deg, rgba(10,30,125,0.10), rgba(26,199,255,0.14));
	color:var(--contact-accent);
	font-size:18px;
	flex:0 0 auto;
}

.detail-item span small{
	display:block;
	margin-top:2px;
	font-size:14px;
	line-height:1.5;
}

.process-list{
	display:grid;
	gap:18px;
	margin-top:10px;
}

.process-list strong{
	display:block;
	margin-bottom:6px;
	font-size:15px;
	letter-spacing:.02em;
	color:var(--contact-accent);
}

.process-list p{
	margin:0;
	font-size:14px;
	line-height:1.7;
}

.focus-tags{
	display:flex;
	gap:10px;
	flex-wrap:wrap;
	margin-top:18px;
}

.focus-tags span{
	display:inline-flex;
	align-items:center;
	padding:10px 14px;
	border-radius:999px;
	background:var(--contact-soft);
	border:1px solid rgba(8,26,53,0.06);
	font-size:13px;
	font-weight:600;
}

@media (max-width: 991.98px){
	.contact-hero-modern{
		padding:104px 0 72px;
	}

	.contact-hero-grid,
	.contact-main-grid{
		grid-template-columns:1fr;
	}

	.contact-hero-copy h1{
		max-width:none;
	}

	.contact-trust-grid{
		grid-template-columns:1fr;
	}
}

@media (max-width: 767.98px){
	.contact-hero-modern{
		padding:92px 0 58px;
	}

	.contact-form-card,
	.contact-side-card,
	.contact-hero-panel{
		padding:24px;
	}

	.contact-hero-copy .lead{
		font-size:16px;
	}

	.form-grid{
		grid-template-columns:1fr;
		gap:0;
	}

	.contact-form-footer,
	.contact-hero-actions{
		flex-direction:column;
		align-items:stretch;
	}

	.contact-btn-primary,
	.contact-btn-secondary{
		width:100%;
	}

	.contact-form-note{
		max-width:none;
	}
}
</style>

<script>
// Client-side validation before handing off to the controller
(function(){
  const form = document.getElementById('contactForm');
  if (!form) return;
  form.addEventListener('submit', function(e){
	let valid = true;
	['name','email','message'].forEach(id => {
	  const el = document.getElementById(id);
	  if (!el) return;
	  const needsEmailCheck = id === 'email';
	  const value = el.value.trim();
	  const emailValid = !needsEmailCheck || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
	  if (!value || !emailValid) {
		el.classList.add('is-invalid');
		valid = false;
	  } else {
		el.classList.remove('is-invalid');
	  }
	});
	if (!valid) {
		e.preventDefault();
	}
  });
})();
</script>

<?= view('components/footer') ?>
