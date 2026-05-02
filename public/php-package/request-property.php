<?php
require_once __DIR__ . '/includes/db.php';

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $request_type = clean($_POST['request_type'] ?? '');
    $budget_min = !empty($_POST['budget_min']) ? (float)$_POST['budget_min'] : null;
    $budget_max = !empty($_POST['budget_max']) ? (float)$_POST['budget_max'] : null;
    $location = clean($_POST['preferred_location'] ?? '');
    $bedrooms = !empty($_POST['bedrooms']) ? (int)$_POST['bedrooms'] : null;
    $notes = clean($_POST['notes'] ?? '');

    if (!$name || !$email || !$phone || !$request_type || !$location) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO property_requests (name, email, phone, request_type, budget_min, budget_max, preferred_location, bedrooms, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $request_type, $budget_min, $budget_max, $location, $bedrooms, $notes]);
        $success = 'Your property request has been received! Our team will source matching properties and contact you within 48 hours.';
    }
}

$page_title = 'Request a Property';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Tell Us What You're Looking For</h1>
        <p>Submit your property requirements and we'll find the perfect match within 48 hours</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="form-wrapper">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <h3 style="margin-bottom:1.25rem; font-size:1.15rem;">Your Contact Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" required placeholder="+234 801 234 5678">
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required>
                </div>

                <h3 style="margin:1.5rem 0 1.25rem; font-size:1.15rem;">Property Requirements</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label>What are you looking for? *</label>
                        <select name="request_type" required>
                            <option value="">Select Property Type</option>
                            <option value="land">Land</option>
                            <option value="house">Building / House</option>
                            <option value="apartment">Apartment</option>
                            <option value="commercial">Commercial Property</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Preferred Bedrooms</label>
                        <select name="bedrooms">
                            <option value="">Any / Not Applicable</option>
                            <option value="1">1 Bedroom</option>
                            <option value="2">2 Bedrooms</option>
                            <option value="3">3 Bedrooms</option>
                            <option value="4">4 Bedrooms</option>
                            <option value="5">5+ Bedrooms</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Preferred Location in Abuja *</label>
                    <input type="text" name="preferred_location" required placeholder="e.g. Maitama, Asokoro, Gwarinpa, Wuse 2">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Budget Min (₦)</label>
                        <input type="number" name="budget_min" min="0" step="100000" placeholder="e.g. 30000000">
                    </div>
                    <div class="form-group">
                        <label>Budget Max (₦)</label>
                        <input type="number" name="budget_max" min="0" step="100000" placeholder="e.g. 80000000">
                    </div>
                </div>

                <div class="form-group">
                    <label>Additional Notes</label>
                    <textarea name="notes" placeholder="Tell us more about your requirements - timeline, must-have features, financing, etc."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Submit Request</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
