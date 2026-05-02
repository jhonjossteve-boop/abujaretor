<?php
$admin_page_title = 'Dashboard';
require_once __DIR__ . '/admin_header.php';

$stats = [
    'listings' => $pdo->query("SELECT COUNT(*) FROM listings")->fetchColumn(),
    'available' => $pdo->query("SELECT COUNT(*) FROM listings WHERE status='available'")->fetchColumn(),
    'inquiries' => $pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetchColumn(),
    'property_requests' => $pdo->query("SELECT COUNT(*) FROM property_requests WHERE status='new'")->fetchColumn(),
    'errand_requests' => $pdo->query("SELECT COUNT(*) FROM errand_requests WHERE status='new'")->fetchColumn(),
];

$recent_inquiries = $pdo->query("SELECT i.*, l.title FROM inquiries i LEFT JOIN listings l ON i.listing_id = l.id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();
?>
<div class="admin-header">
    <div>
        <h1>Dashboard</h1>
        <p style="color:var(--gray-500);">Welcome back, <?= htmlspecialchars($_SESSION['admin_name']) ?></p>
    </div>
    <a href="listing-form.php" class="btn btn-primary">+ Add New Listing</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-label">Total Listings</div>
        <div class="stat-card-value"><?= $stats['listings'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Available</div>
        <div class="stat-card-value" style="color:var(--green);"><?= $stats['available'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">New Inquiries</div>
        <div class="stat-card-value" style="color:var(--gold);"><?= $stats['inquiries'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Property Requests</div>
        <div class="stat-card-value"><?= $stats['property_requests'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Errand Requests</div>
        <div class="stat-card-value"><?= $stats['errand_requests'] ?></div>
    </div>
</div>

<h2 style="margin-bottom:1rem; font-size:1.25rem;">Recent Inquiries</h2>
<?php if (count($recent_inquiries) === 0): ?>
    <div class="no-results">No inquiries yet</div>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Property</th>
            <th>Phone</th>
            <th>Type</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($recent_inquiries as $i): ?>
        <tr>
            <td><strong><?= htmlspecialchars($i['name']) ?></strong><br><small><?= htmlspecialchars($i['email']) ?></small></td>
            <td><?= htmlspecialchars($i['title'] ?: '—') ?></td>
            <td><?= htmlspecialchars($i['phone']) ?></td>
            <td><?= ucfirst(str_replace('_',' ',$i['inquiry_type'])) ?></td>
            <td><span class="status-badge status-<?= $i['status'] ?>"><?= $i['status'] ?></span></td>
            <td><?= date('M j, Y', strtotime($i['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p style="margin-top:1rem;"><a href="inquiries.php" class="btn btn-secondary btn-sm">View All Inquiries →</a></p>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
