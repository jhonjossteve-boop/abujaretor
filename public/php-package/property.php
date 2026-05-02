<?php
require_once __DIR__ . '/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('listings.php');

$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();
if (!$property) { http_response_code(404); die('Property not found'); }

// Get gallery images
$imgStmt = $pdo->prepare("SELECT image_path FROM listing_images WHERE listing_id = ? ORDER BY display_order ASC");
$imgStmt->execute([$id]);
$gallery = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
if (empty($gallery)) $gallery = [$property['featured_image']];

// Handle inquiry form
$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $message = clean($_POST['message'] ?? '');
    $inquiry_type = clean($_POST['inquiry_type'] ?? 'general');

    if (!$name || !$email || !$phone || !$message) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO inquiries (listing_id, name, email, phone, message, inquiry_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $email, $phone, $message, $inquiry_type]);
        $success = 'Your inquiry has been submitted successfully. Our agent will contact you shortly.';
    }
}

$features = $property['features'] ? array_map('trim', explode(',', $property['features'])) : [];
$wa_msg = urlencode("Hello, I'm interested in: {$property['title']} (₦" . number_format($property['price']) . "). Please send more details.");

$page_title = $property['title'];
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div style="font-size:0.9rem; opacity:0.7; margin-bottom:0.5rem;">
            <a href="index.php" style="color:rgba(255,255,255,0.8);">Home</a> /
            <a href="listings.php" style="color:rgba(255,255,255,0.8);">Properties</a> /
            <?= htmlspecialchars($property['area']) ?>
        </div>
        <h1><?= htmlspecialchars($property['title']) ?></h1>
        <p><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block; vertical-align:middle;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> <?= htmlspecialchars($property['address'] ?: $property['area'] . ', Abuja') ?></p>
    </div>
</section>

<div class="container">
    <div class="detail-layout">
        <!-- Left: Gallery + Details -->
        <div>
            <!-- Gallery -->
            <div class="gallery-main">
                <img src="<?= htmlspecialchars($gallery[0]) ?>" alt="Main view">
            </div>
            <?php if (count($gallery) > 1): ?>
            <div class="gallery-thumbs">
                <?php foreach ($gallery as $i => $img): ?>
                <div class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>">
                    <img src="<?= htmlspecialchars($img) ?>" alt="Image <?= $i+1 ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="detail-block" style="margin-top:1.5rem;">
                <div class="detail-stats">
                    <?php if ($property['bedrooms'] > 0): ?>
                    <div class="detail-stat"><strong><?= $property['bedrooms'] ?></strong><span>Bedrooms</span></div>
                    <?php endif; ?>
                    <?php if ($property['bathrooms'] > 0): ?>
                    <div class="detail-stat"><strong><?= $property['bathrooms'] ?></strong><span>Bathrooms</span></div>
                    <?php endif; ?>
                    <?php if ($property['size_sqm']): ?>
                    <div class="detail-stat"><strong><?= htmlspecialchars($property['size_sqm']) ?></strong><span>Sqm</span></div>
                    <?php endif; ?>
                    <div class="detail-stat"><strong><?= ucfirst($property['property_type']) ?></strong><span>Type</span></div>
                </div>
            </div>

            <!-- Description -->
            <div class="detail-block">
                <h2>Description</h2>
                <p style="color:var(--gray-700); line-height:1.8; white-space:pre-line;"><?= htmlspecialchars($property['description']) ?></p>
            </div>

            <!-- Title Document -->
            <?php if ($property['title_document']): ?>
            <div class="detail-block">
                <h2>Title Documents</h2>
                <p style="color:var(--gray-700);">
                    <strong style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.4rem 0.85rem; background:rgba(40,167,69,0.1); color:var(--green-dark); border-radius:var(--radius-sm); font-weight:600;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <?= htmlspecialchars($property['title_document']) ?>
                    </strong>
                    Verified title documentation available. We assist with all due diligence and document verification.
                </p>
            </div>
            <?php endif; ?>

            <!-- Features -->
            <?php if (!empty($features)): ?>
            <div class="detail-block">
                <h2>Features &amp; Amenities</h2>
                <ul class="feature-list">
                    <?php foreach ($features as $f): ?>
                    <li><?= htmlspecialchars($f) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Inquiry / Inspection Form -->
            <div class="detail-block" id="inquire">
                <h2>Request Inspection / Contact Agent</h2>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Inquiry Type</label>
                            <select name="inquiry_type">
                                <option value="general">General Inquiry</option>
                                <option value="inspection">Request Inspection</option>
                                <option value="agent_contact">Speak with Agent</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" required placeholder="I'm interested in this property. Please share more details..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Send Inquiry</button>
                </form>
            </div>
        </div>

        <!-- Right: Agent Card -->
        <aside>
            <div class="agent-card">
                <div class="price-large"><?= formatNaira($property['price']) ?></div>
                <div style="color:var(--gray-500); font-size:0.9rem;">For Sale · <?= ucfirst($property['property_type']) ?></div>

                <div class="agent-info">
                    <strong><?= htmlspecialchars($property['agent_name']) ?></strong>
                    <span>Listed Agent</span>
                </div>

                <div class="agent-actions">
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$property['agent_whatsapp']) ?>?text=<?= $wa_msg ?>" target="_blank" class="btn btn-whatsapp btn-block">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        Chat on WhatsApp
                    </a>
                    <a href="tel:<?= htmlspecialchars($property['agent_phone']) ?>" class="btn btn-secondary btn-block">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.33 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Call Agent
                    </a>
                    <a href="#inquire" class="btn btn-primary btn-block">Request Inspection</a>
                </div>

                <div style="margin-top:1.25rem; padding-top:1.25rem; border-top:1px solid var(--gray-100); font-size:0.85rem; color:var(--gray-500);">
                    <p><strong>Quick Tip:</strong> All our properties are verified. We assist with title document checks and legal due diligence.</p>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
