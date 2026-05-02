<?php
require_once __DIR__ . '/includes/db.php';

// Fetch featured listings
$featured = $pdo->query("SELECT * FROM listings WHERE is_featured = 1 AND status = 'available' ORDER BY created_at DESC LIMIT 6")->fetchAll();
$total_listings = $pdo->query("SELECT COUNT(*) FROM listings WHERE status = 'available'")->fetchColumn();

$page_title = 'Premium Properties in Abuja';
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero" style="background-image: url('https://d64gsuwffb70l.cloudfront.net/69f6114aa54285c405becaa9_1777734198202_6be7f1cf.jpg');">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">Abuja's #1 Property Agency</span>
            <h1>Find Your Dream Property in <span>Nigeria's Capital</span></h1>
            <p>Discover verified land, luxury homes, modern apartments, and commercial spaces across Abuja's most prestigious locations. Trusted by thousands of clients.</p>
            <div class="hero-actions">
                <a href="listings.php" class="btn btn-primary btn-lg">Browse Properties</a>
                <a href="request-property.php" class="btn btn-outline btn-lg">Request Property</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong><?= $total_listings ?>+</strong>
                    <span>Verified Listings</span>
                </div>
                <div class="hero-stat">
                    <strong>15+</strong>
                    <span>Abuja Locations</span>
                </div>
                <div class="hero-stat">
                    <strong>500+</strong>
                    <span>Happy Clients</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SEARCH BOX -->
<section style="padding: 0;">
    <div class="container">
        <div class="search-box">
            <div class="search-box-tabs">
                <button class="search-tab active" data-type="">All Properties</button>
                <button class="search-tab" data-type="house">Houses</button>
                <button class="search-tab" data-type="apartment">Apartments</button>
                <button class="search-tab" data-type="land">Land</button>
                <button class="search-tab" data-type="commercial">Commercial</button>
            </div>
            <form action="listings.php" method="GET" class="search-form">
                <input type="hidden" name="type" id="searchType" value="">
                <div class="search-field">
                    <label>Location</label>
                    <select name="area">
                        <option value="">All Areas</option>
                        <option value="Maitama">Maitama</option>
                        <option value="Asokoro">Asokoro</option>
                        <option value="Wuse 2">Wuse 2</option>
                        <option value="Wuse">Wuse</option>
                        <option value="Gwarinpa">Gwarinpa</option>
                        <option value="Jahi">Jahi</option>
                        <option value="Jabi">Jabi</option>
                        <option value="Katampe">Katampe</option>
                        <option value="Kubwa">Kubwa</option>
                        <option value="Lokogoma">Lokogoma</option>
                        <option value="Central Area">Central Area</option>
                    </select>
                </div>
                <div class="search-field">
                    <label>Min Price</label>
                    <select name="min_price">
                        <option value="">Any</option>
                        <option value="10000000">₦10M</option>
                        <option value="30000000">₦30M</option>
                        <option value="50000000">₦50M</option>
                        <option value="100000000">₦100M</option>
                        <option value="200000000">₦200M</option>
                    </select>
                </div>
                <div class="search-field">
                    <label>Max Price</label>
                    <select name="max_price">
                        <option value="">Any</option>
                        <option value="30000000">₦30M</option>
                        <option value="50000000">₦50M</option>
                        <option value="100000000">₦100M</option>
                        <option value="200000000">₦200M</option>
                        <option value="500000000">₦500M</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Search
                </button>
            </form>
        </div>
    </div>
</section>

<!-- FEATURED PROPERTIES -->
<section>
    <div class="container">
        <div class="section-header">
            <span>Featured Listings</span>
            <h2>Handpicked Premium Properties</h2>
            <p>Explore our curated selection of the finest properties in Abuja's most desirable neighborhoods</p>
        </div>

        <div class="property-grid">
            <?php foreach ($featured as $p): ?>
            <article class="property-card">
                <div class="property-image">
                    <a href="property.php?id=<?= $p['id'] ?>">
                        <img src="<?= htmlspecialchars($p['featured_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
                    </a>
                    <span class="property-badge"><?= ucfirst($p['property_type']) ?></span>
                    <span class="property-price-tag"><?= formatNaira($p['price']) ?></span>
                </div>
                <div class="property-body">
                    <div class="property-area">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= htmlspecialchars($p['area']) ?>, Abuja
                    </div>
                    <h3 class="property-title"><a href="property.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
                    <div class="property-meta">
                        <?php if ($p['bedrooms'] > 0): ?>
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"/></svg> <?= $p['bedrooms'] ?> Beds</span>
                        <?php endif; ?>
                        <?php if ($p['bathrooms'] > 0): ?>
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5 1.5 1.5 0 0 0-1.5 1.5V17a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2.5"/><path d="M2 12h20"/></svg> <?= $p['bathrooms'] ?> Baths</span>
                        <?php endif; ?>
                        <?php if ($p['size_sqm']): ?>
                        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> <?= htmlspecialchars($p['size_sqm']) ?>sqm</span>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="listings.php" class="btn btn-secondary btn-lg">View All Properties</a>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section style="background: var(--gray-50);">
    <div class="container">
        <div class="section-header">
            <span>Our Services</span>
            <h2>Complete Property Solutions</h2>
            <p>From buying your first home to managing complex transactions, we handle everything</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <h3>House Sales</h3>
                <p>Verified luxury homes, duplexes, and family residences across premium Abuja neighborhoods</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="9" y1="6" x2="15" y2="6"/><line x1="9" y1="10" x2="15" y2="10"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
                </div>
                <h3>Apartments</h3>
                <p>Modern apartments, serviced flats, and luxury penthouses with world-class amenities</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 22h20M3 22V8l9-6 9 6v14"/></svg>
                </div>
                <h3>Land Sales</h3>
                <p>Verified plots with proper documentation in fast-developing and prime Abuja districts</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
                </div>
                <h3>Commercial Property</h3>
                <p>Office buildings, retail plazas, and investment properties in prime business locations</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h3>Property Search</h3>
                <p>Tell us what you need and we'll find the perfect property matching your exact requirements</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
                <h3>Errand Services</h3>
                <p>Property inspection, document verification, agent meetings, and information gathering</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
    <div class="container">
        <div class="section-header">
            <span>Why Choose Us</span>
            <h2>The Trusted Choice in Abuja</h2>
        </div>
        <div class="why-grid">
            <div class="why-item">
                <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"/></svg></div>
                <h3>Verified Listings</h3>
                <p>Every property undergoes thorough verification including title document checks</p>
            </div>
            <div class="why-item">
                <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg></div>
                <h3>Expert Agents</h3>
                <p>Licensed professionals with deep knowledge of Abuja real estate markets</p>
            </div>
            <div class="why-item">
                <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <h3>Quick Response</h3>
                <p>Get callbacks within 30 minutes during business hours</p>
            </div>
            <div class="why-item">
                <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-7m7 5h-7m7 5h-7M5 7l1 1 2-2M5 12l1 1 2-2M5 17l1 1 2-2"/></svg></div>
                <h3>End-to-End Service</h3>
                <p>From property search to documentation, we handle everything for you</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Can't Find What You're Looking For?</h2>
        <p>Submit your property requirements and our experts will source the perfect match for you within 48 hours</p>
        <div class="cta-actions">
            <a href="request-property.php" class="btn btn-gold btn-lg">Submit Property Request</a>
            <a href="errand.php" class="btn btn-outline btn-lg">Errand Services</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
