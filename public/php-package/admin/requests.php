<?php
$admin_page_title = 'Property Requests';
require_once __DIR__ . '/admin_header.php';

if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE property_requests SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], (int)$_GET['id']]);
    redirect('requests.php');
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM property_requests WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('requests.php');
}

$requests = $pdo->query("SELECT * FROM property_requests ORDER BY created_at DESC")->fetchAll();
?>
<div class="admin-header">
    <h1>Property Requests (<?= count($requests) ?>)</h1>
</div>

<?php if (count($requests) === 0): ?>
    <div class="no-results">No property requests yet</div>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Contact</th>
            <th>Type</th>
            <th>Location</th>
            <th>Budget</th>
            <th>Beds</th>
            <th>Notes</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= date('M j', strtotime($r['created_at'])) ?></td>
            <td>
                <strong><?= htmlspecialchars($r['name']) ?></strong><br>
                <small><?= htmlspecialchars($r['phone']) ?></small><br>
                <small><a href="mailto:<?= htmlspecialchars($r['email']) ?>"><?= htmlspecialchars($r['email']) ?></a></small>
            </td>
            <td><?= ucfirst($r['request_type']) ?></td>
            <td><?= htmlspecialchars($r['preferred_location']) ?></td>
            <td>
                <?= $r['budget_min'] ? formatNaira($r['budget_min']) : '—' ?>
                -
                <?= $r['budget_max'] ? formatNaira($r['budget_max']) : '—' ?>
            </td>
            <td><?= $r['bedrooms'] ?: '—' ?></td>
            <td style="max-width:250px; font-size:0.85rem;"><?= nl2br(htmlspecialchars($r['notes'])) ?></td>
            <td><span class="status-badge status-<?= $r['status'] ?>"><?= $r['status'] ?></span></td>
            <td style="white-space:nowrap;">
                <?php if ($r['status'] === 'new'): ?><a href="?status=processing&id=<?= $r['id'] ?>" class="btn btn-primary btn-sm">Process</a><?php endif; ?>
                <?php if ($r['status'] !== 'fulfilled'): ?><a href="?status=fulfilled&id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm">Fulfill</a><?php endif; ?>
                <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger btn-sm confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
