<?php
/**
 * Template Name: Chaamak Landing Page
 *
 * How to use:
 * 1. Upload this file to your active theme's folder, e.g.
 *    /wp-content/themes/YOUR-THEME/chaamak.php
 * 2. In WP Admin > Pages, create/edit a page, and under
 *    "Page Attributes" > Template, select "Chaamak Landing Page".
 * 3. Publish. WordPress will render this design for that page.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Chaamak – Premium fashion for the bold and elegant. Discover our latest collections.">
<title>Chaamak – Wear Your Confidence</title>
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
<style>
/* ========== TOKENS ========== */
:root {
  --black: #0a0a0a;
  --offwhite: #f7f5f0;
  --cream: #ede8df;
  --gold: #d4942e;
  --gold-light: #f0b347;
  --gold-deep: #9e6a14;
  --rust: #c1481d;
  --charcoal: #2c2c2c;
  --mid: #7a7570;
  --border: #e2ddd6;
  --white: #ffffff;
  --font-display: 'Cormorant Garamond', serif;
  --font-heading: 'Playfair Display', serif;
  --font-body: 'Inter', sans-serif;
  --radius: 2px;
  --transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  --shadow: 0 4px 32px rgba(10,10,10,0.08);
  --shadow-lg: 0 16px 64px rgba(10,10,10,0.14);
  --gold-grad: linear-gradient(135deg, #f0b347 0%, #d4942e 50%, #9e6a14 100%);
}

/* ========== RESET ========== */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; font-size: 16px; }
body { background: var(--white); color: var(--black); font-family: var(--font-body); overflow-x: hidden; }
a { text-decoration: none; color: inherit; }
img { max-width: 100%; display: block; }
ul { list-style: none; }
button { cursor: pointer; border: none; background: none; font-family: var(--font-body); }
input, textarea, select { font-family: var(--font-body); outline: none; }

/* ========== SCROLLBAR ========== */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--offwhite); }
::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

/* ========== LOADER ========== */
#loader {
  position: fixed; inset: 0; z-index: 9999;
  background: var(--black);
  display: flex; align-items: center; justify-content: center;
  flex-direction: column; gap: 16px;
  transition: opacity 0.6s ease, visibility 0.6s ease;
}
#loader.hidden { opacity: 0; visibility: hidden; }
.loader-logo {
  font-family: var(--font-display); font-size: 3rem; font-weight: 300;
  color: var(--white); letter-spacing: 0.3em; text-transform: uppercase;
}
.loader-bar {
  width: 160px; height: 1px; background: rgba(255,255,255,0.15);
  position: relative; overflow: hidden;
}
.loader-bar::after {
  content: ''; position: absolute; left: -100%; top: 0;
  width: 100%; height: 100%; background: var(--gold);
  animation: loadbar 1.6s ease forwards;
}
@keyframes loadbar { to { left: 0; } }

/* ========== ANNOUNCEMENT BAR ========== */
.announce-bar {
  background: var(--black); color: var(--white);
  text-align: center; padding: 10px 20px;
  font-size: 0.72rem; letter-spacing: 0.18em; font-weight: 400;
  text-transform: uppercase;
}
.announce-bar span { color: var(--gold-light); }

/* ========== NAVBAR ========== */
.navbar {
  position: sticky; top: 0; z-index: 900;
  background: rgba(255,255,255,0.96); backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
  transition: box-shadow var(--transition);
}
.navbar.scrolled { box-shadow: var(--shadow); }
.nav-inner {
  max-width: 1440px; margin: auto;
  display: grid; grid-template-columns: 1fr auto 1fr;
  align-items: center; padding: 0 40px; height: 70px;
}
.nav-left { display: flex; gap: 32px; align-items: center; }
.nav-link {
  font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase;
  color: var(--charcoal); font-weight: 500;
  position: relative; padding-bottom: 2px;
}
.nav-link::after {
  content: ''; position: absolute; bottom: 0; left: 0;
  width: 0; height: 1px; background: var(--gold);
  transition: width var(--transition);
}
.nav-link:hover::after { width: 100%; }
.nav-logo {
  font-family: var(--font-display); font-size: 2rem; font-weight: 300;
  letter-spacing: 0.3em; text-transform: uppercase; color: var(--black);
  text-align: center;
}
.nav-logo span { color: var(--gold); }

.nav-right { display: flex; gap: 20px; align-items: center; justify-content: flex-end; }
.nav-icon {
  width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
  color: var(--charcoal); position: relative; cursor: pointer;
  transition: color var(--transition);
}
.nav-icon:hover { color: var(--gold); }
.nav-icon svg { width: 20px; height: 20px; stroke-width: 1.5; }
.cart-badge {
  position: absolute; top: 2px; right: 2px;
  width: 16px; height: 16px; background: var(--gold); color: white;
  border-radius: 50%; font-size: 0.6rem; display: flex; align-items: center; justify-content: center;
  font-weight: 600;
}
.nav-search {
  display: flex; align-items: center; gap: 8px;
  border: 1px solid var(--border); padding: 8px 14px; border-radius: var(--radius);
  transition: border-color var(--transition);
}
.nav-search:focus-within { border-color: var(--gold); }
.nav-search input {
  border: none; font-size: 0.75rem; width: 140px;
  color: var(--black); background: transparent;
  letter-spacing: 0.05em;
}
.nav-search input::placeholder { color: var(--mid); }
.hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; }
.hamburger span { display: block; width: 22px; height: 1.5px; background: var(--black); transition: var(--transition); }

/* ========== MOBILE MENU ========== */
.mobile-menu {
  position: fixed; inset: 0; z-index: 850;
  background: var(--black); color: var(--white);
  transform: translateX(100%); transition: transform 0.4s cubic-bezier(0.77,0,0.175,1);
  display: flex; flex-direction: column; padding: 80px 40px 40px;
  gap: 32px;
}
.mobile-menu.open { transform: translateX(0); }
.mobile-menu .close-menu {
  position: absolute; top: 24px; right: 28px;
  font-size: 1.5rem; color: var(--white); cursor: pointer;
}
.mobile-menu a {
  font-family: var(--font-display); font-size: 2rem; font-weight: 300;
  letter-spacing: 0.1em; text-transform: uppercase;
  border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 16px;
  transition: color var(--transition);
}
.mobile-menu a:hover { color: var(--gold-light); }

/* ========== HERO ========== */
.hero {
  position: relative; height: 95vh; min-height: 600px;
  overflow: hidden; display: flex; align-items: flex-end;
}
.hero-bg {
  position: absolute; inset: 0;
  background: linear-gradient(135deg, #2b1605 0%, #3d220a 35%, #140d05 70%, #0a0a0a 100%);
}
.hero-pattern {
  position: absolute; inset: 0; opacity: 0.05;
  background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23d4af72' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.hero-image {
  position: absolute; right: 0; top: 0;
  width: 55%; height: 100%;
  background: linear-gradient(to left, rgba(10,10,10,0) 0%, rgba(10,10,10,0.2) 40%, rgba(10,10,10,0.9) 100%),
              url('https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=900&auto=format') center/cover no-repeat;
}
.hero-content {
  position: relative; z-index: 2;
  max-width: 1440px; margin: auto; padding: 0 80px 100px;
  width: 100%;
}
.hero-eyebrow {
  font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase;
  color: var(--gold-light); font-weight: 400; margin-bottom: 20px;
  display: flex; align-items: center; gap: 14px;
}
.hero-eyebrow::before {
  content: ''; width: 40px; height: 1px; background: var(--gold);
}
.hero-title {
  font-family: var(--font-display); font-size: clamp(3rem, 7vw, 6.5rem);
  font-weight: 300; color: var(--white); line-height: 1.05;
  letter-spacing: 0.02em; margin-bottom: 28px; max-width: 700px;
}
.hero-title em { font-style: italic; color: var(--gold-light); font-weight: 300; }
.hero-subtitle {
  font-size: 0.875rem; color: rgba(255,255,255,0.6);
  letter-spacing: 0.08em; margin-bottom: 48px; max-width: 420px; line-height: 1.7;
}
.hero-actions { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
.btn-primary {
  display: inline-flex; align-items: center; gap: 10px;
  background: var(--gold-grad); color: var(--white);
  padding: 16px 36px; font-size: 0.72rem; letter-spacing: 0.18em;
  text-transform: uppercase; font-weight: 500;
  transition: filter var(--transition), transform var(--transition), box-shadow var(--transition);
  border-radius: var(--radius);
  box-shadow: 0 4px 20px rgba(212,148,46,0.25);
}
.btn-primary:hover { filter: brightness(1.1); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(212,148,46,0.4); }
.btn-outline {
  display: inline-flex; align-items: center; gap: 10px;
  border: 1px solid rgba(255,255,255,0.4); color: var(--white);
  padding: 16px 36px; font-size: 0.72rem; letter-spacing: 0.18em;
  text-transform: uppercase; font-weight: 500;
  transition: border-color var(--transition), background var(--transition);
  border-radius: var(--radius);
}
.btn-outline:hover { border-color: var(--white); background: rgba(255,255,255,0.07); }
.hero-scroll {
  position: absolute; bottom: 40px; right: 80px;
  display: flex; flex-direction: column; align-items: center; gap: 8px;
  color: rgba(255,255,255,0.4); font-size: 0.65rem; letter-spacing: 0.2em;
  text-transform: uppercase; cursor: pointer;
}
.hero-scroll::after {
  content: ''; width: 1px; height: 60px;
  background: linear-gradient(to bottom, rgba(255,255,255,0.4), transparent);
  animation: scrollline 1.8s ease infinite;
}
@keyframes scrollline {
  0% { height: 0; opacity: 0; }
  50% { height: 60px; opacity: 1; }
  100% { height: 60px; opacity: 0; }
}

/* ========== TRUST BAR ========== */
.trust-bar {
  background: var(--black); padding: 18px 40px;
  display: flex; justify-content: center; gap: 0; overflow: hidden;
}
.trust-items {
  display: flex; align-items: center; gap: 0;
  max-width: 1000px; width: 100%; justify-content: space-between;
}
.trust-item {
  display: flex; align-items: center; gap: 12px;
  padding: 0 32px;
  border-right: 1px solid rgba(255,255,255,0.1);
}
.trust-item:last-child { border-right: none; }
.trust-item svg { width: 20px; height: 20px; color: var(--gold); flex-shrink: 0; }
.trust-item-text { font-size: 0.68rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.7); }

/* ========== SECTION COMMONS ========== */
.section { padding: 100px 40px; }
.section-sm { padding: 60px 40px; }
.container { max-width: 1440px; margin: auto; }
.section-header { text-align: center; margin-bottom: 64px; }
.section-eyebrow {
  font-size: 0.68rem; letter-spacing: 0.28em; text-transform: uppercase;
  color: var(--gold); font-weight: 400; margin-bottom: 16px;
}
.section-title {
  font-family: var(--font-display); font-size: clamp(2rem, 4vw, 3.2rem);
  font-weight: 300; color: var(--black); letter-spacing: 0.04em;
  line-height: 1.15;
}
.section-title em { font-style: italic; }
.section-desc {
  margin-top: 16px; color: var(--mid); font-size: 0.875rem;
  line-height: 1.8; max-width: 480px; margin-left: auto; margin-right: auto;
}

/* ========== COLLECTIONS ========== */
.collections-grid {
  display: grid; grid-template-columns: 1.4fr 1fr 1fr;
  grid-template-rows: auto auto; gap: 2px;
  max-width: 1440px; margin: auto;
}
.coll-card {
  position: relative; overflow: hidden; cursor: pointer;
  aspect-ratio: unset;
}
.coll-card:first-child { grid-row: 1 / 3; }
.coll-card-img {
  width: 100%; height: 100%; min-height: 280px;
  object-fit: cover; display: block;
  transition: transform 0.7s cubic-bezier(0.25,0.46,0.45,0.94);
  filter: brightness(0.85);
}
.coll-card:hover .coll-card-img { transform: scale(1.04); filter: brightness(0.75); }
.coll-card-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(10,10,10,0.75) 0%, transparent 60%);
  display: flex; flex-direction: column; justify-content: flex-end;
  padding: 32px;
}
.coll-eyebrow {
  font-size: 0.62rem; letter-spacing: 0.22em; text-transform: uppercase;
  color: var(--gold-light); margin-bottom: 8px;
}
.coll-title {
  font-family: var(--font-display); font-size: 1.8rem; font-weight: 300;
  color: var(--white); letter-spacing: 0.06em;
}
.coll-cta {
  margin-top: 12px; font-size: 0.68rem; letter-spacing: 0.18em;
  text-transform: uppercase; color: rgba(255,255,255,0.7);
  display: flex; align-items: center; gap: 8px;
  opacity: 0; transform: translateY(8px);
  transition: opacity var(--transition), transform var(--transition);
}
.coll-card:hover .coll-cta { opacity: 1; transform: translateY(0); }
.coll-cta::after { content: '→'; }

/* ========== PRODUCT CARDS ========== */
.products-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px;
}
.product-card {
  cursor: pointer; group: true;
}
.product-img-wrap {
  position: relative; overflow: hidden; border-radius: var(--radius);
  background: var(--offwhite); aspect-ratio: 3/4;
  margin-bottom: 14px;
}
.product-img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94);
}
.product-img-alt {
  position: absolute; inset: 0; object-fit: cover;
  opacity: 0; transition: opacity 0.4s ease, transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94);
  transform: scale(1.04);
}
.product-card:hover .product-img { transform: scale(1.04); }
.product-card:hover .product-img-alt { opacity: 1; transform: scale(1); }
.product-badges {
  position: absolute; top: 12px; left: 12px;
  display: flex; flex-direction: column; gap: 6px;
}
.badge {
  padding: 4px 10px; font-size: 0.6rem; letter-spacing: 0.14em;
  text-transform: uppercase; font-weight: 600; border-radius: var(--radius);
}
.badge-new { background: var(--black); color: var(--white); }
.badge-sale { background: var(--gold); color: var(--white); }
.badge-hot { background: #c0392b; color: var(--white); }
.product-actions {
  position: absolute; bottom: 0; left: 0; right: 0;
  background: var(--black); padding: 14px;
  transform: translateY(100%);
  transition: transform 0.3s cubic-bezier(0.25,0.46,0.45,0.94);
  display: flex; gap: 8px;
}
.product-card:hover .product-actions { transform: translateY(0); }
.product-actions button {
  flex: 1; padding: 10px; font-size: 0.68rem; letter-spacing: 0.12em;
  text-transform: uppercase; font-weight: 500; border-radius: var(--radius);
  transition: background var(--transition), color var(--transition);
}
.btn-atc {
  background: var(--gold); color: var(--white);
}
.btn-atc:hover { background: var(--gold-light); }
.btn-wishlist {
  border: 1px solid rgba(255,255,255,0.3); color: white;
  padding: 10px 14px !important; flex: 0 !important;
  display: flex; align-items: center; justify-content: center;
}
.btn-wishlist:hover { border-color: var(--gold); color: var(--gold); }
.product-wishlist {
  position: absolute; top: 12px; right: 12px;
  width: 32px; height: 32px; background: white;
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.12);
  transition: background var(--transition), color var(--transition);
  cursor: pointer;
}
.product-wishlist:hover { background: var(--gold); color: white; }
.product-wishlist svg { width: 14px; height: 14px; }
.product-info { padding: 0 2px; }
.product-name {
  font-family: var(--font-display); font-size: 1.05rem;
  font-weight: 300; color: var(--black); letter-spacing: 0.04em;
  margin-bottom: 4px; line-height: 1.3;
}
.product-cat {
  font-size: 0.66rem; letter-spacing: 0.1em; text-transform: uppercase;
  color: var(--mid); margin-bottom: 8px;
}
.product-price-row { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.product-price {
  font-size: 0.95rem; font-weight: 500; color: var(--black);
}
.product-price-old {
  font-size: 0.82rem; color: var(--mid); text-decoration: line-through;
}
.product-stars { display: flex; align-items: center; gap: 6px; }
.stars { color: var(--gold); font-size: 0.7rem; letter-spacing: 1px; }
.product-reviews { font-size: 0.68rem; color: var(--mid); }
.product-colors { display: flex; gap: 6px; margin-top: 8px; }
.color-dot {
  width: 14px; height: 14px; border-radius: 50%;
  border: 2px solid transparent; cursor: pointer;
  transition: border-color var(--transition);
}
.color-dot.active, .color-dot:hover { border-color: var(--gold); }

/* ========== NEW ARRIVALS MARQUEE ========== */
.marquee-section {
  background: var(--black); padding: 22px 0; overflow: hidden;
  border-top: 1px solid rgba(255,255,255,0.08);
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.marquee-track {
  display: flex; gap: 0; animation: marquee 25s linear infinite;
  white-space: nowrap;
}
.marquee-item {
  display: inline-flex; align-items: center; gap: 24px;
  padding: 0 32px; flex-shrink: 0;
  font-size: 0.68rem; letter-spacing: 0.22em; text-transform: uppercase;
  color: rgba(255,255,255,0.6); font-weight: 400;
}
.marquee-item span { color: var(--gold); font-size: 0.85rem; }
@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

/* ========== PROMO BANNER ========== */
.promo-banner {
  position: relative; overflow: hidden;
  background: linear-gradient(135deg, #2b1605 0%, #1a0f04 60%, #0f0b05 100%);
  padding: 100px 80px;
  display: flex; align-items: center; justify-content: space-between;
  gap: 40px; max-width: 1440px; margin: 0 auto;
}
.promo-banner::before {
  content: ''; position: absolute; top: -80px; right: -80px;
  width: 400px; height: 400px; border-radius: 50%;
  border: 1px solid rgba(184,150,90,0.15);
}
.promo-banner::after {
  content: ''; position: absolute; top: -40px; right: -40px;
  width: 250px; height: 250px; border-radius: 50%;
  border: 1px solid rgba(184,150,90,0.1);
}
.promo-content { position: relative; z-index: 1; }
.promo-tag {
  display: inline-block; padding: 6px 16px;
  background: var(--gold); color: white;
  font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
  margin-bottom: 20px; border-radius: var(--radius);
}
.promo-title {
  font-family: var(--font-display); font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 300; color: var(--white); letter-spacing: 0.04em; line-height: 1.1;
  margin-bottom: 16px;
}
.promo-title em { font-style: italic; color: var(--gold-light); }
.promo-text { color: rgba(255,255,255,0.6); font-size: 0.875rem; line-height: 1.7; max-width: 380px; margin-bottom: 32px; }
.promo-code-box {
  display: inline-flex; align-items: center; gap: 0;
  border: 1px solid rgba(255,255,255,0.2); border-radius: var(--radius);
  overflow: hidden; margin-bottom: 32px;
}
.promo-code {
  padding: 12px 20px; font-size: 0.8rem; letter-spacing: 0.22em;
  color: var(--gold-light); font-weight: 500; text-transform: uppercase;
  background: rgba(255,255,255,0.04);
}
.promo-copy {
  padding: 12px 16px; background: var(--gold); color: white;
  font-size: 0.65rem; letter-spacing: 0.12em; text-transform: uppercase;
  cursor: pointer; transition: background var(--transition);
}
.promo-copy:hover { background: var(--gold-light); }
.promo-image {
  flex-shrink: 0; width: 300px; height: 360px;
  background: url('https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&auto=format') center/cover no-repeat;
  border-radius: var(--radius);
  position: relative; z-index: 1;
  box-shadow: var(--shadow-lg);
}

/* ========== SHOP PAGE ========== */
.shop-hero {
  background: var(--offwhite); padding: 60px 80px;
  text-align: center;
}
.shop-hero h1 {
  font-family: var(--font-display); font-size: clamp(2.5rem, 5vw, 4rem);
  font-weight: 300; letter-spacing: 0.08em; text-transform: uppercase;
  color: var(--black);
}
.breadcrumb {
  display: flex; align-items: center; justify-content: center; gap: 10px;
  margin-top: 12px; font-size: 0.72rem; letter-spacing: 0.1em;
  text-transform: uppercase; color: var(--mid);
}
.breadcrumb span { color: var(--gold); }
.shop-layout {
  display: grid; grid-template-columns: 260px 1fr;
  gap: 48px; max-width: 1440px; margin: 0 auto; padding: 60px 40px;
  align-items: start;
}
.filters-panel { position: sticky; top: 90px; }
.filter-group { border-bottom: 1px solid var(--border); padding-bottom: 24px; margin-bottom: 24px; }
.filter-title {
  font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase;
  font-weight: 600; color: var(--black); margin-bottom: 16px;
  display: flex; justify-content: space-between; align-items: center;
  cursor: pointer;
}
.filter-title svg { width: 14px; height: 14px; color: var(--mid); transition: transform var(--transition); }
.filter-title.open svg { transform: rotate(180deg); }
.filter-options { display: flex; flex-direction: column; gap: 10px; }
.filter-opt {
  display: flex; align-items: center; gap: 10px;
  font-size: 0.8rem; color: var(--charcoal); cursor: pointer;
  transition: color var(--transition);
}
.filter-opt:hover { color: var(--gold); }
.filter-opt input[type="checkbox"] {
  width: 14px; height: 14px; accent-color: var(--gold);
  cursor: pointer;
}
.price-range { display: flex; gap: 10px; align-items: center; }
.price-input {
  flex: 1; border: 1px solid var(--border); padding: 8px 10px;
  font-size: 0.78rem; color: var(--black); border-radius: var(--radius);
  transition: border-color var(--transition);
}
.price-input:focus { border-color: var(--gold); }
.color-filters { display: flex; flex-wrap: wrap; gap: 10px; }
.color-filter {
  width: 26px; height: 26px; border-radius: 50%;
  border: 2px solid transparent; cursor: pointer;
  transition: border-color var(--transition);
}
.color-filter:hover, .color-filter.active { border-color: var(--gold); }
.size-filters { display: flex; flex-wrap: wrap; gap: 8px; }
.size-btn {
  padding: 6px 12px; border: 1px solid var(--border);
  font-size: 0.72rem; letter-spacing: 0.08em; cursor: pointer;
  transition: all var(--transition); border-radius: var(--radius);
}
.size-btn:hover, .size-btn.active {
  background: var(--black); color: var(--white); border-color: var(--black);
}
.shop-top-bar {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 32px; padding-bottom: 20px; border-bottom: 1px solid var(--border);
}
.sort-select {
  border: 1px solid var(--border); padding: 8px 14px;
  font-size: 0.75rem; color: var(--black); border-radius: var(--radius);
  background: white; cursor: pointer;
}
.view-toggle { display: flex; gap: 6px; }
.view-btn {
  width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;
  border: 1px solid var(--border); border-radius: var(--radius);
  color: var(--mid); cursor: pointer; transition: all var(--transition);
}
.view-btn.active { background: var(--black); color: white; border-color: var(--black); }
.view-btn svg { width: 16px; height: 16px; }

/* ========== PRODUCT DETAIL PAGE ========== */
.product-detail {
  max-width: 1440px; margin: 0 auto; padding: 60px 80px;
  display: grid; grid-template-columns: 1fr 1fr; gap: 80px;
  align-items: start;
}
.product-images { position: sticky; top: 90px; }
.main-image {
  aspect-ratio: 3/4; overflow: hidden; border-radius: var(--radius);
  background: var(--offwhite); margin-bottom: 12px; cursor: zoom-in;
  position: relative;
}
.main-image img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform var(--transition);
}
.main-image:hover img { transform: scale(1.06); }
.thumb-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
.thumb {
  aspect-ratio: 3/4; overflow: hidden; border-radius: var(--radius);
  background: var(--offwhite); cursor: pointer;
  border: 2px solid transparent; transition: border-color var(--transition);
}
.thumb.active { border-color: var(--gold); }
.thumb img { width: 100%; height: 100%; object-fit: cover; }
.product-detail-info { padding-top: 8px; }
.product-detail-eyebrow {
  font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 12px;
}
.product-detail-name {
  font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.8rem);
  font-weight: 300; color: var(--black); letter-spacing: 0.04em;
  line-height: 1.2; margin-bottom: 16px;
}
.product-detail-price {
  display: flex; align-items: baseline; gap: 14px; margin-bottom: 24px;
}
.price-main { font-size: 1.6rem; font-weight: 500; color: var(--black); }
.price-old-d { font-size: 1.1rem; color: var(--mid); text-decoration: line-through; }
.price-save {
  font-size: 0.75rem; padding: 4px 10px;
  background: #e8f5e9; color: #2e7d32; border-radius: 100px; font-weight: 500;
}
.product-detail-desc {
  font-size: 0.875rem; line-height: 1.85; color: var(--mid);
  margin-bottom: 28px; border-bottom: 1px solid var(--border); padding-bottom: 28px;
}
.option-label {
  font-size: 0.68rem; letter-spacing: 0.15em; text-transform: uppercase;
  font-weight: 600; color: var(--black); margin-bottom: 12px;
  display: flex; justify-content: space-between;
}
.option-label span { color: var(--mid); font-weight: 400; letter-spacing: normal; text-transform: none; font-size: 0.78rem; }
.size-grid { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
.size-opt {
  width: 46px; height: 46px; display: flex; align-items: center; justify-content: center;
  border: 1px solid var(--border); font-size: 0.78rem;
  cursor: pointer; transition: all var(--transition); border-radius: var(--radius);
  position: relative;
}
.size-opt:hover { border-color: var(--black); }
.size-opt.active { background: var(--black); color: white; border-color: var(--black); }
.size-opt.unavailable {
  color: var(--border); cursor: not-allowed;
}
.size-opt.unavailable::after {
  content: ''; position: absolute; top: 50%; left: 0; right: 0;
  height: 1px; background: var(--border); transform: rotate(-15deg);
}
.color-swatches { display: flex; gap: 12px; margin-bottom: 28px; }
.color-swatch {
  width: 36px; height: 36px; border-radius: 50%;
  border: 3px solid transparent; cursor: pointer;
  transition: border-color var(--transition);
  outline: 2px solid transparent; outline-offset: 3px;
}
.color-swatch:hover { outline-color: var(--mid); }
.color-swatch.active { outline-color: var(--gold); }
.qty-row { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; }
.qty-ctrl {
  display: flex; align-items: center; gap: 0;
  border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden;
}
.qty-btn {
  width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; color: var(--charcoal); cursor: pointer;
  transition: background var(--transition);
}
.qty-btn:hover { background: var(--offwhite); }
.qty-val {
  width: 46px; text-align: center; font-size: 0.9rem; font-weight: 500;
  border-left: 1px solid var(--border); border-right: 1px solid var(--border);
  padding: 8px 0; line-height: 26px;
}
.detail-actions { display: flex; gap: 12px; flex-direction: column; margin-bottom: 28px; }
.btn-buy {
  display: flex; align-items: center; justify-content: center; gap: 10px;
  padding: 17px; background: var(--black); color: var(--white);
  font-size: 0.73rem; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 500;
  border-radius: var(--radius);
  transition: background var(--transition);
}
.btn-buy:hover { background: var(--charcoal); }
.btn-buy-gold {
  background: var(--gold); color: white;
}
.btn-buy-gold:hover { background: var(--gold-light) !important; }
.product-meta {
  font-size: 0.75rem; color: var(--mid); line-height: 1.8;
  border-top: 1px solid var(--border); padding-top: 20px;
}
.product-meta strong { color: var(--black); }
.accordion { margin-top: 24px; }
.accordion-item { border-top: 1px solid var(--border); }
.accordion-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 16px 0; cursor: pointer;
  font-size: 0.72rem; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 600;
}
.accordion-header svg { width: 14px; height: 14px; transition: transform var(--transition); }
.accordion-header.open svg { transform: rotate(180deg); }
.accordion-body {
  display: none; padding-bottom: 16px;
  font-size: 0.835rem; line-height: 1.85; color: var(--mid);
}
.accordion-body.open { display: block; }

/* ========== REVIEWS ========== */
.reviews-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px;
}
.review-card {
  background: var(--offwhite); padding: 32px; border-radius: var(--radius);
  position: relative;
}
.review-card::before {
  content: '"'; font-family: var(--font-display); font-size: 5rem;
  color: var(--gold); opacity: 0.25; position: absolute; top: 8px; left: 20px;
  line-height: 1;
}
.review-stars { color: var(--gold); font-size: 0.8rem; margin-bottom: 14px; letter-spacing: 3px; }
.review-text {
  font-size: 0.875rem; line-height: 1.85; color: var(--charcoal);
  margin-bottom: 20px; font-style: italic;
  font-family: var(--font-display); font-size: 1rem; font-weight: 300;
}
.reviewer {
  display: flex; align-items: center; gap: 12px;
}
.reviewer-avatar {
  width: 40px; height: 40px; border-radius: 50%;
  background: var(--gold); display: flex; align-items: center; justify-content: center;
  font-family: var(--font-display); font-size: 1rem; color: white; font-weight: 400;
}
.reviewer-name { font-size: 0.8rem; font-weight: 600; color: var(--black); }
.reviewer-date { font-size: 0.7rem; color: var(--mid); }
.verified-badge {
  margin-left: auto; font-size: 0.62rem; letter-spacing: 0.1em;
  text-transform: uppercase; color: #2e7d32;
  display: flex; align-items: center; gap: 4px;
}

/* ========== INSTAGRAM GRID ========== */
.insta-grid {
  display: grid; grid-template-columns: repeat(6, 1fr); gap: 4px;
}
.insta-item {
  aspect-ratio: 1; overflow: hidden; cursor: pointer; position: relative;
  background: var(--offwhite);
}
.insta-item img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform 0.5s ease, filter 0.5s ease;
  filter: brightness(0.92);
}
.insta-item:hover img { transform: scale(1.06); filter: brightness(0.7); }
.insta-item-overlay {
  position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
  opacity: 0; transition: opacity var(--transition);
}
.insta-item:hover .insta-item-overlay { opacity: 1; }
.insta-item-overlay svg { width: 28px; height: 28px; color: white; }

/* ========== NEWSLETTER ========== */
.newsletter-section {
  background: var(--black); padding: 80px;
  text-align: center;
}
.newsletter-title {
  font-family: var(--font-display); font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 300; color: var(--white); letter-spacing: 0.06em; margin-bottom: 12px;
}
.newsletter-title em { font-style: italic; color: var(--gold-light); }
.newsletter-desc { color: rgba(255,255,255,0.5); font-size: 0.875rem; margin-bottom: 36px; }
.newsletter-form {
  display: flex; max-width: 520px; margin: auto; gap: 0;
  border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius);
  overflow: hidden;
}
.newsletter-form input {
  flex: 1; padding: 16px 24px; background: transparent;
  color: white; font-size: 0.85rem; border: none;
}
.newsletter-form input::placeholder { color: rgba(255,255,255,0.35); }
.newsletter-form button {
  padding: 16px 28px; background: var(--gold); color: white;
  font-size: 0.7rem; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 500;
  transition: background var(--transition); white-space: nowrap;
}
.newsletter-form button:hover { background: var(--gold-light); }
.newsletter-perks {
  display: flex; justify-content: center; gap: 32px; margin-top: 28px;
  flex-wrap: wrap;
}
.nl-perk {
  font-size: 0.7rem; letter-spacing: 0.12em; text-transform: uppercase;
  color: rgba(255,255,255,0.35); display: flex; align-items: center; gap: 8px;
}
.nl-perk::before { content: '✦'; color: var(--gold); font-size: 0.5rem; }

/* ========== ABOUT PAGE ========== */
.about-hero {
  height: 60vh; min-height: 400px; position: relative;
  background: url('https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=1200&auto=format') center/cover no-repeat;
  display: flex; align-items: flex-end;
}
.about-hero::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(10,10,10,0.8) 0%, rgba(10,10,10,0.3) 60%, transparent 100%);
}
.about-hero-content { position: relative; z-index: 1; padding: 60px 80px; }
.about-hero h1 {
  font-family: var(--font-display); font-size: clamp(3rem, 6vw, 5rem);
  font-weight: 300; color: white; letter-spacing: 0.1em;
}
.about-story {
  max-width: 1440px; margin: auto; padding: 100px 80px;
  display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
}
.about-story img {
  width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: var(--radius);
}
.about-text-block h2 {
  font-family: var(--font-display); font-size: 2.4rem; font-weight: 300;
  letter-spacing: 0.04em; color: var(--black); margin-bottom: 24px; line-height: 1.2;
}
.about-text-block p {
  font-size: 0.9rem; line-height: 1.9; color: var(--mid); margin-bottom: 16px;
}
.values-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px;
  background: var(--border);
}
.value-card {
  background: var(--white); padding: 48px 36px;
  transition: background var(--transition);
}
.value-card:hover { background: var(--offwhite); }
.value-num {
  font-family: var(--font-display); font-size: 3rem; font-weight: 300;
  color: var(--gold); opacity: 0.4; margin-bottom: 16px; line-height: 1;
}
.value-title {
  font-family: var(--font-display); font-size: 1.5rem; font-weight: 300;
  color: var(--black); margin-bottom: 12px; letter-spacing: 0.04em;
}
.value-text { font-size: 0.835rem; line-height: 1.8; color: var(--mid); }

/* ========== CONTACT PAGE ========== */
.contact-layout {
  max-width: 1440px; margin: auto; padding: 80px;
  display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: start;
}
.contact-info-block h2 {
  font-family: var(--font-display); font-size: 2.6rem; font-weight: 300;
  letter-spacing: 0.04em; color: var(--black); margin-bottom: 20px;
}
.contact-info-block p {
  font-size: 0.875rem; line-height: 1.8; color: var(--mid); margin-bottom: 36px;
}
.contact-items { display: flex; flex-direction: column; gap: 24px; margin-bottom: 40px; }
.contact-item { display: flex; gap: 16px; align-items: flex-start; }
.contact-icon {
  width: 42px; height: 42px; background: var(--offwhite);
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  border-radius: var(--radius);
}
.contact-icon svg { width: 18px; height: 18px; color: var(--gold); }
.contact-item-label { font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--mid); margin-bottom: 4px; }
.contact-item-value { font-size: 0.875rem; color: var(--black); }
.social-links { display: flex; gap: 12px; }
.social-link {
  width: 40px; height: 40px; border: 1px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  border-radius: var(--radius); transition: all var(--transition);
}
.social-link:hover { border-color: var(--gold); background: var(--gold); color: white; }
.social-link svg { width: 16px; height: 16px; }
.contact-form { background: var(--offwhite); padding: 48px; border-radius: var(--radius); }
.form-title {
  font-family: var(--font-display); font-size: 1.8rem; font-weight: 300;
  color: var(--black); margin-bottom: 28px; letter-spacing: 0.04em;
}
.form-group { margin-bottom: 20px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-label {
  display: block; font-size: 0.68rem; letter-spacing: 0.14em;
  text-transform: uppercase; font-weight: 600; color: var(--black); margin-bottom: 8px;
}
.form-input {
  width: 100%; padding: 13px 16px; border: 1px solid var(--border);
  background: white; font-size: 0.85rem; color: var(--black);
  border-radius: var(--radius); transition: border-color var(--transition);
}
.form-input:focus { border-color: var(--gold); }
.form-input::placeholder { color: var(--mid); }
textarea.form-input { resize: vertical; min-height: 120px; }
.form-submit {
  width: 100%; padding: 16px; background: var(--black); color: white;
  font-size: 0.73rem; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 500;
  border-radius: var(--radius); transition: background var(--transition); cursor: pointer;
}
.form-submit:hover { background: var(--gold); }
.map-placeholder {
  height: 220px; background: var(--offwhite);
  display: flex; align-items: center; justify-content: center;
  border: 1px solid var(--border); border-radius: var(--radius);
  margin-top: 28px; color: var(--mid); font-size: 0.8rem;
  flex-direction: column; gap: 8px;
}
.map-placeholder svg { width: 32px; height: 32px; color: var(--gold); opacity: 0.6; }

/* ========== CART DRAWER ========== */
.cart-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.5);
  z-index: 950; opacity: 0; visibility: hidden;
  transition: opacity var(--transition), visibility var(--transition);
}
.cart-overlay.open { opacity: 1; visibility: visible; }
.cart-drawer {
  position: fixed; top: 0; right: 0; bottom: 0; width: 420px;
  background: var(--white); z-index: 960;
  transform: translateX(100%);
  transition: transform 0.4s cubic-bezier(0.77,0,0.175,1);
  display: flex; flex-direction: column;
  box-shadow: var(--shadow-lg);
}
.cart-drawer.open { transform: translateX(0); }
.cart-drawer-header {
  padding: 24px 28px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
}
.cart-drawer-title {
  font-family: var(--font-display); font-size: 1.6rem; font-weight: 300;
  letter-spacing: 0.08em;
}
.cart-close {
  width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
  border-radius: var(--radius); transition: background var(--transition); cursor: pointer;
}
.cart-close:hover { background: var(--offwhite); }
.cart-close svg { width: 18px; height: 18px; }
.cart-items { flex: 1; overflow-y: auto; padding: 24px 28px; }
.cart-item {
  display: flex; gap: 16px; padding-bottom: 20px; margin-bottom: 20px;
  border-bottom: 1px solid var(--border);
}
.cart-item-img {
  width: 80px; height: 100px; object-fit: cover; border-radius: var(--radius);
  background: var(--offwhite); flex-shrink: 0;
}
.cart-item-name {
  font-family: var(--font-display); font-size: 1rem; font-weight: 300; margin-bottom: 4px;
}
.cart-item-meta { font-size: 0.73rem; color: var(--mid); margin-bottom: 10px; }
.cart-item-price { font-size: 0.9rem; font-weight: 500; }
.cart-item-remove {
  font-size: 0.65rem; letter-spacing: 0.1em; text-transform: uppercase;
  color: var(--mid); text-decoration: underline; cursor: pointer;
  transition: color var(--transition);
}
.cart-item-remove:hover { color: #c0392b; }
.cart-footer { padding: 24px 28px; border-top: 1px solid var(--border); }
.cart-subtotal {
  display: flex; justify-content: space-between; align-items: center;
  font-size: 0.875rem; margin-bottom: 6px;
}
.cart-subtotal-total { font-weight: 600; font-size: 1.1rem; }
.cart-sub-note { font-size: 0.72rem; color: var(--mid); margin-bottom: 20px; }
.coupon-row {
  display: flex; gap: 8px; margin-bottom: 16px;
}
.coupon-row input {
  flex: 1; border: 1px solid var(--border); padding: 10px 14px;
  font-size: 0.8rem; border-radius: var(--radius); transition: border-color var(--transition);
}
.coupon-row input:focus { border-color: var(--gold); }
.coupon-row button {
  padding: 10px 16px; background: var(--offwhite); font-size: 0.68rem;
  letter-spacing: 0.12em; text-transform: uppercase; border-radius: var(--radius);
  transition: background var(--transition);
}
.coupon-row button:hover { background: var(--border); }
.checkout-btn {
  width: 100%; padding: 16px; background: var(--gold); color: white;
  font-size: 0.73rem; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 500;
  border-radius: var(--radius); transition: background var(--transition); margin-bottom: 10px;
}
.checkout-btn:hover { background: var(--gold-light); }
.continue-btn {
  width: 100%; padding: 14px; border: 1px solid var(--border);
  font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase;
  border-radius: var(--radius); transition: all var(--transition);
}
.continue-btn:hover { border-color: var(--black); background: var(--offwhite); }

/* ========== AI RECOMMENDATIONS ========== */
.ai-reco-section { background: var(--offwhite); padding: 80px 40px; }
.ai-reco-inner {
  max-width: 1440px; margin: auto;
}
.ai-badge {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 6px 14px; background: var(--black); color: var(--gold-light);
  font-size: 0.66rem; letter-spacing: 0.18em; text-transform: uppercase;
  border-radius: 100px; margin-bottom: 20px;
}
.ai-badge svg { width: 14px; height: 14px; }
.ai-reco-prompt {
  display: flex; gap: 0; max-width: 600px;
  border: 1px solid var(--border); background: white; border-radius: var(--radius);
  overflow: hidden; margin-bottom: 40px;
}
.ai-reco-prompt input {
  flex: 1; padding: 14px 20px; font-size: 0.85rem; color: var(--black);
  border: none; background: transparent;
}
.ai-reco-prompt input::placeholder { color: var(--mid); }
.ai-reco-prompt button {
  padding: 14px 22px; background: var(--gold); color: white;
  font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase;
  transition: background var(--transition); white-space: nowrap;
}
.ai-reco-prompt button:hover { background: var(--gold-light); }
.ai-chips { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 32px; }
.ai-chip {
  padding: 8px 16px; border: 1px solid var(--border); background: white;
  font-size: 0.75rem; border-radius: 100px; cursor: pointer;
  transition: all var(--transition);
}
.ai-chip:hover, .ai-chip.active { background: var(--black); color: white; border-color: var(--black); }
#ai-result { min-height: 40px; font-size: 0.85rem; color: var(--mid); line-height: 1.7; }

/* ========== FOOTER ========== */
.footer {
  background: var(--black); color: rgba(255,255,255,0.6);
  padding: 80px 80px 40px;
}
.footer-grid {
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 60px; margin-bottom: 60px;
}
.footer-brand .logo-f {
  font-family: var(--font-display); font-size: 2.2rem; font-weight: 300;
  color: white; letter-spacing: 0.3em; text-transform: uppercase;
  margin-bottom: 16px;
}
.footer-brand .logo-f span { color: var(--gold); }
.footer-brand p { font-size: 0.835rem; line-height: 1.8; max-width: 280px; margin-bottom: 24px; }
.footer-social { display: flex; gap: 10px; }
.footer-social a {
  width: 36px; height: 36px; border: 1px solid rgba(255,255,255,0.15);
  display: flex; align-items: center; justify-content: center;
  border-radius: var(--radius); transition: all var(--transition); color: rgba(255,255,255,0.6);
}
.footer-social a:hover { border-color: var(--gold); color: var(--gold-light); }
.footer-social a svg { width: 16px; height: 16px; }
.footer-col h4 {
  font-size: 0.68rem; letter-spacing: 0.2em; text-transform: uppercase;
  color: white; font-weight: 600; margin-bottom: 20px;
}
.footer-col ul li { margin-bottom: 10px; }
.footer-col ul li a {
  font-size: 0.82rem; transition: color var(--transition);
}
.footer-col ul li a:hover { color: var(--gold-light); }
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.08); padding-top: 28px;
  display: flex; justify-content: space-between; align-items: center; flex-wrap: gap;
  gap: 16px;
}
.footer-bottom-left { font-size: 0.75rem; }
.footer-bottom-right { display: flex; gap: 12px; }
.payment-badge {
  background: rgba(255,255,255,0.08); padding: 6px 12px;
  border-radius: 4px; font-size: 0.65rem; letter-spacing: 0.1em;
  text-transform: uppercase; color: rgba(255,255,255,0.5);
}

/* ========== PAGE TABS ========== */
.page { display: none; }
.page.active { display: block; }

/* ========== STAT NUMBERS ========== */
.stats-section { background: var(--offwhite); padding: 60px 80px; }
.stats-grid {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 0; max-width: 1440px; margin: auto;
  border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden;
}
.stat-card {
  padding: 40px 32px; text-align: center;
  border-right: 1px solid var(--border);
}
.stat-card:last-child { border-right: none; }
.stat-num {
  font-family: var(--font-display); font-size: 3.2rem; font-weight: 300;
  color: var(--black); line-height: 1; margin-bottom: 8px;
}
.stat-num span { color: var(--gold); }
.stat-label {
  font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase;
  color: var(--mid);
}

/* ========== TOAST ========== */
.toast {
  position: fixed; bottom: 28px; right: 28px; z-index: 1000;
  background: var(--black); color: white;
  padding: 14px 22px; border-radius: var(--radius);
  font-size: 0.8rem; letter-spacing: 0.06em;
  display: flex; align-items: center; gap: 10px;
  transform: translateY(100px); opacity: 0;
  transition: transform 0.4s ease, opacity 0.4s ease;
  box-shadow: var(--shadow-lg);
}
.toast.show { transform: translateY(0); opacity: 1; }
.toast-icon { color: var(--gold); }
.toast-icon svg { width: 16px; height: 16px; }

/* ========== QUICK VIEW MODAL ========== */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.6);
  z-index: 980; opacity: 0; visibility: hidden;
  transition: opacity var(--transition), visibility var(--transition);
  display: flex; align-items: center; justify-content: center;
}
.modal-overlay.open { opacity: 1; visibility: visible; }
.quick-view-modal {
  background: white; border-radius: var(--radius);
  width: 90%; max-width: 880px; max-height: 90vh; overflow-y: auto;
  display: grid; grid-template-columns: 1fr 1fr;
  transform: scale(0.95); transition: transform 0.3s ease;
}
.modal-overlay.open .quick-view-modal { transform: scale(1); }
.qv-img {
  aspect-ratio: 3/4; object-fit: cover;
  border-radius: var(--radius) 0 0 var(--radius);
}
.qv-content { padding: 40px; }
.modal-close {
  position: absolute; top: 16px; right: 16px;
  width: 36px; height: 36px; background: white; border-radius: 50%;
  display: flex; align-items: center; justify-content: center; cursor: pointer;
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
}
.modal-close svg { width: 16px; height: 16px; }

/* ========== LOGIN MODAL ========== */
.login-modal {
  background: white; border-radius: var(--radius);
  width: 90%; max-width: 480px; padding: 48px;
  transform: scale(0.95); transition: transform 0.3s ease;
}
.modal-overlay.open .login-modal { transform: scale(1); }
.login-title {
  font-family: var(--font-display); font-size: 2rem; font-weight: 300;
  letter-spacing: 0.06em; text-align: center; margin-bottom: 6px;
}
.login-sub { font-size: 0.8rem; color: var(--mid); text-align: center; margin-bottom: 32px; }
.login-tabs { display: flex; border-bottom: 1px solid var(--border); margin-bottom: 28px; }
.login-tab {
  flex: 1; padding: 10px; text-align: center;
  font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase;
  cursor: pointer; color: var(--mid); transition: color var(--transition);
  border-bottom: 2px solid transparent; margin-bottom: -1px;
}
.login-tab.active { color: var(--gold); border-bottom-color: var(--gold); }
.or-divider {
  display: flex; align-items: center; gap: 14px; margin: 20px 0;
  font-size: 0.72rem; color: var(--mid);
}
.or-divider::before, .or-divider::after {
  content: ''; flex: 1; height: 1px; background: var(--border);
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1200px) {
  .products-grid { grid-template-columns: repeat(3, 1fr); }
  .footer-grid { grid-template-columns: 1.5fr 1fr 1fr; }
  .footer-grid .footer-col:last-child { grid-column: 1 / -1; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .stat-card:nth-child(2) { border-right: none; }
  .stat-card:nth-child(3), .stat-card:nth-child(4) { border-top: 1px solid var(--border); }
}
@media (max-width: 1024px) {
  .nav-inner { padding: 0 24px; }
  .nav-left { display: none; }
  .nav-search { display: none; }
  .hamburger { display: flex; }
  .hero-content { padding: 0 40px 80px; }
  .hero-image { width: 50%; }
  .collections-grid { grid-template-columns: 1fr 1fr; }
  .coll-card:first-child { grid-row: auto; grid-column: 1 / -1; }
  .product-detail { grid-template-columns: 1fr; gap: 40px; padding: 40px; }
  .product-images { position: static; }
  .about-story { grid-template-columns: 1fr; gap: 40px; padding: 60px 40px; }
  .contact-layout { grid-template-columns: 1fr; padding: 60px 40px; }
  .shop-layout { grid-template-columns: 1fr; }
  .filters-panel { position: static; }
  .promo-banner { padding: 60px 40px; }
  .promo-image { display: none; }
  .insta-grid { grid-template-columns: repeat(3, 1fr); }
  .footer { padding: 60px 40px 32px; }
  .footer-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 768px) {
  .hero-image { display: none; }
  .hero-content { padding: 0 24px 60px; }
  .hero-title { font-size: clamp(2.4rem, 9vw, 4rem); }
  .products-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
  .reviews-grid { grid-template-columns: 1fr; }
  .collections-grid { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: 1fr 1fr; }
  .insta-grid { grid-template-columns: repeat(3, 1fr); }
  .trust-items { flex-wrap: wrap; gap: 12px; }
  .trust-item { border-right: none; padding: 4px 16px; }
  .section { padding: 60px 20px; }
  .section-sm { padding: 40px 20px; }
  .newsletter-section { padding: 60px 20px; }
  .stats-section { padding: 40px 20px; }
  .newsletter-form { flex-direction: column; }
  .newsletter-form input { padding: 14px; }
  .newsletter-form button { padding: 14px; }
  .promo-banner { padding: 48px 24px; }
  .cart-drawer { width: 100%; }
  .quick-view-modal { grid-template-columns: 1fr; max-height: 95vh; }
  .qv-img { aspect-ratio: 16/9; border-radius: var(--radius) var(--radius) 0 0; }
  .qv-content { padding: 24px; }
  .shop-hero { padding: 40px 24px; }
  .shop-layout { padding: 40px 20px; }
  .footer { padding: 48px 24px 28px; }
  .footer-grid { grid-template-columns: 1fr; gap: 36px; }
  .footer-bottom { flex-direction: column; text-align: center; }
  .about-hero-content { padding: 40px 24px; }
  .contact-layout { padding: 40px 20px; }
  .promo-banner { flex-direction: column; }
  .nav-inner { height: 60px; }
}
@media (max-width: 480px) {
  .products-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
  .insta-grid { grid-template-columns: repeat(3, 1fr); }
  .hero { height: 100svh; }
}

/* ========== ANIMATIONS ========== */
.fade-up {
  opacity: 0; transform: translateY(30px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}
.fade-up.visible { opacity: 1; transform: translateY(0); }
.fade-in {
  opacity: 0; transition: opacity 0.7s ease;
}
.fade-in.visible { opacity: 1; }

</style>
</head>
<body>

<!-- LOADER -->
<div id="loader">
  <div class="loader-logo">Chaamak</div>
  <div class="loader-bar"></div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <span class="toast-icon">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
  </span>
  <span id="toast-msg">Item added to cart</span>
</div>

<!-- MOBILE MENU -->
<nav class="mobile-menu" id="mobileMenu">
  <span class="close-menu" onclick="closeMobileMenu()">✕</span>
  <a href="#" onclick="showPage('home'); closeMobileMenu()">Home</a>
  <a href="#" onclick="showPage('shop'); closeMobileMenu()">Shop</a>
  <a href="#" onclick="showPage('product'); closeMobileMenu()">New In</a>
  <a href="#" onclick="showPage('about'); closeMobileMenu()">About</a>
  <a href="#" onclick="showPage('contact'); closeMobileMenu()">Contact</a>
</nav>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-drawer-header">
    <div class="cart-drawer-title">Your Cart <span style="font-size:0.75rem;color:var(--mid);font-family:var(--font-body);font-weight:400;">(3)</span></div>
    <div class="cart-close" onclick="closeCart()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </div>
  </div>
  <div class="cart-items">
    <div class="cart-item">
      <img class="cart-item-img" src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=200&auto=format" alt="Aura Silk Dress">
      <div>
        <div class="cart-item-name">Aura Silk Dress</div>
        <div class="cart-item-meta">Size: M · Color: Ivory</div>
        <div class="cart-item-price">PKR 8,500</div>
        <div class="cart-item-remove">Remove</div>
      </div>
    </div>
    <div class="cart-item">
      <img class="cart-item-img" src="https://images.unsplash.com/photo-1598554747436-c9293d6a588f?w=200&auto=format" alt="Noir Blazer">
      <div>
        <div class="cart-item-name">Noir Structured Blazer</div>
        <div class="cart-item-meta">Size: S · Color: Black</div>
        <div class="cart-item-price">PKR 14,900</div>
        <div class="cart-item-remove">Remove</div>
      </div>
    </div>
    <div class="cart-item">
      <img class="cart-item-img" src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=200&auto=format" alt="Velvet Trousers">
      <div>
        <div class="cart-item-name">Velvet Wide-Leg Trousers</div>
        <div class="cart-item-meta">Size: M · Color: Burgundy</div>
        <div class="cart-item-price">PKR 6,200</div>
        <div class="cart-item-remove">Remove</div>
      </div>
    </div>
  </div>
  <div class="cart-footer">
    <div class="cart-subtotal"><span>Subtotal</span><span>PKR 29,600</span></div>
    <div class="cart-subtotal cart-subtotal-total"><span>Total</span><span>PKR 29,600</span></div>
    <div class="cart-sub-note">Shipping calculated at checkout · Free over PKR 5,000</div>
    <div class="coupon-row">
      <input type="text" placeholder="Enter coupon code">
      <button>Apply</button>
    </div>
    <button class="checkout-btn">Proceed to Checkout</button>
    <button class="continue-btn" onclick="closeCart()">Continue Shopping</button>
  </div>
</div>

<!-- QUICK VIEW MODAL -->
<div class="modal-overlay" id="quickViewModal" onclick="if(event.target===this)closeModal('quickViewModal')">
  <div class="quick-view-modal">
    <img class="qv-img" src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=600&auto=format" alt="">
    <div class="qv-content">
      <div class="product-detail-eyebrow">Summer Collection</div>
      <div class="product-detail-name">Aura Silk Dress</div>
      <div class="product-detail-price">
        <span class="price-main">PKR 8,500</span>
        <span class="price-old-d">PKR 12,000</span>
        <span class="price-save">Save 29%</span>
      </div>
      <p style="font-size:0.855rem;line-height:1.8;color:var(--mid);margin-bottom:20px;">Effortlessly elegant in 100% pure silk. The Aura Dress drapes beautifully on all body types with a timeless silhouette designed for the modern woman.</p>
      <div class="option-label">Size <span style="color:var(--gold);cursor:pointer;">Size Guide →</span></div>
      <div class="size-grid" style="margin-bottom:20px;">
        <div class="size-opt">XS</div>
        <div class="size-opt active">S</div>
        <div class="size-opt">M</div>
        <div class="size-opt">L</div>
        <div class="size-opt unavailable">XL</div>
      </div>
      <button class="btn-buy btn-buy-gold" style="display:flex;width:100%;justify-content:center;padding:15px;" onclick="addToCart(); closeModal('quickViewModal')">
        Add to Cart
      </button>
      <button onclick="showPage('product')" style="width:100%;margin-top:8px;padding:12px;border:1px solid var(--border);font-size:0.7rem;letter-spacing:0.14em;text-transform:uppercase;border-radius:2px;transition:all 0.3s;cursor:pointer;">View Full Details</button>
    </div>
    <div class="modal-close" onclick="closeModal('quickViewModal')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </div>
  </div>
</div>

<!-- LOGIN MODAL -->
<div class="modal-overlay" id="loginModal" onclick="if(event.target===this)closeModal('loginModal')">
  <div class="login-modal">
    <div class="login-title">Welcome Back</div>
    <div class="login-sub">Sign in to access your account, wishlist & orders</div>
    <div class="login-tabs">
      <div class="login-tab active" onclick="switchLoginTab(this,'sign-in')">Sign In</div>
      <div class="login-tab" onclick="switchLoginTab(this,'register')">Register</div>
    </div>
    <div id="sign-in">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input class="form-input" type="email" placeholder="hello@example.com">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" type="password" placeholder="••••••••">
      </div>
      <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
        <a href="#" style="font-size:0.75rem;color:var(--gold);">Forgot Password?</a>
      </div>
      <button class="form-submit" onclick="closeModal('loginModal'); showToast('Signed in successfully!')">Sign In</button>
    </div>
    <div id="register" style="display:none;">
      <div class="form-row">
        <div class="form-group"><label class="form-label">First Name</label><input class="form-input" placeholder="Ayesha"></div>
        <div class="form-group"><label class="form-label">Last Name</label><input class="form-input" placeholder="Khan"></div>
      </div>
      <div class="form-group"><label class="form-label">Email Address</label><input class="form-input" type="email" placeholder="hello@example.com"></div>
      <div class="form-group"><label class="form-label">Password</label><input class="form-input" type="password" placeholder="••••••••"></div>
      <button class="form-submit" onclick="closeModal('loginModal'); showToast('Account created! Welcome to Chaamak.')">Create Account</button>
    </div>
    <div class="or-divider">or continue with</div>
    <div style="display:flex;gap:10px;">
      <button style="flex:1;padding:12px;border:1px solid var(--border);border-radius:2px;font-size:0.75rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:background 0.3s;" onmouseover="this.style.background='var(--offwhite)'" onmouseout="this.style.background='white'">
        <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
        Google
      </button>
      <button style="flex:1;padding:12px;border:1px solid var(--border);border-radius:2px;font-size:0.75rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:background 0.3s;" onmouseover="this.style.background='var(--offwhite)'" onmouseout="this.style.background='white'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        Facebook
      </button>
    </div>
    <div class="modal-close" onclick="closeModal('loginModal')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </div>
  </div>
</div>

<!-- ============ NAVBAR ============ -->
<div class="announce-bar">
  Free shipping on orders over PKR 5,000 · Use code <span>CHAAMAK20</span> for 20% off your first order
</div>
<header class="navbar" id="navbar">
  <div class="nav-inner">
    <nav class="nav-left">
      <a class="nav-link" href="#" onclick="showPage('home')">Home</a>
      <a class="nav-link" href="#" onclick="showPage('shop')">Shop</a>
      <a class="nav-link" href="#" onclick="showPage('shop')">Collections</a>
      <a class="nav-link" href="#" onclick="showPage('about')">About</a>
      <a class="nav-link" href="#" onclick="showPage('contact')">Contact</a>
    </nav>
    <a class="nav-logo" href="#" onclick="showPage('home')">Chaamak</a>
    <div class="nav-right">
      <div class="nav-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:14px;height:14px;color:var(--mid);stroke-width:2;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input type="text" placeholder="Search styles…">
      </div>
      <div class="nav-icon" onclick="openModal('loginModal')" title="Account">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
      </div>
      <div class="nav-icon" title="Wishlist" onclick="showToast('Wishlist feature — save your favourites!')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
      </div>
      <div class="nav-icon" onclick="openCart()" title="Cart" style="position:relative;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
        <div class="cart-badge">3</div>
      </div>
      <div class="hamburger" onclick="openMobileMenu()">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
</header>

<!-- ============================================================ -->
<!-- HOME PAGE -->
<!-- ============================================================ -->
<div id="page-home" class="page active">

  <!-- HERO -->
  <section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-pattern"></div>
    <div class="hero-image"></div>
    <div class="hero-content">
      <div class="hero-eyebrow">New Collection — Summer 2025</div>
      <h1 class="hero-title">Wear Your<br><em>Confidence</em><br>with Chaamak</h1>
      <p class="hero-subtitle">Curated fashion for the bold and the elegant. Explore collections crafted for those who know that style is a form of self-expression.</p>
      <div class="hero-actions">
        <a href="#" class="btn-primary" onclick="showPage('shop')">
          Shop Now
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
        <a href="#" class="btn-outline" onclick="showPage('shop')">View Collections</a>
      </div>
    </div>
    <div class="hero-scroll">Scroll</div>
  </section>

  <!-- TRUST BAR -->
  <div class="trust-bar">
    <div class="trust-items">
      <div class="trust-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
        <span class="trust-item-text">Free Shipping</span>
      </div>
      <div class="trust-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
        <span class="trust-item-text">Easy Returns</span>
      </div>
      <div class="trust-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        <span class="trust-item-text">Secure Payments</span>
      </div>
      <div class="trust-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        <span class="trust-item-text">Authentic Quality</span>
      </div>
    </div>
  </div>

  <!-- COLLECTIONS -->
  <section class="section" style="padding-left:0;padding-right:0;padding-top:0;">
    <div class="section-header" style="padding:60px 40px 40px;">
      <div class="section-eyebrow">Curated For You</div>
      <h2 class="section-title">Our <em>Collections</em></h2>
      <p class="section-desc">From boardroom power to evening elegance — every piece tells your story.</p>
    </div>
    <div class="collections-grid">
      <div class="coll-card fade-in" onclick="showPage('shop')">
        <img class="coll-card-img" src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format" alt="Evening Collection" style="height:100%;min-height:600px;">
        <div class="coll-card-overlay">
          <div class="coll-eyebrow">Signature Series</div>
          <div class="coll-title">Evening<br>Luxe</div>
          <div class="coll-cta">Explore Collection</div>
        </div>
      </div>
      <div class="coll-card fade-in" onclick="showPage('shop')">
        <img class="coll-card-img" src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=600&auto=format" alt="Contemporary" style="height:100%;min-height:280px;">
        <div class="coll-card-overlay">
          <div class="coll-eyebrow">Modern Essentials</div>
          <div class="coll-title">Contemporary</div>
          <div class="coll-cta">Explore</div>
        </div>
      </div>
      <div class="coll-card fade-in" onclick="showPage('shop')">
        <img class="coll-card-img" src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&auto=format" alt="Street Style" style="height:100%;min-height:280px;">
        <div class="coll-card-overlay">
          <div class="coll-eyebrow">Urban Edge</div>
          <div class="coll-title">Street Style</div>
          <div class="coll-cta">Explore</div>
        </div>
      </div>
      <div class="coll-card fade-in" onclick="showPage('shop')">
        <img class="coll-card-img" src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&auto=format" alt="Bridal" style="height:100%;min-height:280px;">
        <div class="coll-card-overlay">
          <div class="coll-eyebrow">Special Occasions</div>
          <div class="coll-title">Bridal &<br>Festive</div>
          <div class="coll-cta">Explore</div>
        </div>
      </div>
      <div class="coll-card fade-in" onclick="showPage('shop')">
        <img class="coll-card-img" src="https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&auto=format" alt="Casual" style="height:100%;min-height:280px;">
        <div class="coll-card-overlay">
          <div class="coll-eyebrow">Daily Chic</div>
          <div class="coll-title">Casual<br>Comfort</div>
          <div class="coll-cta">Explore</div>
        </div>
      </div>
    </div>
  </section>

  <!-- MARQUEE -->
  <div class="marquee-section">
    <div class="marquee-track" id="marqueeTrack">
      <span class="marquee-item"><span>★</span> New Arrivals Every Friday</span>
      <span class="marquee-item"><span>✦</span> Free Express Shipping on PKR 5000+</span>
      <span class="marquee-item"><span>★</span> Summer Collection 2025 — Now Live</span>
      <span class="marquee-item"><span>✦</span> Use Code CHAAMAK20 for 20% Off</span>
      <span class="marquee-item"><span>★</span> 30-Day Free Returns</span>
      <span class="marquee-item"><span>✦</span> Premium Fabrics · Artisan Crafted</span>
      <span class="marquee-item"><span>★</span> New Arrivals Every Friday</span>
      <span class="marquee-item"><span>✦</span> Free Express Shipping on PKR 5000+</span>
      <span class="marquee-item"><span>★</span> Summer Collection 2025 — Now Live</span>
      <span class="marquee-item"><span>✦</span> Use Code CHAAMAK20 for 20% Off</span>
      <span class="marquee-item"><span>★</span> 30-Day Free Returns</span>
      <span class="marquee-item"><span>✦</span> Premium Fabrics · Artisan Crafted</span>
    </div>
  </div>

  <!-- NEW ARRIVALS -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <div class="section-eyebrow">Fresh Drops</div>
        <h2 class="section-title">New <em>Arrivals</em></h2>
        <p class="section-desc">The latest styles, just in. Be the first to wear what's trending.</p>
      </div>
      <div class="products-grid">
        <!-- Product 1 -->
        <div class="product-card fade-up" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=500&auto=format" alt="Aura Silk Dress">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500&auto=format" alt="Aura Silk Dress Alt">
            <div class="product-badges"><span class="badge badge-new">New</span></div>
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Dresses</div>
            <div class="product-name">Aura Silk Dress</div>
            <div class="product-price-row">
              <span class="product-price">PKR 8,500</span>
              <span class="product-price-old">PKR 12,000</span>
            </div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(48)</span></div>
            <div class="product-colors">
              <div class="color-dot active" style="background:#f5f0e8;"></div>
              <div class="color-dot" style="background:#1a1a1a;"></div>
              <div class="color-dot" style="background:#8b4513;"></div>
            </div>
          </div>
        </div>
        <!-- Product 2 -->
        <div class="product-card fade-up" style="transition-delay:0.1s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1598554747436-c9293d6a588f?w=500&auto=format" alt="Noir Blazer">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&auto=format" alt="Noir Blazer Alt">
            <div class="product-badges"><span class="badge badge-hot">Hot</span></div>
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Outerwear</div>
            <div class="product-name">Noir Structured Blazer</div>
            <div class="product-price-row">
              <span class="product-price">PKR 14,900</span>
            </div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(32)</span></div>
            <div class="product-colors">
              <div class="color-dot active" style="background:#0a0a0a;"></div>
              <div class="color-dot" style="background:#8a8080;"></div>
              <div class="color-dot" style="background:#2c3e50;"></div>
            </div>
          </div>
        </div>
        <!-- Product 3 -->
        <div class="product-card fade-up" style="transition-delay:0.2s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=500&auto=format" alt="Velvet Trousers">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?w=500&auto=format" alt="">
            <div class="product-badges"><span class="badge badge-sale">−30%</span></div>
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Bottoms</div>
            <div class="product-name">Velvet Wide-Leg Trousers</div>
            <div class="product-price-row">
              <span class="product-price">PKR 6,200</span>
              <span class="product-price-old">PKR 8,900</span>
            </div>
            <div class="product-stars"><span class="stars">★★★★☆</span><span class="product-reviews">(19)</span></div>
            <div class="product-colors">
              <div class="color-dot active" style="background:#6b2737;"></div>
              <div class="color-dot" style="background:#0a0a0a;"></div>
              <div class="color-dot" style="background:#1a3a5c;"></div>
            </div>
          </div>
        </div>
        <!-- Product 4 -->
        <div class="product-card fade-up" style="transition-delay:0.3s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=500&auto=format" alt="Golden Hour Set">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=500&auto=format" alt="">
            <div class="product-badges"><span class="badge badge-new">New</span></div>
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Co-ord Sets</div>
            <div class="product-name">Golden Hour Co-ord Set</div>
            <div class="product-price-row">
              <span class="product-price">PKR 16,500</span>
            </div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(61)</span></div>
            <div class="product-colors">
              <div class="color-dot active" style="background:#c9a96e;"></div>
              <div class="color-dot" style="background:#e8d5b0;"></div>
              <div class="color-dot" style="background:#6b4e2a;"></div>
            </div>
          </div>
        </div>
      </div>
      <div style="text-align:center;margin-top:48px;">
        <a href="#" class="btn-primary" onclick="showPage('shop')" style="display:inline-flex;">
          View All Products
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:8px;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- STATS -->
  <div class="stats-section">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-num">50<span>K+</span></div>
        <div class="stat-label">Happy Customers</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">800<span>+</span></div>
        <div class="stat-label">Premium Styles</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">4.9<span>★</span></div>
        <div class="stat-label">Average Rating</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">5<span>yr</span></div>
        <div class="stat-label">Crafting Excellence</div>
      </div>
    </div>
  </div>

  <!-- PROMO BANNER -->
  <section class="section" style="padding:0;background:var(--offwhite);">
    <div class="promo-banner">
      <div class="promo-content">
        <div class="promo-tag">Limited Time Offer</div>
        <div class="promo-title">Get <em>20% Off</em><br>Your First Order</div>
        <p class="promo-text">Join thousands of fashion lovers who've discovered their signature style with Chaamak. Use code below at checkout.</p>
        <div class="promo-code-box">
          <div class="promo-code">CHAAMAK20</div>
          <div class="promo-copy" onclick="showToast('Code CHAAMAK20 copied!')">Copy</div>
        </div>
        <a href="#" class="btn-primary" onclick="showPage('shop')" style="display:inline-flex;">Shop the Sale</a>
      </div>
      <div class="promo-image"></div>
    </div>
  </section>

  <!-- BEST SELLERS -->
  <section class="section" style="background:var(--white);">
    <div class="container">
      <div class="section-header">
        <div class="section-eyebrow">Customer Favourites</div>
        <h2 class="section-title">Best <em>Sellers</em></h2>
      </div>
      <div class="products-grid">
        <div class="product-card fade-up" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1583496661160-fb5218c0fde1?w=500&auto=format" alt="">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1590720855329-cb21b7de42c3?w=500&auto=format" alt="">
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Tops</div>
            <div class="product-name">Pearl Button Satin Blouse</div>
            <div class="product-price-row"><span class="product-price">PKR 5,800</span></div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(94)</span></div>
          </div>
        </div>
        <div class="product-card fade-up" style="transition-delay:0.1s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1618932260643-eee4a2f652a6?w=500&auto=format" alt="">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1532453288672-3a27e9be9efd?w=500&auto=format" alt="">
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Dresses</div>
            <div class="product-name">Midnight Wrap Dress</div>
            <div class="product-price-row"><span class="product-price">PKR 9,200</span><span class="product-price-old">PKR 13,500</span></div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(127)</span></div>
          </div>
        </div>
        <div class="product-card fade-up" style="transition-delay:0.2s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=500&auto=format" alt="">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1511401139252-f158d3209c17?w=500&auto=format" alt="">
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Accessories</div>
            <div class="product-name">Sculpted Belt — Gold</div>
            <div class="product-price-row"><span class="product-price">PKR 3,400</span></div>
            <div class="product-stars"><span class="stars">★★★★☆</span><span class="product-reviews">(53)</span></div>
          </div>
        </div>
        <div class="product-card fade-up" style="transition-delay:0.3s" onclick="showPage('product')">
          <div class="product-img-wrap">
            <img class="product-img" src="https://images.unsplash.com/photo-1525845859779-54d477ff291f?w=500&auto=format" alt="">
            <img class="product-img-alt" src="https://images.unsplash.com/photo-1616174536416-ad8c81d2b7b8?w=500&auto=format" alt="">
            <div class="product-wishlist" onclick="event.stopPropagation(); showToast('Added to Wishlist!')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div class="product-actions">
              <button class="btn-atc" onclick="event.stopPropagation(); addToCart()">Add to Cart</button>
              <button class="btn-wishlist" onclick="event.stopPropagation(); openModal('quickViewModal')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
            </div>
          </div>
          <div class="product-info">
            <div class="product-cat">Outerwear</div>
            <div class="product-name">Cashmere Longline Coat</div>
            <div class="product-price-row"><span class="product-price">PKR 28,000</span></div>
            <div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(41)</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- AI RECOMMENDATIONS -->
  <section class="ai-reco-section">
    <div class="ai-reco-inner">
      <div class="section-header" style="text-align:left;margin-bottom:36px;">
        <div class="ai-badge">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          AI Stylist
        </div>
        <h2 class="section-title" style="text-align:left;">Your Personal <em>Style Advisor</em></h2>
        <p class="section-desc" style="text-align:left;margin-left:0;">Tell our AI what you're looking for and get personalised fashion recommendations instantly.</p>
      </div>
      <div class="ai-chips">
        <div class="ai-chip active" onclick="askAI(this,'What are the best outfits for a Pakistani wedding?')">Wedding Outfits</div>
        <div class="ai-chip" onclick="askAI(this,'Recommend office wear for a professional woman')">Office Wear</div>
        <div class="ai-chip" onclick="askAI(this,'What casual outfits are trending this summer?')">Summer Casual</div>
        <div class="ai-chip" onclick="askAI(this,'Suggest a complete evening look for a dinner party')">Evening Look</div>
        <div class="ai-chip" onclick="askAI(this,'What are the best co-ord sets for a birthday party?')">Birthday Party</div>
      </div>
      <div class="ai-reco-prompt">
        <input type="text" id="aiInput" placeholder="Ask anything — 'What to wear to a beach wedding?'" value="What are the best outfits for a Pakistani wedding?">
        <button onclick="sendAIQuery()">Get Advice →</button>
      </div>
      <div id="ai-result" style="background:white;border:1px solid var(--border);padding:20px 24px;border-radius:2px;display:none;"></div>
    </div>
  </section>

  <!-- REVIEWS -->
  <section class="section" style="background:var(--white);">
    <div class="container">
      <div class="section-header">
        <div class="section-eyebrow">What They Say</div>
        <h2 class="section-title">Loved by <em>Thousands</em></h2>
        <p class="section-desc">Real reviews from our community of fashion lovers.</p>
      </div>
      <div class="reviews-grid">
        <div class="review-card fade-up">
          <div class="review-stars">★★★★★</div>
          <div class="review-text">"The Aura Silk Dress is absolutely stunning. The fabric is incredibly soft and the fit is perfect. I received so many compliments at my sister's wedding!"</div>
          <div class="reviewer">
            <div class="reviewer-avatar">A</div>
            <div>
              <div class="reviewer-name">Ayesha Malik</div>
              <div class="reviewer-date">Karachi · May 2025</div>
            </div>
            <div class="verified-badge">✓ Verified</div>
          </div>
        </div>
        <div class="review-card fade-up" style="transition-delay:0.1s">
          <div class="review-stars">★★★★★</div>
          <div class="review-text">"Chaamak has completely changed how I dress. Their pieces are the perfect balance of modern and classic. The blazer I ordered fits like it was made for me."</div>
          <div class="reviewer">
            <div class="reviewer-avatar">S</div>
            <div>
              <div class="reviewer-name">Sara Ahmed</div>
              <div class="reviewer-date">Lahore · April 2025</div>
            </div>
            <div class="verified-badge">✓ Verified</div>
          </div>
        </div>
        <div class="review-card fade-up" style="transition-delay:0.2s">
          <div class="review-stars">★★★★★</div>
          <div class="review-text">"Fast delivery, beautiful packaging and the quality is even better in person. I'm obsessed with the Golden Hour Co-ord Set — wearing it to every event now!"</div>
          <div class="reviewer">
            <div class="reviewer-avatar">Z</div>
            <div>
              <div class="reviewer-name">Zara Khan</div>
              <div class="reviewer-date">Islamabad · June 2025</div>
            </div>
            <div class="verified-badge">✓ Verified</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- INSTAGRAM -->
  <section class="section-sm" style="padding-left:0;padding-right:0;padding-bottom:0;">
    <div class="section-header" style="padding:0 40px 32px;">
      <div class="section-eyebrow">Instagram</div>
      <h2 class="section-title">#Chaamak<em>Style</em></h2>
      <p class="section-desc">Tag us in your looks and get featured on our page.</p>
    </div>
    <div class="insta-grid">
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor" stroke-width="2"></rect><path fill="none" stroke="currentColor" stroke-width="2" d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line fill="none" stroke="currentColor" stroke-width="2" x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
      <div class="insta-item">
        <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&auto=format" alt="">
        <div class="insta-item-overlay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></div>
      </div>
    </div>
  </section>

  <!-- NEWSLETTER -->
  <div class="newsletter-section">
    <div class="section-eyebrow" style="color:var(--gold);">Stay In The Loop</div>
    <h2 class="newsletter-title">Join the Chaamak <em>Inner Circle</em></h2>
    <p class="newsletter-desc">Get first access to new collections, exclusive offers, and style tips delivered to your inbox.</p>
    <div class="newsletter-form">
      <input type="email" placeholder="Your email address">
      <button onclick="showToast('Welcome to the inner circle! ✦')">Subscribe</button>
    </div>
    <div class="newsletter-perks">
      <span class="nl-perk">Early Access</span>
      <span class="nl-perk">Exclusive Deals</span>
      <span class="nl-perk">Style Guides</span>
      <span class="nl-perk">No Spam, Ever</span>
    </div>
  </div>

</div><!-- end home page -->

<!-- ============================================================ -->
<!-- SHOP PAGE -->
<!-- ============================================================ -->
<div id="page-shop" class="page">
  <div class="shop-hero">
    <h1>All Collections</h1>
    <div class="breadcrumb">Home <span>›</span> Shop</div>
  </div>
  <div class="shop-layout">
    <!-- Filters -->
    <aside class="filters-panel">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <div style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;font-weight:600;">Filters</div>
        <div style="font-size:0.72rem;color:var(--gold);cursor:pointer;">Clear All</div>
      </div>
      <div class="filter-group">
        <div class="filter-title">Category</div>
        <div class="filter-options">
          <label class="filter-opt"><input type="checkbox" checked> Dresses (24)</label>
          <label class="filter-opt"><input type="checkbox"> Tops (18)</label>
          <label class="filter-opt"><input type="checkbox"> Outerwear (12)</label>
          <label class="filter-opt"><input type="checkbox"> Bottoms (16)</label>
          <label class="filter-opt"><input type="checkbox"> Co-ord Sets (8)</label>
          <label class="filter-opt"><input type="checkbox"> Accessories (22)</label>
        </div>
      </div>
      <div class="filter-group">
        <div class="filter-title">Size</div>
        <div class="size-filters">
          <div class="size-btn active">XS</div>
          <div class="size-btn">S</div>
          <div class="size-btn">M</div>
          <div class="size-btn">L</div>
          <div class="size-btn">XL</div>
          <div class="size-btn">XXL</div>
        </div>
      </div>
      <div class="filter-group">
        <div class="filter-title">Color</div>
        <div class="color-filters">
          <div class="color-filter active" style="background:#0a0a0a;" title="Black"></div>
          <div class="color-filter" style="background:#f7f5f0;" title="White"></div>
          <div class="color-filter" style="background:#c9a96e;" title="Gold"></div>
          <div class="color-filter" style="background:#6b2737;" title="Burgundy"></div>
          <div class="color-filter" style="background:#1a3a5c;" title="Navy"></div>
          <div class="color-filter" style="background:#5c4033;" title="Brown"></div>
          <div class="color-filter" style="background:#e8d5b0;" title="Cream"></div>
          <div class="color-filter" style="background:#7d6b8a;" title="Mauve"></div>
        </div>
      </div>
      <div class="filter-group">
        <div class="filter-title">Price Range (PKR)</div>
        <div class="price-range">
          <input class="price-input" type="number" placeholder="Min" value="1000">
          <span style="color:var(--mid);font-size:0.8rem;">to</span>
          <input class="price-input" type="number" placeholder="Max" value="30000">
        </div>
      </div>
      <div class="filter-group">
        <div class="filter-title">Rating</div>
        <div class="filter-options">
          <label class="filter-opt"><input type="checkbox" checked> ★★★★★ (5 stars)</label>
          <label class="filter-opt"><input type="checkbox"> ★★★★☆ (4+ stars)</label>
          <label class="filter-opt"><input type="checkbox"> ★★★☆☆ (3+ stars)</label>
        </div>
      </div>
      <button class="btn-primary" style="width:100%;justify-content:center;">Apply Filters</button>
    </aside>
    <!-- Products -->
    <div>
      <div class="shop-top-bar">
        <div style="font-size:0.8rem;color:var(--mid);">Showing <strong style="color:var(--black);">100</strong> products</div>
        <div style="display:flex;align-items:center;gap:16px;">
          <select class="sort-select">
            <option>Sort: Featured</option>
            <option>Price: Low to High</option>
            <option>Price: High to Low</option>
            <option>Newest First</option>
            <option>Best Rated</option>
            <option>Most Popular</option>
          </select>
          <div class="view-toggle">
            <div class="view-btn active" title="Grid view">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </div>
            <div class="view-btn" title="List view">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
            </div>
          </div>
        </div>
      </div>
      <div class="products-grid" style="grid-template-columns:repeat(3,1fr);">
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=400&auto=format" alt=""><div class="product-badges"><span class="badge badge-new">New</span></div><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Dresses</div><div class="product-name">Aura Silk Dress</div><div class="product-price-row"><span class="product-price">PKR 8,500</span><span class="product-price-old">PKR 12,000</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(48)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1598554747436-c9293d6a588f?w=400&auto=format" alt=""><div class="product-badges"><span class="badge badge-hot">Hot</span></div><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Outerwear</div><div class="product-name">Noir Structured Blazer</div><div class="product-price-row"><span class="product-price">PKR 14,900</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(32)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400&auto=format" alt=""><div class="product-badges"><span class="badge badge-sale">−30%</span></div><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Bottoms</div><div class="product-name">Velvet Wide-Leg Trousers</div><div class="product-price-row"><span class="product-price">PKR 6,200</span><span class="product-price-old">PKR 8,900</span></div><div class="product-stars"><span class="stars">★★★★☆</span><span class="product-reviews">(19)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Co-ord Sets</div><div class="product-name">Golden Hour Co-ord Set</div><div class="product-price-row"><span class="product-price">PKR 16,500</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(61)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1583496661160-fb5218c0fde1?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Tops</div><div class="product-name">Pearl Button Satin Blouse</div><div class="product-price-row"><span class="product-price">PKR 5,800</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(94)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1618932260643-eee4a2f652a6?w=400&auto=format" alt=""><div class="product-badges"><span class="badge badge-sale">−32%</span></div><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button><button class="btn-wishlist" onclick="event.stopPropagation();openModal('quickViewModal')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div></div><div class="product-info"><div class="product-cat">Dresses</div><div class="product-name">Midnight Wrap Dress</div><div class="product-price-row"><span class="product-price">PKR 9,200</span><span class="product-price-old">PKR 13,500</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(127)</span></div></div></div>
      </div>
      <div style="display:flex;justify-content:center;gap:8px;margin-top:48px;">
        <button style="width:38px;height:38px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem;border-radius:2px;transition:all 0.3s;" onmouseover="this.style.background='var(--black)';this.style.color='white'" onmouseout="this.style.background='';this.style.color=''">‹</button>
        <button style="width:38px;height:38px;background:var(--black);color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.78rem;border-radius:2px;border:1px solid var(--black);">1</button>
        <button style="width:38px;height:38px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.78rem;border-radius:2px;transition:all 0.3s;" onmouseover="this.style.background='var(--offwhite)'" onmouseout="this.style.background=''">2</button>
        <button style="width:38px;height:38px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.78rem;border-radius:2px;transition:all 0.3s;" onmouseover="this.style.background='var(--offwhite)'" onmouseout="this.style.background=''">3</button>
        <button style="width:38px;height:38px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.78rem;border-radius:2px;transition:all 0.3s;" onmouseover="this.style.background='var(--black)';this.style.color='white'" onmouseout="this.style.background='';this.style.color=''">›</button>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- PRODUCT DETAIL PAGE -->
<!-- ============================================================ -->
<div id="page-product" class="page">
  <div style="max-width:1440px;margin:0 auto;padding:24px 80px 0;" class="breadcrumb" style="justify-content:flex-start;">
    <a href="#" onclick="showPage('home')">Home</a> <span>›</span>
    <a href="#" onclick="showPage('shop')">Shop</a> <span>›</span>
    <span style="color:var(--black);">Aura Silk Dress</span>
  </div>
  <div class="product-detail">
    <!-- Images -->
    <div class="product-images">
      <div class="main-image">
        <img id="mainProductImg" src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=800&auto=format" alt="Aura Silk Dress">
      </div>
      <div class="thumb-grid">
        <div class="thumb active" onclick="switchImg(this,'https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=800&auto=format')"><img src="https://images.unsplash.com/photo-1594938298603-c8148c4b4357?w=200&auto=format" alt=""></div>
        <div class="thumb" onclick="switchImg(this,'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&auto=format')"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=200&auto=format" alt=""></div>
        <div class="thumb" onclick="switchImg(this,'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=800&auto=format')"><img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=200&auto=format" alt=""></div>
        <div class="thumb" onclick="switchImg(this,'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&auto=format')"><img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=200&auto=format" alt=""></div>
      </div>
    </div>
    <!-- Info -->
    <div class="product-detail-info">
      <div class="product-detail-eyebrow">Summer Collection 2025</div>
      <h1 class="product-detail-name">Aura Silk Dress</h1>
      <div class="product-stars" style="margin-bottom:16px;"><span class="stars" style="font-size:0.85rem;">★★★★★</span><span style="font-size:0.8rem;color:var(--mid);margin-left:6px;">4.9 (48 reviews)</span></div>
      <div class="product-detail-price">
        <span class="price-main">PKR 8,500</span>
        <span class="price-old-d">PKR 12,000</span>
        <span class="price-save">Save PKR 3,500</span>
      </div>
      <p class="product-detail-desc">Effortlessly elegant in 100% pure silk charmeuse, the Aura Dress drapes beautifully on all body types. A timeless silhouette with a subtle V-neck, empire waist, and fluid A-line skirt makes this a wardrobe essential for the modern woman. Machine washable. Made in Pakistan.</p>
      <div class="option-label">Color — <span>Ivory</span></div>
      <div class="color-swatches" style="margin-bottom:20px;">
        <div class="color-swatch active" style="background:#f5f0e8;" title="Ivory" onclick="this.parentNode.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active'));this.classList.add('active')"></div>
        <div class="color-swatch" style="background:#0a0a0a;" title="Midnight Black" onclick="this.parentNode.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active'));this.classList.add('active')"></div>
        <div class="color-swatch" style="background:#8b4513;" title="Cognac" onclick="this.parentNode.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active'));this.classList.add('active')"></div>
        <div class="color-swatch" style="background:#6b2737;" title="Burgundy" onclick="this.parentNode.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active'));this.classList.add('active')"></div>
      </div>
      <div class="option-label" style="margin-bottom:12px;">Size <span style="color:var(--gold);font-size:0.75rem;cursor:pointer;">View Size Guide →</span></div>
      <div class="size-grid">
        <div class="size-opt" onclick="this.parentNode.querySelectorAll('.size-opt:not(.unavailable)').forEach(s=>s.classList.remove('active'));this.classList.add('active')">XS</div>
        <div class="size-opt active" onclick="this.parentNode.querySelectorAll('.size-opt:not(.unavailable)').forEach(s=>s.classList.remove('active'));this.classList.add('active')">S</div>
        <div class="size-opt" onclick="this.parentNode.querySelectorAll('.size-opt:not(.unavailable)').forEach(s=>s.classList.remove('active'));this.classList.add('active')">M</div>
        <div class="size-opt" onclick="this.parentNode.querySelectorAll('.size-opt:not(.unavailable)').forEach(s=>s.classList.remove('active'));this.classList.add('active')">L</div>
        <div class="size-opt unavailable" title="Out of stock">XL</div>
        <div class="size-opt" onclick="this.parentNode.querySelectorAll('.size-opt:not(.unavailable)').forEach(s=>s.classList.remove('active'));this.classList.add('active')">XXL</div>
      </div>
      <div class="qty-row">
        <div class="option-label" style="margin-bottom:0;">Quantity</div>
        <div class="qty-ctrl">
          <div class="qty-btn" onclick="changeQty(-1)">−</div>
          <div class="qty-val" id="qtyVal">1</div>
          <div class="qty-btn" onclick="changeQty(1)">+</div>
        </div>
      </div>
      <div class="detail-actions">
        <button class="btn-buy btn-buy-gold" onclick="addToCart()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
          Add to Cart — PKR 8,500
        </button>
        <button class="btn-buy" onclick="showToast('Processing your order...')">Buy Now</button>
      </div>
      <div class="product-meta">
        <strong>SKU:</strong> CHK-SS25-AU001 &nbsp;·&nbsp; <strong>Category:</strong> Dresses &nbsp;·&nbsp; <strong>In Stock:</strong> 14 remaining<br>
        <strong>Material:</strong> 100% Pure Silk · <strong>Care:</strong> Machine wash cold · <strong>Origin:</strong> Crafted in Pakistan
      </div>
      <div class="accordion">
        <div class="accordion-item">
          <div class="accordion-header open" onclick="toggleAccordion(this)">
            Shipping & Delivery
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <div class="accordion-body open">Free standard shipping on orders over PKR 5,000. Express delivery available within 2–3 business days. Same-day delivery in Karachi, Lahore, and Islamabad.</div>
        </div>
        <div class="accordion-item">
          <div class="accordion-header" onclick="toggleAccordion(this)">
            Returns & Exchanges
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <div class="accordion-body">Free returns within 30 days. Items must be unworn, unwashed, and in original packaging with tags attached. Exchanges can be made for a different size or color.</div>
        </div>
        <div class="accordion-item">
          <div class="accordion-header" onclick="toggleAccordion(this)">
            Care Instructions
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
          <div class="accordion-body">Machine wash cold with gentle cycle. Use mild, silk-safe detergent. Do not bleach. Tumble dry low or lay flat to dry. Iron on low heat with a pressing cloth.</div>
        </div>
      </div>
    </div>
  </div>
  <!-- Related Products -->
  <section class="section" style="border-top:1px solid var(--border);">
    <div class="container">
      <div class="section-header">
        <div class="section-eyebrow">Complete the Look</div>
        <h2 class="section-title">You Might Also <em>Love</em></h2>
      </div>
      <div class="products-grid">
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1583496661160-fb5218c0fde1?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button></div></div><div class="product-info"><div class="product-cat">Tops</div><div class="product-name">Pearl Button Satin Blouse</div><div class="product-price-row"><span class="product-price">PKR 5,800</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(94)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button></div></div><div class="product-info"><div class="product-cat">Accessories</div><div class="product-name">Sculpted Belt — Gold</div><div class="product-price-row"><span class="product-price">PKR 3,400</span></div><div class="product-stars"><span class="stars">★★★★☆</span><span class="product-reviews">(53)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button></div></div><div class="product-info"><div class="product-cat">Co-ord Sets</div><div class="product-name">Golden Hour Co-ord Set</div><div class="product-price-row"><span class="product-price">PKR 16,500</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(61)</span></div></div></div>
        <div class="product-card" onclick="showPage('product')"><div class="product-img-wrap"><img class="product-img" src="https://images.unsplash.com/photo-1618932260643-eee4a2f652a6?w=400&auto=format" alt=""><div class="product-wishlist" onclick="event.stopPropagation();showToast('Added to Wishlist!')"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div><div class="product-actions"><button class="btn-atc" onclick="event.stopPropagation();addToCart()">Add to Cart</button></div></div><div class="product-info"><div class="product-cat">Dresses</div><div class="product-name">Midnight Wrap Dress</div><div class="product-price-row"><span class="product-price">PKR 9,200</span><span class="product-price-old">PKR 13,500</span></div><div class="product-stars"><span class="stars">★★★★★</span><span class="product-reviews">(127)</span></div></div></div>
      </div>
    </div>
  </section>
</div>

<!-- ============================================================ -->
<!-- ABOUT PAGE -->
<!-- ============================================================ -->
<div id="page-about" class="page">
  <div class="about-hero">
    <div class="about-hero-content">
      <h1>Our Story</h1>
    </div>
  </div>
  <div class="about-story">
    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=800&auto=format" alt="Chaamak Atelier">
    <div class="about-text-block">
      <div class="section-eyebrow">Est. 2020 · Karachi, Pakistan</div>
      <h2>Fashion born from <em>passion,</em> crafted with purpose</h2>
      <p>Chaamak was founded in 2020 with a single conviction: that every woman deserves to feel like the most confident version of herself. What began as a small atelier in Karachi has grown into one of Pakistan's most beloved premium fashion brands.</p>
      <p>Our founder, inspired by the vibrant spirit of South Asian women navigating modernity with grace, set out to create pieces that honour both heritage and contemporary style — clothes that make a statement without saying a word.</p>
      <p>Every Chaamak piece is designed in-house and crafted by skilled artisans using premium fabrics sourced ethically. We believe fashion should be beautiful, durable, and responsible.</p>
      <a href="#" class="btn-primary" onclick="showPage('shop')" style="display:inline-flex;margin-top:16px;">Explore Our Collections</a>
    </div>
  </div>
  <section class="section" style="background:var(--offwhite);">
    <div class="container">
      <div class="section-header">
        <div class="section-eyebrow">What We Stand For</div>
        <h2 class="section-title">Our <em>Values</em></h2>
      </div>
      <div class="values-grid">
        <div class="value-card">
          <div class="value-num">01</div>
          <div class="value-title">Premium Craft</div>
          <div class="value-text">Every stitch reflects our obsession with quality. We use only the finest fabrics — silk, cashmere, premium cotton — and work with artisans who take pride in their craft.</div>
        </div>
        <div class="value-card">
          <div class="value-num">02</div>
          <div class="value-title">Modern Identity</div>
          <div class="value-text">We design for the woman who is rooted in her culture yet boldly contemporary. Our collections bridge the gap between timeless elegance and modern trends.</div>
        </div>
        <div class="value-card">
          <div class="value-num">03</div>
          <div class="value-title">Responsible Fashion</div>
          <div class="value-text">We are committed to ethical manufacturing, fair wages for our artisans, and minimising our environmental impact through responsible sourcing and reduced waste.</div>
        </div>
      </div>
    </div>
  </section>
  <div class="stats-section">
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-num">50<span>K+</span></div><div class="stat-label">Customers Served</div></div>
      <div class="stat-card"><div class="stat-num">800<span>+</span></div><div class="stat-label">Unique Designs</div></div>
      <div class="stat-card"><div class="stat-num">25<span>+</span></div><div class="stat-label">Artisan Partners</div></div>
      <div class="stat-card"><div class="stat-num">5<span>★</span></div><div class="stat-label">Brand Rating</div></div>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- CONTACT PAGE -->
<!-- ============================================================ -->
<div id="page-contact" class="page">
  <div class="shop-hero">
    <h1>Get In Touch</h1>
    <div class="breadcrumb">Home <span>›</span> Contact</div>
  </div>
  <div class="contact-layout">
    <div class="contact-info-block">
      <h2>We'd love to hear from you</h2>
      <p>Have a question about sizing, an order, or just want to say hello? Our team is here to help — reach out through any of the channels below and we'll get back to you within 24 hours.</p>
      <div class="contact-items">
        <div class="contact-item">
          <div class="contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.5 10.5a19.79 19.79 0 0 1-3-8.58 2 2 0 0 1 1.99-2.2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 6.91A16 16 0 0 0 17.09 15.9l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 25 16.92z"></path></svg></div>
          <div><div class="contact-item-label">Phone</div><div class="contact-item-value">+92 300 1234567</div></div>
        </div>
        <div class="contact-item">
          <div class="contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></div>
          <div><div class="contact-item-label">Email</div><div class="contact-item-value">hello@chaamak.pk</div></div>
        </div>
        <div class="contact-item">
          <div class="contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
          <div><div class="contact-item-label">Visit Us</div><div class="contact-item-value">Zamzama Commercial Area, Karachi, Pakistan</div></div>
        </div>
        <div class="contact-item">
          <div class="contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
          <div><div class="contact-item-label">Hours</div><div class="contact-item-value">Mon–Sat 10am–8pm · Sun 12pm–6pm</div></div>
        </div>
      </div>
      <div style="margin-bottom:16px;font-size:0.68rem;letter-spacing:0.15em;text-transform:uppercase;font-weight:600;color:var(--black);">Follow Us</div>
      <div class="social-links">
        <a href="#" class="social-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
        <a href="#" class="social-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
        <a href="#" class="social-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-1.96C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 19.5C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"></path><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon></svg></a>
        <a href="#" class="social-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
      </div>
      <div class="map-placeholder">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
        Zamzama, Karachi — Google Maps
      </div>
    </div>
    <div class="contact-form">
      <h3 class="form-title">Send a Message</h3>
      <div class="form-row">
        <div class="form-group"><label class="form-label">First Name</label><input class="form-input" placeholder="Ayesha"></div>
        <div class="form-group"><label class="form-label">Last Name</label><input class="form-input" placeholder="Khan"></div>
      </div>
      <div class="form-group"><label class="form-label">Email Address</label><input class="form-input" type="email" placeholder="hello@example.com"></div>
      <div class="form-group"><label class="form-label">Phone (Optional)</label><input class="form-input" type="tel" placeholder="+92 300 0000000"></div>
      <div class="form-group">
        <label class="form-label">Subject</label>
        <select class="form-input">
          <option>Order Enquiry</option>
          <option>Product Question</option>
          <option>Returns & Exchanges</option>
          <option>Wholesale / B2B</option>
          <option>Media & Press</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Message</label><textarea class="form-input" rows="5" placeholder="Tell us how we can help…"></textarea></div>
      <button class="form-submit" onclick="showToast('Message sent! We\'ll reply within 24 hours.')">Send Message</button>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- FOOTER -->
<!-- ============================================================ -->
<footer class="footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="logo-f">Chaamak</div>
      <p>Premium fashion for the modern Pakistani woman. Crafted with love, worn with confidence. Quality you can feel in every stitch.</p>
      <div class="footer-social">
        <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
        <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
        <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-1.96C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 19.5C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"></path><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon></svg></a>
        <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 4.01c-1 .49-1.98.689-3 .99-1.121-1.265-2.783-1.335-4.38-.737S11.977 6.323 12 8v1c-3.245.083-6.135-1.395-8-4 0 0-4.182 7.433 4 11-1.872 1.247-3.739 2.088-6 2 3.308 1.803 6.913 2.423 10.034 1.517 3.58-1.04 6.522-3.723 7.651-7.742a13.84 13.84 0 0 0 .497-3.753C20.18 7.773 21.692 5.25 22 4.009z"></path></svg></a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Shop</h4>
      <ul>
        <li><a href="#" onclick="showPage('shop')">New Arrivals</a></li>
        <li><a href="#" onclick="showPage('shop')">Dresses</a></li>
        <li><a href="#" onclick="showPage('shop')">Tops & Blouses</a></li>
        <li><a href="#" onclick="showPage('shop')">Outerwear</a></li>
        <li><a href="#" onclick="showPage('shop')">Co-ord Sets</a></li>
        <li><a href="#" onclick="showPage('shop')">Accessories</a></li>
        <li><a href="#" onclick="showPage('shop')">Sale</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#" onclick="showPage('about')">About Chaamak</a></li>
        <li><a href="#" onclick="showPage('contact')">Contact Us</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Press</a></li>
        <li><a href="#">Sustainability</a></li>
        <li><a href="#">Wholesale</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Help</h4>
      <ul>
        <li><a href="#">Size Guide</a></li>
        <li><a href="#">Shipping Policy</a></li>
        <li><a href="#">Returns & Exchanges</a></li>
        <li><a href="#">Track Order</a></li>
        <li><a href="#">FAQs</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-bottom-left">© 2025 Chaamak Fashion. All rights reserved. Made with ♥ in Pakistan.</div>
    <div class="footer-bottom-right">
      <span class="payment-badge">Visa</span>
      <span class="payment-badge">Mastercard</span>
      <span class="payment-badge">JazzCash</span>
      <span class="payment-badge">EasyPaisa</span>
      <span class="payment-badge">COD</span>
    </div>
  </div>
</footer>

<script>
// ====== LOADER ======
window.addEventListener('load', () => {
  setTimeout(() => document.getElementById('loader').classList.add('hidden'), 1800);
});

// ====== NAV SCROLL ======
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20);
});

// ====== PAGE NAVIGATION ======
function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  window.scrollTo({ top: 0, behavior: 'smooth' });
  setTimeout(() => observeAnimations(), 100);
}

// ====== MOBILE MENU ======
function openMobileMenu() { document.getElementById('mobileMenu').classList.add('open'); }
function closeMobileMenu() { document.getElementById('mobileMenu').classList.remove('open'); }

// ====== CART ======
function openCart() {
  document.getElementById('cartDrawer').classList.add('open');
  document.getElementById('cartOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeCart() {
  document.getElementById('cartDrawer').classList.remove('open');
  document.getElementById('cartOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

// ====== MODALS ======
function openModal(id) {
  document.getElementById(id).classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow = '';
}

// ====== TOAST ======
let toastTimer;
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3200);
}

// ====== ADD TO CART ======
function addToCart() {
  showToast('Added to cart — ✦ Free shipping applies!');
  openCart();
}

// ====== QTY ======
let qty = 1;
function changeQty(delta) {
  qty = Math.max(1, Math.min(10, qty + delta));
  document.getElementById('qtyVal').textContent = qty;
}

// ====== PRODUCT IMAGE SWITCH ======
function switchImg(thumb, src) {
  document.getElementById('mainProductImg').src = src;
  document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}

// ====== ACCORDION ======
function toggleAccordion(header) {
  header.classList.toggle('open');
  const body = header.nextElementSibling;
  body.classList.toggle('open');
}

// ====== LOGIN TABS ======
function switchLoginTab(tab, target) {
  document.querySelectorAll('.login-tab').forEach(t => t.classList.remove('active'));
  tab.classList.add('active');
  document.getElementById('sign-in').style.display = target === 'sign-in' ? 'block' : 'none';
  document.getElementById('register').style.display = target === 'register' ? 'block' : 'none';
}

// ====== SIZE BTN TOGGLE ======
document.querySelectorAll('.size-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.closest('.size-filters').querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

// ====== SCROLL ANIMATIONS ======
function observeAnimations() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-up, .fade-in').forEach(el => observer.observe(el));
}
observeAnimations();

// ====== AI RECOMMENDATIONS ======
function askAI(chip, query) {
  document.querySelectorAll('.ai-chip').forEach(c => c.classList.remove('active'));
  chip.classList.add('active');
  document.getElementById('aiInput').value = query;
  sendAIQuery();
}

async function sendAIQuery() {
  const query = document.getElementById('aiInput').value.trim();
  if (!query) return;
  const resultEl = document.getElementById('ai-result');
  resultEl.style.display = 'block';
  resultEl.innerHTML = '<span style="color:var(--gold);animation:pulse 1s infinite;">✦ Our AI Stylist is thinking…</span>';

  try {
    const res = await fetch('https://api.anthropic.com/v1/messages', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        model: 'claude-sonnet-4-6',
        max_tokens: 1000,
        system: `You are Chaamak's expert AI fashion stylist. Chaamak is a premium Pakistani fashion brand specialising in elegant, modern clothing for women. You help customers find the perfect outfits from our collections. Keep responses concise, warm, and stylish — 3–5 sentences. Suggest specific Chaamak product types when relevant (dresses, co-ord sets, blazers, silk blouses, accessories etc). Always mention that the user can browse collections on the website.`,
        messages: [{ role: 'user', content: query }]
      })
    });
    const data = await res.json();
    const text = data.content?.map(c => c.text || '').join('') || 'I couldn\'t connect right now — please browse our collections for inspiration!';
    resultEl.innerHTML = `<div style="display:flex;gap:10px;align-items:flex-start;"><span style="color:var(--gold);font-size:1.2rem;line-height:1.4;">✦</span><span>${text}</span></div>`;
  } catch {
    resultEl.innerHTML = '<span style="color:var(--mid);">Browse our curated collections for style inspiration tailored to every occasion.</span>';
  }
}

// ====== VIEW TOGGLE ======
document.querySelectorAll('.view-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.closest('.view-toggle').querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

// ====== COLOUR FILTER TOGGLE ======
document.querySelectorAll('.color-filter').forEach(cf => {
  cf.addEventListener('click', () => cf.classList.toggle('active'));
});

// ====== PROMO COPY ======
// handled inline

// ====== INITIAL ANIMATION TRIGGER ======
setTimeout(() => observeAnimations(), 200);
</script>
<?php wp_footer(); ?>
</body>
</html>
<?php // get_footer(); // optional: uncomment to show your theme's footer below this design ?>
