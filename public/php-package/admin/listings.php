<?php
$admin_page_title = 'Manage Listings';
require_once __DIR__ . '/admin_header.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    redirect('listings.php?deleted=1');
}

$listings = $pdo->query("SELECT * FROM listings ORDER BY created_at DESC")->fetchAll();
?>
<div class="admin-header">
    <h1>Manage Listings (<?= count($listings) ?>)</h1>
    <a href="listing-form.php" class="btn btn-primary">+ Add New Listing</a>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Listing saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Listing deleted.</div><?php endif; ?>

<table class="data-table">
    <thead>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Type</th>
            <th>Area</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($listings as $l): ?>
        <tr>
            <td><img src="<?= htmlspecialchars($l['featured_image']) ?>" style="width:60px; height:45px; object-fit:cover; border-radius:4px;" alt=""></td>
            <td><strong><?= htmlspecialchars($l['title']) ?></strong><?php if ($l['is_featured']): ?> <span class="status-badge status-pending">Featured</span><?php endif; ?></td>
            <td><?= ucfirst($l['property_type']) ?></td>
            <td><?= htmlspecialchars($l['area']) ?></td>
            <td><?= formatNaira($l['price']) ?></td>
            <td><span class="status-badge status-<?= $l['status'] ?>"><?= $l['status'] ?></span></td>
            <td style="white-space:nowrap;">
                <a href="../property.php?id=<?= $l['id'] ?>" target="_blank" class="btn btn-secondary btn-sm">View</a>
                <a href="listing-form.php?id=<?= $l['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="?delete=<?= $l['id'] ?>" class="btn btn-danger btn-sm confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
