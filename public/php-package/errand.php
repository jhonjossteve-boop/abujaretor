<?php
require_once __DIR__ . '/includes/db.php';

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $service = clean($_POST['service_type'] ?? '');
    $location = clean($_POST['location'] ?? '');
    $date = !empty($_POST['preferred_date']) ? $_POST['preferred_date'] : null;
    $details = clean($_POST['details'] ?? '');

    if (!$name || !$email || !$phone || !$service || !$location || !$details) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO errand_requests (name, email, phone, service_type, location, preferred_date, details) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $service, $location, $date, $details]);
        $success = 'Your errand request has been submitted successfully! Our team will contact you within 24 hours to confirm details.';
    }
}

$page_title = 'Errand & Property Assistance Services';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Property Errand &amp; Assistance Services</h1>
        <p>Can't make it to Abuja? Let our trusted agents handle property tasks on your behalf</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-header">
            <span>What We Can Do</span>
            <h2>Comprehensive Errand Services</h2>
            <p>Our licensed agents handle property-related tasks across Abuja with full transparency</p>
        </div>

        <div class="services-grid" style="margin-bottom:3rem;">
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/></svg></div>
                <h3>Property Inspection</h3>
                <p>We physically visit any property in Abuja, take photos and videos, and send a detailed report</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h3>Document Verification</h3>
                <p>Verify C of O, R of O, Survey Plans, and other title documents at AGIS and relevant authorities</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
                <h3>Property Search</h3>
                <p>Off-market property hunting based on your specific requirements and budget</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg></div>
                <h3>Meeting Agents</h3>
                <p>We meet sellers and agents on your behalf, negotiate, and report back with full details</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
                <h3>Information Gathering</h3>
                <p>Research neighborhoods, market prices, infrastructure plans, and area development data</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
                <h3>Other Services</h3>
                <p>Custom property-related errands - just let us know what you need</p>
            </div>
        </div>

        <div class="form-wrapper">
            <h2 style="margin-bottom:0.5rem; font-size:1.5rem;">Request an Errand Service</h2>
            <p style="color:var(--gray-500); margin-bottom:1.5rem;">Fill the form below and we'll get back to you with pricing and timelines</p>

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
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Service Type *</label>
                        <select name="service_type" required>
                            <option value="">Select a service</option>
                            <option value="inspection">Property Inspection</option>
                            <option value="document_verification">Document Verification</option>
                            <option value="property_search">Property Search</option>
                            <option value="meeting_agent">Meeting Agent / Seller</option>
                            <option value="information_gathering">Information Gathering</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Preferred Date</label>
                        <input type="date" name="preferred_date" min="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Location / Area in Abuja *</label>
                    <input type="text" name="location" required placeholder="e.g. Maitama, Asokoro, Plot address">
                </div>

                <div class="form-group">
                    <label>Service Details *</label>
                    <textarea name="details" required placeholder="Describe what you need us to do - be as specific as possible (property address, contact person, what you want verified, etc.)"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Submit Request</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
