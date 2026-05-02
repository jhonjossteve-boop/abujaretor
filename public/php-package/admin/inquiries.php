<?php
$admin_page_title = 'Inquiries';
require_once __DIR__ . '/admin_header.php';

if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], (int)$_GET['id']]);
    redirect('inquiries.php');
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('inquiries.php');
}

$inquiries = $pdo->query("SELECT i.*, l.title FROM inquiries i LEFT JOIN listings l ON i.listing_id = l.id ORDER BY i.created_at DESC")->fetchAll();
?>
<div class="admin-header">
    <h1>Property Inquiries (<?= count($inquiries) ?>)</h1>
</div>

<?php if (count($inquiries) === 0): ?>
    <div class="no-results">No inquiries yet</div>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Contact</th>
            <th>Property</th>
            <th>Type</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($inquiries as $i): ?>
        <tr>
            <td><?= date('M j, Y', strtotime($i['created_at'])) ?><br><small><?= date('g:i A', strtotime($i['created_at'])) ?></small></td>
            <td>
                <strong><?= htmlspecialchars($i['name']) ?></strong><br>
                <small><a href="mailto:<?= htmlspecialchars($i['email']) ?>"><?= htmlspecialchars($i['email']) ?></a></small><br>
                <small><a href="tel:<?= htmlspecialchars($i['phone']) ?>"><?= htmlspecialchars($i['phone']) ?></a></small>
            </td>
            <td><?= htmlspecialchars($i['title'] ?: '—') ?></td>
            <td><?= ucfirst(str_replace('_',' ',$i['inquiry_type'])) ?></td>
            <td style="max-width:300px; font-size:0.85rem;"><?= nl2br(htmlspecialchars($i['message'])) ?></td>
            <td><span class="status-badge status-<?= $i['status'] ?>"><?= $i['status'] ?></span></td>
            <td style="white-space:nowrap;">
                <?php if ($i['status'] !== 'contacted'): ?>
                <a href="?status=contacted&id=<?= $i['id'] ?>" class="btn btn-primary btn-sm">Mark Contacted</a>
                <?php endif; ?>
                <?php if ($i['status'] !== 'closed'): ?>
                <a href="?status=closed&id=<?= $i['id'] ?>" class="btn btn-secondary btn-sm">Close</a>
                <?php endif; ?>
                <a href="?delete=<?= $i['id'] ?>" class="btn btn-danger btn-sm confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
