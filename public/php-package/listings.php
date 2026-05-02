<?php
require_once __DIR__ . '/includes/db.php';

// Build dynamic query
$where = ["status = 'available'"];
$params = [];

$type = $_GET['type'] ?? '';
$area = $_GET['area'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$bedrooms = $_GET['bedrooms'] ?? '';

if ($type) { $where[] = "property_type = :type"; $params[':type'] = $type; }
if ($area) { $where[] = "area = :area"; $params[':area'] = $area; }
if ($min_price) { $where[] = "price >= :min_price"; $params[':min_price'] = $min_price; }
if ($max_price) { $where[] = "price <= :max_price"; $params[':max_price'] = $max_price; }
if ($bedrooms) { $where[] = "bedrooms >= :bedrooms"; $params[':bedrooms'] = $bedrooms; }

$sql = "SELECT * FROM listings WHERE " . implode(' AND ', $where) . " ORDER BY is_featured DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll();

// Get unique areas for filter
$areas = $pdo->query("SELECT DISTINCT area FROM listings ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);

$page_title = 'Properties for Sale in Abuja';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Properties for Sale in Abuja</h1>
        <p>Browse <?= count($listings) ?> verified properties across Abuja's most desirable neighborhoods</p>
    </div>
</section>

<div class="container">
    <div class="listings-layout">
        <!-- Filters -->
        <aside class="filters-sidebar">
            <h3>Filter Properties</h3>
            <form method="GET" action="listings.php">
                <div class="filter-group">
                    <label>Property Type</label>
                    <select name="type">
                        <option value="">All Types</option>
                        <option value="house" <?= $type === 'house' ? 'selected' : '' ?>>House</option>
                        <option value="apartment" <?= $type === 'apartment' ? 'selected' : '' ?>>Apartment</option>
                        <option value="land" <?= $type === 'land' ? 'selected' : '' ?>>Land</option>
                        <option value="commercial" <?= $type === 'commercial' ? 'selected' : '' ?>>Commercial</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Abuja Area</label>
                    <select name="area">
                        <option value="">All Areas</option>
                        <?php foreach ($areas as $a): ?>
                        <option value="<?= htmlspecialchars($a) ?>" <?= $area === $a ? 'selected' : '' ?>><?= htmlspecialchars($a) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Min Price (₦)</label>
                    <select name="min_price">
                        <option value="">Any</option>
                        <option value="10000000" <?= $min_price === '10000000' ? 'selected' : '' ?>>₦10M</option>
                        <option value="30000000" <?= $min_price === '30000000' ? 'selected' : '' ?>>₦30M</option>
                        <option value="50000000" <?= $min_price === '50000000' ? 'selected' : '' ?>>₦50M</option>
                        <option value="100000000" <?= $min_price === '100000000' ? 'selected' : '' ?>>₦100M</option>
                        <option value="200000000" <?= $min_price === '200000000' ? 'selected' : '' ?>>₦200M</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Max Price (₦)</label>
                    <select name="max_price">
                        <option value="">Any</option>
                        <option value="30000000" <?= $max_price === '30000000' ? 'selected' : '' ?>>₦30M</option>
                        <option value="50000000" <?= $max_price === '50000000' ? 'selected' : '' ?>>₦50M</option>
                        <option value="100000000" <?= $max_price === '100000000' ? 'selected' : '' ?>>₦100M</option>
                        <option value="200000000" <?= $max_price === '200000000' ? 'selected' : '' ?>>₦200M</option>
                        <option value="500000000" <?= $max_price === '500000000' ? 'selected' : '' ?>>₦500M</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Min Bedrooms</label>
                    <select name="bedrooms">
                        <option value="">Any</option>
                        <option value="1" <?= $bedrooms === '1' ? 'selected' : '' ?>>1+</option>
                        <option value="2" <?= $bedrooms === '2' ? 'selected' : '' ?>>2+</option>
                        <option value="3" <?= $bedrooms === '3' ? 'selected' : '' ?>>3+</option>
                        <option value="4" <?= $bedrooms === '4' ? 'selected' : '' ?>>4+</option>
                        <option value="5" <?= $bedrooms === '5' ? 'selected' : '' ?>>5+</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
                <a href="listings.php" style="display:block; text-align:center; margin-top:0.75rem; color:var(--gray-500); font-size:0.85rem;">Clear All</a>
            </form>
        </aside>

        <!-- Listings -->
        <div>
            <div class="results-count">Showing <strong><?= count($listings) ?></strong> propert<?= count($listings) === 1 ? 'y' : 'ies' ?></div>

            <?php if (count($listings) === 0): ?>
                <div class="no-results">
                    <h3>No properties match your filters</h3>
                    <p style="margin-top:1rem;">Try adjusting your search criteria or <a href="request-property.php">submit a property request</a></p>
                </div>
            <?php else: ?>
            <div class="property-grid">
                <?php foreach ($listings as $p): ?>
                <article class="property-card">
                    <div class="property-image">
                        <a href="property.php?id=<?= $p['id'] ?>">
                            <img src="<?= htmlspecialchars($p['featured_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
                        </a>
                        <span class="property-badge"><?= ucfirst($p['property_type']) ?></span>
                        <?php if ($p['is_featured']): ?>
                        <span class="property-badge featured">Featured</span>
                        <?php endif; ?>
                        <span class="property-price-tag"><?= formatNaira($p['price']) ?></span>
                    </div>
                    <div class="property-body">
                        <div class="property-area">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?= htmlspecialchars($p['area']) ?>, Abuja
                        </div>
                        <h3 class="property-title"><a href="property.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
                        <div class="property-meta">
                            <?php if ($p['bedrooms'] > 0): ?><span><?= $p['bedrooms'] ?> Beds</span><?php endif; ?>
                            <?php if ($p['bathrooms'] > 0): ?><span><?= $p['bathrooms'] ?> Baths</span><?php endif; ?>
                            <?php if ($p['size_sqm']): ?><span><?= htmlspecialchars($p['size_sqm']) ?>sqm</span><?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
