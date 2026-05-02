<?php
$admin_page_title = 'Errand Requests';
require_once __DIR__ . '/admin_header.php';

if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE errand_requests SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], (int)$_GET['id']]);
    redirect('errands.php');
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM errand_requests WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('errands.php');
}

$errands = $pdo->query("SELECT * FROM errand_requests ORDER BY created_at DESC")->fetchAll();
?>
<div class="admin-header">
    <h1>Errand Requests (<?= count($errands) ?>)</h1>
</div>

<?php if (count($errands) === 0): ?>
    <div class="no-results">No errand requests yet</div>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Contact</th>
            <th>Service</th>
            <th>Location</th>
            <th>Preferred Date</th>
            <th>Details</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($errands as $e): ?>
        <tr>
            <td><?= date('M j', strtotime($e['created_at'])) ?></td>
            <td>
                <strong><?= htmlspecialchars($e['name']) ?></strong><br>
                <small><?= htmlspecialchars($e['phone']) ?></small><br>
                <small><a href="mailto:<?= htmlspecialchars($e['email']) ?>"><?= htmlspecialchars($e['email']) ?></a></small>
            </td>
            <td><?= ucfirst(str_replace('_',' ',$e['service_type'])) ?></td>
            <td><?= htmlspecialchars($e['location']) ?></td>
            <td><?= $e['preferred_date'] ? date('M j, Y', strtotime($e['preferred_date'])) : '—' ?></td>
            <td style="max-width:300px; font-size:0.85rem;"><?= nl2br(htmlspecialchars($e['details'])) ?></td>
            <td><span class="status-badge status-<?= $e['status'] ?>"><?= $e['status'] ?></span></td>
            <td style="white-space:nowrap;">
                <?php if ($e['status'] === 'new'): ?><a href="?status=assigned&id=<?= $e['id'] ?>" class="btn btn-primary btn-sm">Assign</a><?php endif; ?>
                <?php if ($e['status'] !== 'completed'): ?><a href="?status=completed&id=<?= $e['id'] ?>" class="btn btn-secondary btn-sm">Complete</a><?php endif; ?>
                <a href="?delete=<?= $e['id'] ?>" class="btn btn-danger btn-sm confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
