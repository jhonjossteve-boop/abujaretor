<?php
/**
 * AJAX endpoint for image operations:
 *   POST action=upload    + listing_id + files[]   -> upload one or more images
 *   POST action=delete    + image_id               -> delete an image
 *   POST action=reorder   + listing_id + order[]   -> save new display order
 *   POST action=set_featured + image_id            -> set as featured image of listing
 *
 * Returns JSON.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/image_helper.php';

header('Content-Type: application/json');

if (!isAdminLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {

        case 'upload': {
            $listing_id = (int)($_POST['listing_id'] ?? 0);
            if (!$listing_id) throw new Exception('Missing listing_id');

            // Verify the listing exists
            $stmt = $pdo->prepare("SELECT id FROM listings WHERE id = ?");
            $stmt->execute([$listing_id]);
            if (!$stmt->fetch()) throw new Exception('Listing not found');

            if (empty($_FILES['files']) || empty($_FILES['files']['name'])) {
                throw new Exception('No files received');
            }

            // Get current max display_order
            $orderStmt = $pdo->prepare("SELECT COALESCE(MAX(display_order), 0) FROM listing_images WHERE listing_id = ?");
            $orderStmt->execute([$listing_id]);
            $nextOrder = (int)$orderStmt->fetchColumn() + 1;

            $uploaded = [];
            $errors = [];

            // Normalize files array
            $files = $_FILES['files'];
            $count = is_array($files['name']) ? count($files['name']) : 1;

            for ($i = 0; $i < $count; $i++) {
                $file = is_array($files['name']) ? [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ] : $files;

                $result = ImageHelper::processUpload($file);
                if (!$result['success']) {
                    $errors[] = $file['name'] . ': ' . $result['error'];
                    continue;
                }

                $ins = $pdo->prepare("INSERT INTO listing_images (listing_id, image_path, display_order) VALUES (?, ?, ?)");
                $ins->execute([$listing_id, $result['path'], $nextOrder]);
                $imageId = $pdo->lastInsertId();

                $uploaded[] = [
                    'id' => (int)$imageId,
                    'path' => $result['path'],
                    'display_order' => $nextOrder,
                ];
                $nextOrder++;
            }

            // If listing had no featured_image, set the first uploaded one
            if (!empty($uploaded)) {
                $check = $pdo->prepare("SELECT featured_image FROM listings WHERE id = ?");
                $check->execute([$listing_id]);
                $current = $check->fetchColumn();
                if (empty($current)) {
                    $upd = $pdo->prepare("UPDATE listings SET featured_image = ? WHERE id = ?");
                    $upd->execute([$uploaded[0]['path'], $listing_id]);
                }
            }

            echo json_encode([
                'success' => true,
                'uploaded' => $uploaded,
                'errors' => $errors,
            ]);
            break;
        }

        case 'delete': {
            $image_id = (int)($_POST['image_id'] ?? 0);
            if (!$image_id) throw new Exception('Missing image_id');

            $stmt = $pdo->prepare("SELECT * FROM listing_images WHERE id = ?");
            $stmt->execute([$image_id]);
            $img = $stmt->fetch();
            if (!$img) throw new Exception('Image not found');

            // Delete from disk (only if it's an uploaded file, not an external URL)
            if (strpos($img['image_path'], 'assets/uploads/') === 0) {
                ImageHelper::deleteFile($img['image_path']);
            }

            // Delete row
            $del = $pdo->prepare("DELETE FROM listing_images WHERE id = ?");
            $del->execute([$image_id]);

            // If this was the featured image, replace with another (or clear)
            $listing = $pdo->prepare("SELECT id, featured_image FROM listings WHERE id = ?");
            $listing->execute([$img['listing_id']]);
            $row = $listing->fetch();
            if ($row && $row['featured_image'] === $img['image_path']) {
                $next = $pdo->prepare("SELECT image_path FROM listing_images WHERE listing_id = ? ORDER BY display_order ASC LIMIT 1");
                $next->execute([$img['listing_id']]);
                $newFeatured = $next->fetchColumn() ?: null;
                $upd = $pdo->prepare("UPDATE listings SET featured_image = ? WHERE id = ?");
                $upd->execute([$newFeatured, $img['listing_id']]);
            }

            echo json_encode(['success' => true]);
            break;
        }

        case 'reorder': {
            $listing_id = (int)($_POST['listing_id'] ?? 0);
            $order = $_POST['order'] ?? [];
            if (!$listing_id) throw new Exception('Missing listing_id');
            if (!is_array($order) || empty($order)) throw new Exception('Invalid order');

            $pdo->beginTransaction();
            $upd = $pdo->prepare("UPDATE listing_images SET display_order = ? WHERE id = ? AND listing_id = ?");
            foreach ($order as $position => $imageId) {
                $upd->execute([(int)$position + 1, (int)$imageId, $listing_id]);
            }
            $pdo->commit();

            echo json_encode(['success' => true]);
            break;
        }

        case 'set_featured': {
            $image_id = (int)($_POST['image_id'] ?? 0);
            if (!$image_id) throw new Exception('Missing image_id');

            $stmt = $pdo->prepare("SELECT * FROM listing_images WHERE id = ?");
            $stmt->execute([$image_id]);
            $img = $stmt->fetch();
            if (!$img) throw new Exception('Image not found');

            $upd = $pdo->prepare("UPDATE listings SET featured_image = ? WHERE id = ?");
            $upd->execute([$img['image_path'], $img['listing_id']]);

            echo json_encode(['success' => true]);
            break;
        }

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
