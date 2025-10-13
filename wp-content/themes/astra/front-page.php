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
/* Ultra Fancy Custom styles for Day's Aluminum Products homepage */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap');

* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}

.days-aluminum-homepage {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	min-height: 100vh;
	font-family: 'Inter', sans-serif;
	overflow-x: hidden;
	position: relative;
}

/* Animated Background Particles */
.days-aluminum-homepage::before {
	content: '';
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background:
		radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
		radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
		radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
	animation: particleFloat 20s ease-in-out infinite;
	z-index: -1;
}

@keyframes particleFloat {
	0%, 100% { transform: translateY(0px) rotate(0deg); }
	33% { transform: translateY(-30px) rotate(120deg); }
	66% { transform: translateY(30px) rotate(240deg); }
}

.hero-section {
	background: linear-gradient(135deg,
		rgba(44, 90, 160, 0.95) 0%,
		rgba(30, 58, 138, 0.95) 50%,
		rgba(79, 70, 229, 0.95) 100%);
	color: white;
	padding: 120px 0;
	text-align: center;
	position: relative;
	overflow: hidden;
	backdrop-filter: blur(10px);
	border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
	filter: blur(1px);
}

/* Floating geometric shapes */
.hero-section::after {
	content: '';
	position: absolute;
	top: 10%;
	left: 10%;
	width: 100px;
	height: 100px;
	background: linear-gradient(45deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
	border-radius: 50%;
	animation: floatShape 15s ease-in-out infinite;
	z-index: 1;
}

@keyframes floatShape {
	0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
	25% { transform: translateY(-50px) translateX(30px) rotate(90deg); }
	50% { transform: translateY(-20px) translateX(-30px) rotate(180deg); }
	75% { transform: translateY(30px) translateX(20px) rotate(270deg); }
}

.hero-content {
	position: relative;
	z-index: 2;
	max-width: 1200px;
	margin: 0 auto;
	padding: 0 20px;
	animation: heroFadeIn 1.5s ease-out;
}

@keyframes heroFadeIn {
	from { opacity: 0; transform: translateY(50px); }
	to { opacity: 1; transform: translateY(0); }
}

.hero-title {
	font-family: 'Poppins', sans-serif;
	font-size: 4.5rem;
	font-weight: 800;
	margin-bottom: 20px;
	line-height: 1.1;
	color: #ffffff;
	text-shadow: 0 10px 30px rgba(0,0,0,0.3);
	animation: titleGlow 3s ease-in-out infinite alternate;
}

@keyframes titleGlow {
	from { filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.3)); }
	to { filter: drop-shadow(0 0 40px rgba(255, 255, 255, 0.6)); }
}

.hero-tagline {
	font-family: 'Poppins', sans-serif;
	font-size: 1.8rem;
	margin-bottom: 30px;
	font-weight: 400;
	color: #e0e7ff;
	text-shadow: 0 5px 15px rgba(0,0,0,0.2);
	animation: slideInLeft 1s ease-out 0.5s both;
}

@keyframes slideInLeft {
	from { opacity: 0; transform: translateX(-50px); }
	to { opacity: 1; transform: translateX(0); }
}

.hero-intro {
	font-size: 1.2rem;
	line-height: 1.8;
	max-width: 800px;
	margin: 0 auto 40px;
	color: #f1f5f9;
	text-shadow: 0 2px 10px rgba(0,0,0,0.2);
	animation: slideInRight 1s ease-out 0.7s both;
}

@keyframes slideInRight {
	from { opacity: 0; transform: translateX(50px); }
	to { opacity: 1; transform: translateX(0); }
}

.content-section {
	padding: 100px 0;
	max-width: 1200px;
	margin: 0 auto;
	padding-left: 20px;
	padding-right: 20px;
	position: relative;
}

.content-section::before {
	content: '';
	position: absolute;
	top: 0;
	left: 50%;
	width: 2px;
	height: 100%;
	background: linear-gradient(to bottom, transparent, rgba(79, 70, 229, 0.3), transparent);
	transform: translateX(-50%);
	z-index: -1;
}

.section-title {
	font-family: 'Poppins', sans-serif;
	font-size: 3.5rem;
	background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #ec4899 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	margin-bottom: 60px;
	text-align: center;
	font-weight: 700;
	position: relative;
	animation: sectionTitleReveal 1s ease-out;
}

@keyframes sectionTitleReveal {
	from { opacity: 0; transform: translateY(30px) scale(0.9); }
	to { opacity: 1; transform: translateY(0) scale(1); }
}

.section-title::after {
	content: '';
	position: absolute;
	bottom: -15px;
	left: 50%;
	width: 100px;
	height: 4px;
	background: linear-gradient(90deg, #4f46e5, #ec4899);
	border-radius: 2px;
	transform: translateX(-50%);
	animation: underlineExpand 1s ease-out 0.5s both;
}

@keyframes underlineExpand {
	from { width: 0; }
	to { width: 100px; }
}

.services-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
	gap: 40px;
	margin-bottom: 60px;
	perspective: 1000px;
}

.service-item {
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
	padding: 40px;
	border-radius: 20px;
	box-shadow:
		0 20px 40px rgba(0,0,0,0.1),
		0 0 0 1px rgba(255, 255, 255, 0.2);
	border: none;
	transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	position: relative;
	overflow: hidden;
	backdrop-filter: blur(10px);
	transform-style: preserve-3d;
}

.service-item::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	height: 4px;
	background: linear-gradient(90deg, #4f46e5, #7c3aed, #ec4899);
	transform: scaleX(0);
	transform-origin: left;
	transition: transform 0.4s ease;
}

.service-item:hover::before {
	transform: scaleX(1);
}

.service-item:hover {
	transform: translateY(-15px) rotateX(5deg);
	box-shadow:
		0 30px 60px rgba(0,0,0,0.15),
		0 0 0 1px rgba(255, 255, 255, 0.3);
}

.service-item h3 {
	font-family: 'Poppins', sans-serif;
	background: linear-gradient(135deg, #1e293b 0%, #4f46e5 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	font-size: 1.5rem;
	margin-bottom: 20px;
	font-weight: 600;
	position: relative;
}

.service-item p {
	color: #475569;
	line-height: 1.7;
	margin: 0;
	font-size: 1.05rem;
	font-weight: 400;
}

.why-choose-section {
	background: linear-gradient(135deg,
		rgba(255, 255, 255, 0.95) 0%,
		rgba(248, 250, 252, 0.95) 100%);
	padding: 120px 0;
	position: relative;
	overflow: hidden;
	backdrop-filter: blur(20px);
}

.why-choose-section::before {
	content: '';
	position: absolute;
	top: -50%;
	left: -50%;
	width: 200%;
	height: 200%;
	background:
		radial-gradient(circle at 30% 70%, rgba(79, 70, 229, 0.05) 0%, transparent 50%),
		radial-gradient(circle at 70% 30%, rgba(236, 72, 153, 0.05) 0%, transparent 50%);
	animation: backgroundShift 20s ease-in-out infinite;
	z-index: -1;
}

@keyframes backgroundShift {
	0%, 100% { transform: rotate(0deg) scale(1); }
	50% { transform: rotate(180deg) scale(1.1); }
}

.features-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 40px;
	margin-top: 60px;
	perspective: 1000px;
}

.feature-item {
	text-align: center;
	padding: 40px 30px;
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
	border-radius: 20px;
	box-shadow:
		0 15px 35px rgba(0,0,0,0.08),
		0 0 0 1px rgba(255, 255, 255, 0.3);
	transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	position: relative;
	overflow: hidden;
	backdrop-filter: blur(10px);
	border: 1px solid rgba(255, 255, 255, 0.2);
}

.feature-item::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
	opacity: 0;
	transition: opacity 0.4s ease;
	z-index: -1;
}

.feature-item:hover::before {
	opacity: 1;
}

.feature-item:hover {
	transform: translateY(-10px) scale(1.02);
	box-shadow:
		0 25px 50px rgba(0,0,0,0.12),
		0 0 0 1px rgba(255, 255, 255, 0.4);
}

.feature-item h4 {
	font-family: 'Poppins', sans-serif;
	background: linear-gradient(135deg, #1e293b 0%, #4f46e5 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	font-size: 1.4rem;
	margin-bottom: 20px;
	font-weight: 600;
	position: relative;
}

.feature-item p {
	color: #64748b;
	line-height: 1.7;
	font-size: 1.05rem;
	font-weight: 400;
}

.cta-section {
	background: linear-gradient(135deg,
		rgba(30, 58, 138, 0.95) 0%,
		rgba(79, 70, 229, 0.95) 50%,
		rgba(236, 72, 153, 0.95) 100%);
	color: white;
	padding: 120px 0;
	text-align: center;
	position: relative;
	overflow: hidden;
	backdrop-filter: blur(20px);
}

.cta-section::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background:
		radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
		radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
	animation: ctaGlow 15s ease-in-out infinite;
	z-index: 1;
}

@keyframes ctaGlow {
	0%, 100% { opacity: 0.5; transform: scale(1); }
	50% { opacity: 1; transform: scale(1.1); }
}

.cta-section .content-section {
	position: relative;
	z-index: 2;
}

.cta-title {
	font-family: 'Poppins', sans-serif;
	font-size: 3.5rem;
	margin-bottom: 30px;
	font-weight: 700;
	text-shadow: 0 10px 30px rgba(0,0,0,0.3);
	background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	animation: ctaTitlePulse 3s ease-in-out infinite;
}

@keyframes ctaTitlePulse {
	0%, 100% { transform: scale(1); }
	50% { transform: scale(1.05); }
}

.cta-text {
	font-size: 1.3rem;
	margin-bottom: 50px;
	max-width: 700px;
	margin-left: auto;
	margin-right: auto;
	line-height: 1.7;
	color: #e2e8f0;
	text-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.contact-info {
	display: flex;
	justify-content: center;
	gap: 50px;
	flex-wrap: wrap;
	margin-top: 50px;
}

.contact-item {
	background: linear-gradient(135deg,
		rgba(255,255,255,0.15) 0%,
		rgba(255,255,255,0.05) 100%);
	padding: 40px 50px;
	border-radius: 20px;
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.2);
	transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	position: relative;
	overflow: hidden;
}

.contact-item::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
	opacity: 0;
	transition: opacity 0.4s ease;
}

.contact-item:hover::before {
	opacity: 1;
}

.contact-item:hover {
	transform: translateY(-10px) scale(1.05);
	box-shadow: 0 20px 40px rgba(0,0,0,0.2);
	border-color: rgba(255, 255, 255, 0.4);
}

.contact-item h4 {
	margin-bottom: 15px;
	font-size: 1.2rem;
	font-family: 'Poppins', sans-serif;
	font-weight: 500;
	color: #f1f5f9;
}

.phone-number {
	font-family: 'Poppins', sans-serif;
	font-size: 2.2rem;
	font-weight: 700;
	color: #fbbf24;
	text-decoration: none;
	display: block;
	margin-bottom: 15px;
	text-shadow: 0 5px 15px rgba(251, 191, 36, 0.3);
	transition: all 0.3s ease;
}

.phone-number:hover {
	color: #fcd34d;
	transform: scale(1.1);
	text-shadow: 0 10px 25px rgba(251, 191, 36, 0.5);
}

.website-link {
	color: #e2e8f0;
	text-decoration: none;
	font-size: 1.2rem;
	font-weight: 500;
	transition: all 0.3s ease;
	position: relative;
}

.website-link::after {
	content: '';
	position: absolute;
	bottom: -5px;
	left: 0;
	width: 0;
	height: 2px;
	background: linear-gradient(90deg, #fbbf24, #f59e0b);
	transition: width 0.3s ease;
}

.website-link:hover::after {
	width: 100%;
}

.website-link:hover {
	color: #fbbf24;
	transform: translateY(-2px);
}

.pool-image {
	max-width: 100%;
	height: auto;
	border-radius: 25px;
	box-shadow:
		0 25px 50px rgba(0,0,0,0.15),
		0 0 0 1px rgba(255, 255, 255, 0.1);
	margin: 60px auto;
	display: block;
	transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	position: relative;
	overflow: hidden;
}

.pool-image:hover {
	transform: scale(1.02) translateY(-10px);
	box-shadow:
		0 35px 70px rgba(0,0,0,0.2),
		0 0 0 1px rgba(255, 255, 255, 0.2);
}

.pool-image-container {
	position: relative;
	margin: 60px auto;
	max-width: 800px;
	overflow: hidden;
	border-radius: 25px;
}

.pool-image-container::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg,
		rgba(79, 70, 229, 0.1) 0%,
		rgba(236, 72, 153, 0.1) 100%);
	opacity: 0;
	transition: opacity 0.4s ease;
	z-index: 1;
	pointer-events: none;
}

.pool-image-container:hover::before {
	opacity: 1;
}

/* Ultra Responsive Design */
@media (max-width: 1024px) {
	.hero-title {
		font-size: 3.5rem;
	}

	.section-title {
		font-size: 3rem;
	}

	.cta-title {
		font-size: 3rem;
	}
}

@media (max-width: 768px) {
	.hero-section {
		padding: 80px 0;
	}

	.hero-title {
		font-size: 2.8rem;
		line-height: 1.2;
	}

	.hero-tagline {
		font-size: 1.4rem;
	}

	.hero-intro {
		font-size: 1.1rem;
	}

	.section-title {
		font-size: 2.5rem;
	}

	.cta-title {
		font-size: 2.5rem;
	}

	.contact-info {
		flex-direction: column;
		gap: 30px;
	}

	.services-grid {
		grid-template-columns: 1fr;
		gap: 30px;
	}

	.features-grid {
		grid-template-columns: 1fr;
		gap: 30px;
	}

	.content-section {
		padding: 60px 0;
		padding-left: 20px;
		padding-right: 20px;
	}

	.why-choose-section {
		padding: 80px 0;
	}

	.cta-section {
		padding: 80px 0;
	}

	.service-item {
		padding: 30px;
	}

	.feature-item {
		padding: 30px 25px;
	}

	.contact-item {
		padding: 30px 40px;
	}
}

@media (max-width: 480px) {
	.hero-section {
		padding: 60px 0;
	}

	.hero-title {
		font-size: 2.2rem;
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

	.phone-number {
		font-size: 1.8rem;
	}

	.service-item {
		padding: 25px;
	}

	.feature-item {
		padding: 25px 20px;
	}

	.contact-item {
		padding: 25px 30px;
	}

	.content-section {
		padding: 40px 0;
		padding-left: 15px;
		padding-right: 15px;
	}

	.why-choose-section {
		padding: 60px 0;
	}

	.cta-section {
		padding: 60px 0;
	}

	.services-grid {
		grid-template-columns: 1fr;
		gap: 25px;
	}

	.features-grid {
		grid-template-columns: 1fr;
		gap: 25px;
	}
}

/* Hide WordPress admin bar and default Astra navigation */
#wpadminbar {
	display: none !important;
}

html {
	margin-top: 0 !important;
}

.home .main-header-bar-navigation,
.home .main-header-bar,
.home .main-header-bar-wrap,
.home #masthead {
	display: none !important;
}

/* Custom Top Bar */
.custom-top-bar {
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	height: 60px;
	background: linear-gradient(135deg,
		rgba(30, 58, 138, 0.95) 0%,
		rgba(79, 70, 229, 0.95) 50%,
		rgba(236, 72, 153, 0.95) 100%);
	backdrop-filter: blur(20px);
	border-bottom: 1px solid rgba(255, 255, 255, 0.1);
	z-index: 1000;
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 0 30px;
	box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
	animation: slideDown 0.8s ease-out;
}

@keyframes slideDown {
	from { transform: translateY(-100%); opacity: 0; }
	to { transform: translateY(0); opacity: 1; }
}

.top-bar-logo {
	display: flex;
	align-items: center;
	gap: 15px;
	color: white;
	text-decoration: none;
	font-family: 'Poppins', sans-serif;
	font-weight: 600;
	font-size: 1.2rem;
	transition: all 0.3s ease;
}

.top-bar-logo:hover {
	transform: scale(1.05);
	color: #fbbf24;
}

.top-bar-logo img {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.top-bar-nav {
	display: flex;
	align-items: center;
	gap: 30px;
}

.top-bar-nav a {
	color: white;
	text-decoration: none;
	font-family: 'Inter', sans-serif;
	font-weight: 500;
	font-size: 0.95rem;
	padding: 8px 16px;
	border-radius: 20px;
	transition: all 0.3s ease;
	position: relative;
	overflow: hidden;
}

.top-bar-nav a::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
	opacity: 0;
	transition: opacity 0.3s ease;
	border-radius: 20px;
}

.top-bar-nav a:hover::before {
	opacity: 1;
}

.top-bar-nav a:hover {
	transform: translateY(-2px);
	color: #fbbf24;
	box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.top-bar-contact {
	display: flex;
	align-items: center;
	gap: 20px;
}

.top-bar-phone {
	color: #fbbf24;
	text-decoration: none;
	font-family: 'Poppins', sans-serif;
	font-weight: 600;
	font-size: 1.1rem;
	padding: 10px 20px;
	background: rgba(255, 255, 255, 0.1);
	border-radius: 25px;
	border: 1px solid rgba(255, 255, 255, 0.2);
	transition: all 0.3s ease;
	backdrop-filter: blur(10px);
}

.top-bar-phone:hover {
	background: rgba(255, 255, 255, 0.2);
	transform: scale(1.05);
	box-shadow: 0 5px 15px rgba(251, 191, 36, 0.3);
}

/* User Info Section with Dropdown */
.top-bar-user {
	display: flex;
	align-items: center;
	gap: 15px;
	margin-left: 20px;
	position: relative;
}

.user-dropdown {
	position: relative;
	display: inline-block;
}

.user-toggle {
	display: flex;
	align-items: center;
	gap: 8px;
	color: white;
	font-family: 'Inter', sans-serif;
	font-weight: 500;
	font-size: 0.95rem;
	padding: 8px 15px;
	background: rgba(255, 255, 255, 0.1);
	border-radius: 20px;
	border: 1px solid rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(10px);
	cursor: pointer;
	transition: all 0.3s ease;
	text-decoration: none;
}

.user-toggle:hover {
	background: rgba(255, 255, 255, 0.15);
	transform: translateY(-1px);
	box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.user-name {
	color: #fbbf24;
	font-weight: 600;
}

.dropdown-arrow {
	font-size: 0.8rem;
	transition: transform 0.3s ease;
	color: #fbbf24;
}

.user-dropdown.active .dropdown-arrow {
	transform: rotate(180deg);
}

.dropdown-menu {
	position: absolute;
	top: 100%;
	right: 0;
	margin-top: 8px;
	background: linear-gradient(135deg,
		rgba(255, 255, 255, 0.95) 0%,
		rgba(248, 250, 252, 0.95) 100%);
	backdrop-filter: blur(20px);
	border-radius: 15px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
	border: 1px solid rgba(255, 255, 255, 0.2);
	min-width: 120px;
	opacity: 0;
	visibility: hidden;
	transform: translateY(-10px) scale(0.95);
	transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	z-index: 1001;
}

.user-dropdown.active .dropdown-menu {
	opacity: 1;
	visibility: visible;
	transform: translateY(0) scale(1);
}

.dropdown-item {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 12px 18px;
	color: #374151;
	text-decoration: none;
	font-family: 'Inter', sans-serif;
	font-weight: 500;
	font-size: 0.9rem;
	transition: all 0.3s ease;
	border-radius: 10px;
	margin: 5px;
}

.dropdown-item:hover {
	background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(236, 72, 153, 0.1));
	color: #4f46e5;
	transform: translateX(5px);
}

.dropdown-item.logout {
	color: #dc2626;
}

.dropdown-item.logout:hover {
	background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(239, 68, 68, 0.1));
	color: #dc2626;
}

.login-btn {
	color: #22c55e;
	text-decoration: none;
	font-family: 'Inter', sans-serif;
	font-weight: 500;
	font-size: 0.9rem;
	padding: 8px 16px;
	background: rgba(34, 197, 94, 0.1);
	border-radius: 20px;
	border: 1px solid rgba(34, 197, 94, 0.3);
	transition: all 0.3s ease;
	backdrop-filter: blur(10px);
}

.login-btn:hover {
	background: rgba(34, 197, 94, 0.2);
	transform: translateY(-2px);
	box-shadow: 0 5px 15px rgba(34, 197, 94, 0.3);
	color: #16a34a;
}

/* Mobile responsive top bar */
@media (max-width: 768px) {
	.custom-top-bar {
		padding: 0 15px;
		height: 50px;
		flex-wrap: wrap;
	}

	.top-bar-nav {
		display: none;
	}

	.top-bar-logo {
		font-size: 1rem;
	}

	.top-bar-phone {
		font-size: 0.9rem;
		padding: 8px 15px;
	}

	.top-bar-user {
		margin-left: 10px;
		gap: 10px;
	}

	.user-toggle {
		font-size: 0.85rem;
		padding: 6px 12px;
	}

	.login-btn {
		font-size: 0.8rem;
		padding: 6px 12px;
	}

	.dropdown-menu {
		min-width: 160px;
		right: -10px;
	}
}

@media (max-width: 480px) {
	.custom-top-bar {
		height: auto;
		min-height: 50px;
		padding: 10px 15px;
	}

	.top-bar-contact {
		flex-direction: column;
		gap: 10px;
		align-items: flex-end;
	}

	.top-bar-user {
		margin-left: 0;
	}

	.dropdown-menu {
		right: 0;
		left: auto;
		min-width: 150px;
	}
}

/* Adjust hero section for top bar */
.hero-section {
	margin-top: 60px;
}

/* Creative Portfolio Gallery */
.portfolio-gallery {
	position: relative;
	padding: 100px 0;
	background: linear-gradient(135deg,
		rgba(15, 23, 42, 0.95) 0%,
		rgba(30, 41, 59, 0.95) 100%);
	overflow: hidden;
}

.portfolio-gallery::before {
	content: '';
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background:
		radial-gradient(circle at 25% 25%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
		radial-gradient(circle at 75% 75%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
	animation: portfolioGlow 20s ease-in-out infinite;
}

@keyframes portfolioGlow {
	0%, 100% { opacity: 0.5; transform: scale(1) rotate(0deg); }
	50% { opacity: 1; transform: scale(1.1) rotate(180deg); }
}

.portfolio-container {
	max-width: 1200px;
	margin: 0 auto;
	padding: 0 20px;
	position: relative;
	z-index: 2;
}

.portfolio-title {
	font-family: 'Poppins', sans-serif;
	font-size: 3.5rem;
	font-weight: 700;
	text-align: center;
	margin-bottom: 60px;
	background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	text-shadow: 0 10px 30px rgba(0,0,0,0.3);
	animation: titleFloat 3s ease-in-out infinite;
}

@keyframes titleFloat {
	0%, 100% { transform: translateY(0px); }
	50% { transform: translateY(-10px); }
}

.portfolio-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 30px;
	perspective: 1000px;
}

.portfolio-item {
	position: relative;
	border-radius: 20px;
	overflow: hidden;
	background: linear-gradient(135deg,
		rgba(255, 255, 255, 0.1) 0%,
		rgba(255, 255, 255, 0.05) 100%);
	backdrop-filter: blur(20px);
	border: 1px solid rgba(255, 255, 255, 0.1);
	transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
	transform-style: preserve-3d;
	animation: slideInUp 0.8s ease-out;
	animation-fill-mode: both;
}

.portfolio-item:nth-child(1) { animation-delay: 0.1s; }
.portfolio-item:nth-child(2) { animation-delay: 0.2s; }
.portfolio-item:nth-child(3) { animation-delay: 0.3s; }
.portfolio-item:nth-child(4) { animation-delay: 0.4s; }

.portfolio-item:hover {
	transform: translateY(-15px) rotateX(5deg) scale(1.02);
	box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
	border-color: rgba(255, 255, 255, 0.2);
}

.portfolio-image {
	width: 100%;
	height: 250px;
	object-fit: cover;
	transition: all 0.4s ease;
	filter: brightness(0.9) contrast(1.1);
}

.portfolio-item:hover .portfolio-image {
	transform: scale(1.1);
	filter: brightness(1) contrast(1.2);
}

.portfolio-overlay {
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: linear-gradient(135deg,
		rgba(79, 70, 229, 0.8) 0%,
		rgba(236, 72, 153, 0.8) 100%);
	opacity: 0;
	transition: all 0.4s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-direction: column;
	text-align: center;
	padding: 20px;
}

.portfolio-item:hover .portfolio-overlay {
	opacity: 1;
}

.portfolio-overlay h3 {
	color: white;
	font-family: 'Poppins', sans-serif;
	font-size: 1.5rem;
	font-weight: 600;
	margin-bottom: 10px;
	transform: translateY(20px);
	transition: transform 0.4s ease 0.1s;
}

.portfolio-item:hover .portfolio-overlay h3 {
	transform: translateY(0);
}

.portfolio-overlay p {
	color: rgba(255, 255, 255, 0.9);
	font-size: 1rem;
	line-height: 1.5;
	transform: translateY(20px);
	transition: transform 0.4s ease 0.2s;
}

.portfolio-item:hover .portfolio-overlay p {
	transform: translateY(0);
}

/* Floating Animation for Portfolio Items */
.portfolio-item {
	animation: portfolioFloat 6s ease-in-out infinite;
}

.portfolio-item:nth-child(1) { animation-delay: 0s; }
.portfolio-item:nth-child(2) { animation-delay: 1.5s; }
.portfolio-item:nth-child(3) { animation-delay: 3s; }
.portfolio-item:nth-child(4) { animation-delay: 4.5s; }

@keyframes portfolioFloat {
	0%, 100% { transform: translateY(0px) rotate(0deg); }
	25% { transform: translateY(-10px) rotate(1deg); }
	50% { transform: translateY(-5px) rotate(-1deg); }
	75% { transform: translateY(-15px) rotate(0.5deg); }
}

/* Creative Background Elements using CP images */
.hero-section .hero-content::after {
	content: '';
	position: absolute;
	top: -20%;
	right: -10%;
	width: 200px;
	height: 200px;
	background: url('<?php echo home_url(); ?>/CP2.jpg') center/cover;
	border-radius: 50%;
	opacity: 0.08;
	animation: floatRight 20s ease-in-out infinite;
	z-index: -1;
	filter: blur(3px);
}

.why-choose-section::after {
	content: '';
	position: absolute;
	bottom: 10%;
	left: 5%;
	width: 120px;
	height: 120px;
	background: url('<?php echo home_url(); ?>/CP3.jpg') center/cover;
	border-radius: 20px;
	opacity: 0.08;
	animation: floatLeft 25s ease-in-out infinite reverse;
	z-index: 1;
	filter: blur(1px);
}

.cta-section::after {
	content: '';
	position: absolute;
	top: 15%;
	left: 8%;
	width: 100px;
	height: 100px;
	background: url('<?php echo home_url(); ?>/CP4.jpg') center/cover;
	border-radius: 15px;
	opacity: 0.1;
	animation: floatUp 18s ease-in-out infinite;
	z-index: 1;
	filter: blur(2px);
}

@keyframes floatRight {
	0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
	25% { transform: translateY(-30px) translateX(20px) rotate(90deg); }
	50% { transform: translateY(-10px) translateX(-20px) rotate(180deg); }
	75% { transform: translateY(20px) translateX(10px) rotate(270deg); }
}

@keyframes floatLeft {
	0%, 100% { transform: translateY(0px) translateX(0px) scale(1); }
	33% { transform: translateY(-20px) translateX(-15px) scale(1.1); }
	66% { transform: translateY(15px) translateX(25px) scale(0.9); }
}

@keyframes floatUp {
	0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
	50% { transform: translateY(-40px) rotate(180deg) scale(1.2); }
}

/* Responsive adjustments for portfolio */
@media (max-width: 768px) {
	.portfolio-title {
		font-size: 2.5rem;
	}

	.portfolio-grid {
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 20px;
	}

	.portfolio-image {
		height: 200px;
	}

	.hero-section::after,
	.why-choose-section::after,
	.cta-section::after {
		display: none;
	}
}

@media (max-width: 480px) {
	.portfolio-title {
		font-size: 2rem;
	}

	.portfolio-grid {
		grid-template-columns: 1fr;
		gap: 15px;
	}

	.portfolio-image {
		height: 180px;
	}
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

/* Ultra Fancy Visual Enhancements */
.service-item::after {
	content: '✨';
	position: absolute;
	top: 25px;
	right: 25px;
	background: linear-gradient(135deg, #4f46e5, #ec4899);
	color: white;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: bold;
	font-size: 16px;
	box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
	animation: sparkle 2s ease-in-out infinite;
}

@keyframes sparkle {
	0%, 100% { transform: scale(1) rotate(0deg); }
	50% { transform: scale(1.1) rotate(180deg); }
}

.feature-item::after {
	content: '⭐';
	font-size: 3rem;
	display: block;
	margin-bottom: 20px;
	animation: starGlow 3s ease-in-out infinite;
	filter: drop-shadow(0 0 10px rgba(255, 215, 0, 0.5));
}

@keyframes starGlow {
	0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.8; }
	50% { transform: scale(1.1) rotate(10deg); opacity: 1; }
}

/* Ultra Smooth scrolling */
html {
	scroll-behavior: smooth;
}

/* Enhanced Loading animation */
.days-aluminum-homepage {
	animation: pageLoad 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes pageLoad {
	from {
		opacity: 0;
		transform: translateY(30px) scale(0.95);
		filter: blur(5px);
	}
	to {
		opacity: 1;
		transform: translateY(0) scale(1);
		filter: blur(0);
	}
}

/* Ultra Fancy License Section */
.license-section {
	background: linear-gradient(135deg,
		rgba(248, 250, 252, 0.95) 0%,
		rgba(241, 245, 249, 0.95) 100%);
	padding: 50px 0;
	border-top: 1px solid rgba(148, 163, 184, 0.2);
	position: relative;
	backdrop-filter: blur(10px);
}

.license-section::before {
	content: '';
	position: absolute;
	top: 0;
	left: 50%;
	width: 100px;
	height: 2px;
	background: linear-gradient(90deg, #4f46e5, #ec4899);
	transform: translateX(-50%);
}

.license-info {
	text-align: center;
	position: relative;
}

.license-number {
	font-family: 'Poppins', sans-serif;
	font-size: 1.1rem;
	background: linear-gradient(135deg, #64748b 0%, #475569 100%);
	-webkit-background-clip: text;
	-webkit-text-fill-color: transparent;
	background-clip: text;
	margin: 0;
	font-weight: 600;
	letter-spacing: 1px;
	position: relative;
}

/* Scroll-triggered animations */
@keyframes slideInUp {
	from { opacity: 0; transform: translateY(50px); }
	to { opacity: 1; transform: translateY(0); }
}

.service-item,
.feature-item {
	animation: slideInUp 0.8s ease-out;
	animation-fill-mode: both;
}

.service-item:nth-child(1) { animation-delay: 0.1s; }
.service-item:nth-child(2) { animation-delay: 0.2s; }
.service-item:nth-child(3) { animation-delay: 0.3s; }
.service-item:nth-child(4) { animation-delay: 0.4s; }
.service-item:nth-child(5) { animation-delay: 0.5s; }
.service-item:nth-child(6) { animation-delay: 0.6s; }

.feature-item:nth-child(1) { animation-delay: 0.1s; }
.feature-item:nth-child(2) { animation-delay: 0.2s; }
.feature-item:nth-child(3) { animation-delay: 0.3s; }
.feature-item:nth-child(4) { animation-delay: 0.4s; }


/* Parallax scroll effects */
.parallax-element {
	transition: transform 0.1s ease-out;
}

/* Intersection observer animations */
.fade-in-up {
	opacity: 0;
	transform: translateY(50px);
	transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.fade-in-up.visible {
	opacity: 1;
	transform: translateY(0);
}

.fade-in-left {
	opacity: 0;
	transform: translateX(-50px);
	transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.fade-in-left.visible {
	opacity: 1;
	transform: translateX(0);
}

.fade-in-right {
	opacity: 0;
	transform: translateX(50px);
	transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.fade-in-right.visible {
	opacity: 1;
	transform: translateX(0);
}

/* Glitch effect for special elements */
.glitch {
	position: relative;
}

.glitch::before,
.glitch::after {
	content: attr(data-text);
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	opacity: 0;
}

.glitch:hover::before {
	animation: glitch-1 0.3s ease-in-out;
	color: #ff0080;
	z-index: -1;
}

.glitch:hover::after {
	animation: glitch-2 0.3s ease-in-out;
	color: #00ff80;
	z-index: -2;
}

@keyframes glitch-1 {
	0%, 100% { transform: translate(0); opacity: 0; }
	20% { transform: translate(-2px, 2px); opacity: 1; }
	40% { transform: translate(-2px, -2px); opacity: 1; }
	60% { transform: translate(2px, 2px); opacity: 1; }
	80% { transform: translate(2px, -2px); opacity: 1; }
}

@keyframes glitch-2 {
	0%, 100% { transform: translate(0); opacity: 0; }
	20% { transform: translate(2px, -2px); opacity: 1; }
	40% { transform: translate(2px, 2px); opacity: 1; }
	60% { transform: translate(-2px, -2px); opacity: 1; }
	80% { transform: translate(-2px, 2px); opacity: 1; }
}
</style>

<script>
// Ultra Fancy JavaScript Effects
document.addEventListener('DOMContentLoaded', function() {


	// Parallax scroll effect
	window.addEventListener('scroll', function() {
		const scrolled = window.pageYOffset;
		const parallaxElements = document.querySelectorAll('.parallax-element');

		parallaxElements.forEach(element => {
			const speed = element.dataset.speed || 0.5;
			const yPos = -(scrolled * speed);
			element.style.transform = `translateY(${yPos}px)`;
		});
	});

	// Intersection Observer for animations
	const observerOptions = {
		threshold: 0.1,
		rootMargin: '0px 0px -50px 0px'
	};

	const observer = new IntersectionObserver(function(entries) {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('visible');
			}
		});
	}, observerOptions);

	// Observe elements for animation
	document.querySelectorAll('.service-item, .feature-item, .section-title').forEach(el => {
		el.classList.add('fade-in-up');
		observer.observe(el);
	});

	// Add glitch effect to title
	const heroTitle = document.querySelector('.hero-title');
	if (heroTitle) {
		heroTitle.classList.add('glitch');
		heroTitle.setAttribute('data-text', heroTitle.textContent);
	}

	// Smooth scroll for internal links
	document.querySelectorAll('a[href^="#"]').forEach(anchor => {
		anchor.addEventListener('click', function (e) {
			e.preventDefault();
			const target = document.querySelector(this.getAttribute('href'));
			if (target) {
				target.scrollIntoView({
					behavior: 'smooth',
					block: 'start'
				});
			}
		});
	});

	// Add floating animation to service items
	const serviceItems = document.querySelectorAll('.service-item');
	serviceItems.forEach((item, index) => {
		item.style.animationDelay = `${index * 0.1}s`;

		// Add random floating animation
		setInterval(() => {
			const randomY = Math.random() * 10 - 5;
			const randomX = Math.random() * 5 - 2.5;
			item.style.transform += ` translate(${randomX}px, ${randomY}px)`;

			setTimeout(() => {
				item.style.transform = item.style.transform.replace(/translate\([^)]*\)/g, '');
			}, 2000);
		}, 5000 + Math.random() * 3000);
	});

	// Add tilt effect to cards
	const cards = document.querySelectorAll('.service-item, .feature-item, .contact-item');
	cards.forEach(card => {
		card.addEventListener('mousemove', function(e) {
			const rect = card.getBoundingClientRect();
			const x = e.clientX - rect.left;
			const y = e.clientY - rect.top;

			const centerX = rect.width / 2;
			const centerY = rect.height / 2;

			const rotateX = (y - centerY) / 10;
			const rotateY = (centerX - x) / 10;

			card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
		});

		card.addEventListener('mouseleave', function() {
			card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
		});
	});

	// Portfolio Gallery Interactive Effects
	const portfolioItems = document.querySelectorAll('.portfolio-item');
	portfolioItems.forEach((item, index) => {
		// Add random delay to floating animation
		item.style.animationDelay = `${Math.random() * 2}s`;

		// Add parallax effect on scroll
		window.addEventListener('scroll', () => {
			const scrolled = window.pageYOffset;
			const rate = scrolled * -0.5;
			item.style.transform = `translateY(${rate * (index + 1) * 0.1}px)`;
		});

		// Add click effect
		item.addEventListener('click', function() {
			this.style.transform = 'scale(0.95)';
			setTimeout(() => {
				this.style.transform = '';
			}, 150);
		});
	});

	// Enhanced hero section with pool1 background
	const heroSection = document.querySelector('.hero-section');
	if (heroSection) {
		// Add subtle parallax effect to hero background
		window.addEventListener('scroll', () => {
			const scrolled = window.pageYOffset;
			const rate = scrolled * -0.3;
			heroSection.style.backgroundPosition = `center ${rate}px`;
		});
	}

	// Close dropdown when clicking outside
	document.addEventListener('click', function(event) {
		const dropdown = document.querySelector('.user-dropdown');
		if (dropdown && !dropdown.contains(event.target)) {
			dropdown.classList.remove('active');
		}
	});
});

// Toggle user dropdown function
function toggleUserDropdown() {
	const dropdown = document.querySelector('.user-dropdown');
	if (dropdown) {
		dropdown.classList.toggle('active');
	}
}
</script>

<!-- Custom Top Bar -->
<div class="custom-top-bar">
	<a href="<?php echo home_url(); ?>" class="top-bar-logo">
		<img src="<?php echo home_url(); ?>/pool_logo.png" alt="Day's Aluminum Products">
		<span>Day's Aluminum Products</span>
	</a>

	<nav class="top-bar-nav">
		<a href="#services">Services</a>
		<a href="#why-choose">Why Choose Us</a>
		<a href="#contact">Contact</a>
		<a href="http://www.daysaluminumproducts.com" target="_blank">Website</a>
	</nav>

	<div class="top-bar-contact">
		<a href="tel:321-821-8685" class="top-bar-phone">📞 321-821-8685</a>

		<?php if (is_user_logged_in()) : ?>
			<div class="top-bar-user">
				<div class="user-dropdown">
					<div class="user-toggle" onclick="toggleUserDropdown()">
						<span>👋 <span class="user-name"><?php echo wp_get_current_user()->display_name; ?></span></span>
						<span class="dropdown-arrow">▼</span>
					</div>
					<div class="dropdown-menu">
						<a href="<?php echo wp_logout_url(home_url()); ?>" class="dropdown-item logout">
							<span>🚪</span>
							<span>Logout</span>
						</a>
					</div>
				</div>
			</div>
		<?php else : ?>
			<div class="top-bar-user">
				<a href="<?php echo wp_login_url(home_url()); ?>" class="login-btn">
					🔑 Login
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>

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



	<!-- Services Section -->
	<section id="services" class="content-section">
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

	<!-- Creative Portfolio Gallery -->
	<section class="portfolio-gallery">
		<div class="portfolio-container">
			<h2 class="portfolio-title">Our Amazing Work</h2>
			<div class="portfolio-grid">
				<div class="portfolio-item">
					<img src="<?php echo home_url(); ?>/CP1.jpg" alt="Pool Screen Project 1" class="portfolio-image">
					<div class="portfolio-overlay">
						<h3>Premium Pool Enclosure</h3>
						<p>Complete rescreening with high-quality materials and professional installation.</p>
					</div>
				</div>
				<div class="portfolio-item">
					<img src="<?php echo home_url(); ?>/CP2.jpg" alt="Pool Screen Project 2" class="portfolio-image">
					<div class="portfolio-overlay">
						<h3>Screen Repair & Restoration</h3>
						<p>Expert repair work bringing damaged screens back to perfect condition.</p>
					</div>
				</div>
				<div class="portfolio-item">
					<img src="<?php echo home_url(); ?>/CP3.jpg" alt="Pool Screen Project 3" class="portfolio-image">
					<div class="portfolio-overlay">
						<h3>Custom Screen Solutions</h3>
						<p>Tailored screening solutions for unique pool enclosure requirements.</p>
					</div>
				</div>
				<div class="portfolio-item">
					<img src="<?php echo home_url(); ?>/CP4.jpg" alt="Pool Screen Project 4" class="portfolio-image">
					<div class="portfolio-overlay">
						<h3>Professional Installation</h3>
						<p>Flawless installation with attention to detail and lasting quality.</p>
					</div>
				</div>
			</div>
		</div>
	</section>



	<!-- Why Choose Us Section -->
	<section id="why-choose" class="why-choose-section">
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
	<section id="contact" class="cta-section">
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
