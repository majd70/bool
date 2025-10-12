<?php
/**
 * Custom Front Page Template for Day's Aluminum Products
 *
 * This template displays the custom homepage for Day's Aluminum Products
 * with simplified navigation and custom content layout.
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

<style>
/* Custom styles for Day's Aluminum Products homepage */
.days-aluminum-homepage {
	background: #f8f9fa;
	min-height: 100vh;
}

.hero-section {
	background: linear-gradient(135deg, #2c5aa0 0%, #1e3a8a 100%);
	color: white;
	padding: 80px 0;
	text-align: center;
	position: relative;
	overflow: hidden;
}

.hero-section::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: url('<?php echo home_url(); ?>/pool1.jpg') center/cover;
	opacity: 0.2;
	z-index: 1;
}

.hero-content {
	position: relative;
	z-index: 2;
	max-width: 1200px;
	margin: 0 auto;
	padding: 0 20px;
}

.hero-title {
	font-size: 3.5rem;
	font-weight: 700;
	margin-bottom: 20px;
	line-height: 1.2;
	text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-tagline {
	font-size: 1.5rem;
	margin-bottom: 30px;
	font-weight: 300;
	color: #e3f2fd;
}

.hero-intro {
	font-size: 1.1rem;
	line-height: 1.6;
	max-width: 800px;
	margin: 0 auto 40px;
	color: #f0f8ff;
}

.content-section {
	padding: 60px 0;
	max-width: 1200px;
	margin: 0 auto;
	padding-left: 20px;
	padding-right: 20px;
}

.section-title {
	font-size: 2.5rem;
	color: #1e3a8a;
	margin-bottom: 30px;
	text-align: center;
	font-weight: 600;
}

.services-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 30px;
	margin-bottom: 40px;
}

.service-item {
	background: white;
	padding: 30px;
	border-radius: 10px;
	box-shadow: 0 5px 15px rgba(0,0,0,0.1);
	border-left: 4px solid #2c5aa0;
	transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-item:hover {
	transform: translateY(-5px);
	box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.service-item h3 {
	color: #1e3a8a;
	font-size: 1.3rem;
	margin-bottom: 15px;
	font-weight: 600;
}

.service-item p {
	color: #555;
	line-height: 1.6;
	margin: 0;
}

.why-choose-section {
	background: white;
	padding: 60px 0;
}

.features-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 30px;
	margin-top: 40px;
}

.feature-item {
	text-align: center;
	padding: 20px;
}

.feature-item h4 {
	color: #1e3a8a;
	font-size: 1.2rem;
	margin-bottom: 15px;
	font-weight: 600;
}

.feature-item p {
	color: #666;
	line-height: 1.5;
}

.cta-section {
	background: linear-gradient(135deg, #1e3a8a 0%, #2c5aa0 100%);
	color: white;
	padding: 80px 0;
	text-align: center;
}

.cta-title {
	font-size: 2.5rem;
	margin-bottom: 20px;
	font-weight: 600;
}

.cta-text {
	font-size: 1.2rem;
	margin-bottom: 30px;
	max-width: 600px;
	margin-left: auto;
	margin-right: auto;
}

.contact-info {
	display: flex;
	justify-content: center;
	gap: 40px;
	flex-wrap: wrap;
	margin-top: 30px;
}

.contact-item {
	background: rgba(255,255,255,0.1);
	padding: 20px 30px;
	border-radius: 10px;
	backdrop-filter: blur(10px);
}

.contact-item h4 {
	margin-bottom: 10px;
	font-size: 1.1rem;
}

.phone-number {
	font-size: 1.8rem;
	font-weight: 700;
	color: #ffd700;
	text-decoration: none;
	display: block;
	margin-bottom: 10px;
}

.phone-number:hover {
	color: #ffed4e;
}

.website-link {
	color: #e3f2fd;
	text-decoration: none;
	font-size: 1.1rem;
}

.website-link:hover {
	color: white;
	text-decoration: underline;
}

.pool-image {
	max-width: 100%;
	height: auto;
	border-radius: 10px;
	box-shadow: 0 10px 30px rgba(0,0,0,0.2);
	margin: 40px auto;
	display: block;
}

/* Responsive Design */
@media (max-width: 768px) {
	.hero-title {
		font-size: 2.5rem;
	}

	.hero-tagline {
		font-size: 1.2rem;
	}

	.hero-intro {
		font-size: 1rem;
	}

	.section-title {
		font-size: 2rem;
	}

	.cta-title {
		font-size: 2rem;
	}

	.contact-info {
		flex-direction: column;
		gap: 20px;
	}

	.services-grid {
		grid-template-columns: 1fr;
	}

	.features-grid {
		grid-template-columns: 1fr;
	}

	.content-section {
		padding: 40px 0;
		padding-left: 15px;
		padding-right: 15px;
	}

	.hero-section {
		padding: 60px 0;
	}


}

@media (max-width: 480px) {
	.hero-title {
		font-size: 2rem;
	}

	.phone-number {
		font-size: 1.5rem;
	}

	.service-item {
		padding: 20px;
	}
}

/* Hide default Astra navigation for this page */
.home .main-header-bar-navigation,
.home .main-header-bar,
.home .main-header-bar-wrap,
.home #masthead {
	display: none !important;
}

/* Hide the default site content wrapper padding */
.home .ast-container {
	padding: 0;
}

.home #content {
	margin-top: 0;
	padding-top: 0;
}

.home .site-content {
	padding-top: 0;
}



/* Additional visual enhancements */
.service-item::before {
	content: '✓';
	position: absolute;
	top: 20px;
	right: 20px;
	background: #2c5aa0;
	color: white;
	width: 30px;
	height: 30px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: bold;
	font-size: 14px;
}

.service-item {
	position: relative;
}

.feature-item::before {
	content: '★';
	color: #ffd700;
	font-size: 2rem;
	display: block;
	margin-bottom: 15px;
}

/* Smooth scrolling */
html {
	scroll-behavior: smooth;
}

/* Loading animation */
.days-aluminum-homepage {
	animation: fadeIn 0.8s ease-in;
}

@keyframes fadeIn {
	from { opacity: 0; transform: translateY(20px); }
	to { opacity: 1; transform: translateY(0); }
}

/* License Section Styling */
.license-section {
	background: #f8f9fa;
	padding: 30px 0;
	border-top: 1px solid #e9ecef;
}

.license-info {
	text-align: center;
}

.license-number {
	font-size: 1rem;
	color: #6c757d;
	margin: 0;
	font-weight: 500;
	letter-spacing: 0.5px;
}
</style>

<div class="days-aluminum-homepage">
	<!-- Hero Section -->
	<section class="hero-section">
		<div class="hero-content">
			<h1 class="hero-title">Day's Aluminum Products</h1>
			<h2 class="hero-tagline">Pool Screen Repair & Rescreening in Brevard County & the Space Coast</h2>
			<p class="hero-tagline" style="font-size: 1.3rem; color: #ffd700; font-weight: 500;">Restore Your Screened Areas — Fast, Professional, Local</p>
			<p class="hero-intro">
				Serving Melbourne, Indian Harbour Beach, Satellite Beach, Indialantic, Melbourne Beach, Palm Bay, Titusville, Vero Beach — and all across Brevard County and the Space Coast — Day's Aluminum Products specializes in pool screen repairs, rescreening, and aluminum trim work.
			</p>
			<p class="hero-intro">
				We do not build new enclosures or act as a general contractor. We focus purely on repair and restoration so your existing screens and aluminum features look and function like new.
			</p>
		</div>
	</section>

	<!-- Pool Image -->
	<div class="content-section">
		<img src="<?php echo home_url(); ?>/pool1.jpg" alt="Pool Screen Repair" class="pool-image">
	</div>

	<!-- Services Section -->
	<section class="content-section">
		<h2 class="section-title">What We Do</h2>
		<div class="services-grid">
			<div class="service-item">
				<h3>Pool Cage & Screen Repairs</h3>
				<p>Patch, fix tears, replace damaged panels, re-tension mesh to restore your pool enclosure to perfect condition.</p>
			</div>
			<div class="service-item">
				<h3>Full Rescreening / Screen Replacement</h3>
				<p>Remove old screening and reinstall new mesh for a completely refreshed look and improved functionality.</p>
			</div>
			<div class="service-item">
				<h3>Infills, Kickplates & Doors Repair</h3>
				<p>Restore or replace damaged infill panels, kickplates, and screen doors to maintain structural integrity.</p>
			</div>
			<div class="service-item">
				<h3>Soffit, Fascia & Gutter Repair</h3>
				<p>Work on aluminum soffits, fascia, and gutters (repair only, no full replacements) to keep your exterior looking great.</p>
			</div>
			<div class="service-item">
				<h3>Free Estimates</h3>
				<p>No-obligation quotes, same-day when possible. We'll assess your needs and provide transparent pricing.</p>
			</div>
			<div class="service-item">
				<h3>"No Job Too Small"</h3>
				<p>Whether it's a single screen panel or multiple repairs across your pool cage, we handle projects of all sizes.</p>
			</div>
		</div>
	</section>

	<!-- Pool Image 2 -->
	<div class="content-section">
		<img src="<?php echo home_url(); ?>/pool2.jpg" alt="Aluminum Screen Work" class="pool-image">
	</div>

	<!-- Why Choose Us Section -->
	<section class="why-choose-section">
		<div class="content-section">
			<h2 class="section-title">Why Choose Day's Aluminum Products</h2>
			<div class="features-grid">
				<div class="feature-item">
					<h4>Local, Family-Owned</h4>
					<p>Deep roots in Melbourne & the Space Coast with a commitment to our community.</p>
				</div>
				<div class="feature-item">
					<h4>Trusted Across the Region</h4>
					<p>Serving Indian Harbour Beach, Satellite Beach, Titusville, Palm Bay, Vero Beach, Indialantic, Melbourne Beach.</p>
				</div>
				<div class="feature-item">
					<h4>Specialized Expertise</h4>
					<p>Skilled technicians who specialize only in repair and rescreening — that's our focus and our strength.</p>
				</div>
				<div class="feature-item">
					<h4>Professional Service</h4>
					<p>Transparent pricing, professional service, and prompt response to get your screens back in shape quickly.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Call to Action Section -->
	<section class="cta-section">
		<div class="content-section">
			<h2 class="cta-title">Ready to Get Your Screens Back in Shape?</h2>
			<p class="cta-text">
				Call us today for your free estimate. No obligation. We serve your area across Brevard & the Space Coast.
			</p>
			<div class="contact-info">
				<div class="contact-item">
					<h4>Call Now</h4>
					<a href="tel:321-821-8685" class="phone-number">321-821-8685</a>
					<p>Free estimates available</p>
				</div>
				<div class="contact-item">
					<h4>Visit Our Website</h4>
					<a href="http://www.daysaluminumproducts.com" class="website-link" target="_blank">www.daysaluminumproducts.com</a>
					<p>Learn more about our services</p>
				</div>
			</div>
			<p style="margin-top: 40px; font-size: 1.1rem; font-style: italic;">
				Let us restore your screens — the right repair, the right price, the right team.
			</p>
		</div>
	</section>

	<!-- License Information Section -->
	<section class="license-section">
		<div class="content-section">
			<div class="license-info">
				<p class="license-number">License #BTR-010652-2025</p>
			</div>
		</div>
	</section>
</div>

<?php get_footer(); ?>
