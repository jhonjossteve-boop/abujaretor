<?php
$admin_page_title = 'Listing Form';
require_once __DIR__ . '/admin_header.php';

$id = (int)($_GET['id'] ?? 0);
$listing = [
    'id'=>0,'title'=>'','property_type'=>'house','listing_type'=>'sale','area'=>'','address'=>'',
    'price'=>'','bedrooms'=>0,'bathrooms'=>0,'size_sqm'=>'','title_document'=>'C of O',
    'description'=>'','features'=>'','featured_image'=>'','agent_name'=>'','agent_phone'=>'',
    'agent_whatsapp'=>'','is_featured'=>0,'status'=>'available'
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM listings WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) $listing = $found;
}

// Load existing gallery images (only for edit mode)
$gallery = [];
if ($id) {
    $imgStmt = $pdo->prepare("SELECT id, image_path, display_order FROM listing_images WHERE listing_id = ? ORDER BY display_order ASC, id ASC");
    $imgStmt->execute([$id]);
    $gallery = $imgStmt->fetchAll();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => clean($_POST['title']),
        'slug' => preg_replace('/[^a-z0-9-]/','',strtolower(str_replace(' ','-',$_POST['title']))),
        'property_type' => clean($_POST['property_type']),
        'listing_type' => clean($_POST['listing_type']),
        'area' => clean($_POST['area']),
        'address' => clean($_POST['address']),
        'price' => (float)$_POST['price'],
        'bedrooms' => (int)$_POST['bedrooms'],
        'bathrooms' => (int)$_POST['bathrooms'],
        'size_sqm' => clean($_POST['size_sqm']),
        'title_document' => clean($_POST['title_document']),
        'description' => clean($_POST['description']),
        'features' => clean($_POST['features']),
        'featured_image' => clean($_POST['featured_image']),
        'agent_name' => clean($_POST['agent_name']),
        'agent_phone' => clean($_POST['agent_phone']),
        'agent_whatsapp' => clean($_POST['agent_whatsapp']),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status' => clean($_POST['status']),
    ];

    if (!$data['title'] || !$data['area'] || !$data['price']) {
        $error = 'Title, area and price are required.';
    } else {
        if ($id) {
            $sql = "UPDATE listings SET title=:title, slug=:slug, property_type=:property_type, listing_type=:listing_type, area=:area, address=:address, price=:price, bedrooms=:bedrooms, bathrooms=:bathrooms, size_sqm=:size_sqm, title_document=:title_document, description=:description, features=:features, featured_image=:featured_image, agent_name=:agent_name, agent_phone=:agent_phone, agent_whatsapp=:agent_whatsapp, is_featured=:is_featured, status=:status WHERE id=:id";
            $data['id'] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($data);
            redirect('listing-form.php?id=' . $id . '&saved=1');
        } else {
            $sql = "INSERT INTO listings (title, slug, property_type, listing_type, area, address, price, bedrooms, bathrooms, size_sqm, title_document, description, features, featured_image, agent_name, agent_phone, agent_whatsapp, is_featured, status) VALUES (:title, :slug, :property_type, :listing_type, :area, :address, :price, :bedrooms, :bathrooms, :size_sqm, :title_document, :description, :features, :featured_image, :agent_name, :agent_phone, :agent_whatsapp, :is_featured, :status)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($data);
            $newId = $pdo->lastInsertId();
            // Redirect to edit mode so user can now upload images
            redirect('listing-form.php?id=' . $newId . '&created=1');
        }
    }
}
?>
<div class="admin-header">
    <h1><?= $id ? 'Edit Listing' : 'Add New Listing' ?></h1>
    <a href="listings.php" class="btn btn-secondary">← Back to Listings</a>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Listing details saved successfully.</div><?php endif; ?>
<?php if (isset($_GET['created'])): ?><div class="alert alert-success">Listing created! You can now upload property images below.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

<form method="POST" class="form-wrapper" style="max-width:none;">
    <h2 style="margin-bottom:1.25rem; font-size:1.3rem;">Property Details</h2>

    <div class="form-group">
        <label>Property Title *</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($listing['title']) ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Property Type *</label>
            <select name="property_type" required>
                <?php foreach (['house','apartment','land','commercial'] as $t): ?>
                <option value="<?= $t ?>" <?= $listing['property_type']===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Listing Type</label>
            <select name="listing_type">
                <option value="sale" <?= $listing['listing_type']==='sale'?'selected':'' ?>>For Sale</option>
                <option value="rent" <?= $listing['listing_type']==='rent'?'selected':'' ?>>For Rent</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Area / Location *</label>
            <input type="text" name="area" required value="<?= htmlspecialchars($listing['area']) ?>" placeholder="e.g. Maitama">
        </div>
        <div class="form-group">
            <label>Full Address</label>
            <input type="text" name="address" value="<?= htmlspecialchars($listing['address']) ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Price (₦) *</label>
            <input type="number" name="price" required value="<?= $listing['price'] ?>" step="100000">
        </div>
        <div class="form-group">
            <label>Size (sqm)</label>
            <input type="text" name="size_sqm" value="<?= htmlspecialchars($listing['size_sqm']) ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Bedrooms</label>
            <input type="number" name="bedrooms" min="0" value="<?= $listing['bedrooms'] ?>">
        </div>
        <div class="form-group">
            <label>Bathrooms</label>
            <input type="number" name="bathrooms" min="0" value="<?= $listing['bathrooms'] ?>">
        </div>
    </div>

    <div class="form-group">
        <label>Title Document</label>
        <select name="title_document">
            <?php foreach (['C of O','R of O','Deed of Assignment','Governor\'s Consent','Excision','Gazette'] as $td): ?>
            <option value="<?= $td ?>" <?= $listing['title_document']===$td?'selected':'' ?>><?= $td ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Description *</label>
        <textarea name="description" required style="min-height:160px;"><?= htmlspecialchars($listing['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Features (comma separated)</label>
        <textarea name="features" placeholder="Swimming Pool, BQ, Fitted Kitchen, CCTV"><?= htmlspecialchars($listing['features']) ?></textarea>
    </div>

    <h3 style="margin:1.5rem 0 1rem;">Featured Image (auto-set from gallery)</h3>
    <div class="form-group">
        <label>Featured Image URL <small style="color:var(--gray-500); font-weight:400;">(leave blank to auto-pick first gallery image)</small></label>
        <input type="url" name="featured_image" value="<?= htmlspecialchars($listing['featured_image']) ?>" placeholder="Auto-filled when you upload images below">
    </div>

    <h3 style="margin:1.5rem 0 1rem;">Agent Details</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Agent Name</label>
            <input type="text" name="agent_name" value="<?= htmlspecialchars($listing['agent_name']) ?>">
        </div>
        <div class="form-group">
            <label>Agent Phone</label>
            <input type="text" name="agent_phone" value="<?= htmlspecialchars($listing['agent_phone']) ?>">
        </div>
    </div>
    <div class="form-group">
        <label>Agent WhatsApp</label>
        <input type="text" name="agent_whatsapp" value="<?= htmlspecialchars($listing['agent_whatsapp']) ?>" placeholder="+2348012345678">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <?php foreach (['available','pending','sold'] as $s): ?>
                <option value="<?= $s ?>" <?= $listing['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="display:flex; align-items:center; padding-top:1.5rem;">
            <label style="display:flex; align-items:center; gap:0.5rem; font-weight:500;">
                <input type="checkbox" name="is_featured" value="1" <?= $listing['is_featured']?'checked':'' ?>>
                Mark as Featured Listing
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg"><?= $id ? 'Update' : 'Save &amp; Continue' ?> Listing</button>
    <a href="listings.php" class="btn btn-secondary btn-lg">Cancel</a>
</form>

<!-- IMAGE GALLERY MANAGER -->
<?php if ($id): ?>
<div class="form-wrapper" style="max-width:none; margin-top:2rem;" data-listing-id="<?= $id ?>">
    <h2 style="margin-bottom:0.5rem; font-size:1.3rem;">Property Images</h2>
    <p style="color:var(--gray-500); margin-bottom:1.5rem; font-size:0.9rem;">
        Upload up to 20 images (JPG, PNG, or WebP, max 8MB each). Images are auto-resized for fast loading.
        Drag thumbnails to reorder. The first image becomes the featured cover.
    </p>

    <!-- Drag-drop upload zone -->
    <div class="upload-zone" id="uploadZone">
        <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp" multiple style="display:none;">
        <div class="upload-zone-inner">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--green);">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <h3 style="margin:1rem 0 0.5rem; font-size:1.1rem;">Drag &amp; drop images here</h3>
            <p style="color:var(--gray-500); font-size:0.9rem; margin-bottom:1rem;">or click to browse files</p>
            <button type="button" class="btn btn-primary" id="browseBtn">Choose Files</button>
        </div>
        <div class="upload-progress" id="uploadProgress" style="display:none;">
            <div class="upload-progress-bar"><div class="upload-progress-fill" id="progressFill"></div></div>
            <div id="progressText" style="margin-top:0.5rem; font-size:0.9rem; color:var(--gray-700);">Uploading...</div>
        </div>
    </div>

    <div id="uploadErrors"></div>

    <!-- Gallery grid -->
    <h3 style="margin:1.75rem 0 1rem; font-size:1.05rem;">
        Gallery Images <span id="imageCount" style="color:var(--gray-500); font-weight:500;">(<?= count($gallery) ?>)</span>
    </h3>

    <div class="gallery-manager" id="galleryGrid">
        <?php foreach ($gallery as $g): ?>
        <div class="gallery-item" draggable="true" data-image-id="<?= $g['id'] ?>" data-image-path="<?= htmlspecialchars($g['image_path']) ?>">
            <img src="<?= htmlspecialchars($g['image_path']) ?>" alt="">
            <?php if ($listing['featured_image'] === $g['image_path']): ?>
            <span class="gallery-item-featured-badge" title="Featured cover image">★ Cover</span>
            <?php endif; ?>
            <div class="gallery-item-actions">
                <button type="button" class="gallery-btn gallery-btn-feature" title="Set as cover image">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </button>
                <button type="button" class="gallery-btn gallery-btn-delete" title="Delete image">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                </button>
            </div>
            <div class="gallery-item-handle" title="Drag to reorder">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/></svg>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div id="emptyGallery" class="no-results" style="<?= count($gallery) > 0 ? 'display:none;' : '' ?>">
        <p>No images yet. Upload your first images using the drop zone above.</p>
    </div>
</div>

<!-- Inline styles for image manager -->
<style>
.upload-zone {
    border: 2px dashed var(--gray-300);
    border-radius: var(--radius-md);
    padding: 2.5rem 1.5rem;
    text-align: center;
    background: var(--gray-50);
    transition: var(--transition);
    cursor: pointer;
    position: relative;
}
.upload-zone:hover, .upload-zone.dragover {
    border-color: var(--green);
    background: rgba(40,167,69,0.05);
}
.upload-zone.dragover { transform: scale(1.01); }
.upload-zone-inner h3 { color: var(--navy); }
.upload-progress { padding: 1rem 0; }
.upload-progress-bar { height: 8px; background: var(--gray-200); border-radius: 999px; overflow: hidden; }
.upload-progress-fill { height: 100%; background: var(--green); width: 0%; transition: width 0.3s ease; border-radius: 999px; }

.gallery-manager {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
    margin-top: 0.5rem;
}
.gallery-item {
    position: relative;
    aspect-ratio: 4/3;
    border-radius: var(--radius-sm);
    overflow: hidden;
    border: 2px solid var(--gray-200);
    background: var(--gray-100);
    cursor: move;
    transition: var(--transition);
}
.gallery-item:hover { border-color: var(--green); box-shadow: var(--shadow-md); }
.gallery-item.dragging { opacity: 0.4; transform: scale(0.95); }
.gallery-item.drop-target { border-color: var(--gold); border-style: dashed; }
.gallery-item img {
    width: 100%; height: 100%;
    object-fit: cover;
    pointer-events: none;
}
.gallery-item-featured-badge {
    position: absolute;
    top: 8px; left: 8px;
    background: var(--gold);
    color: var(--navy);
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.25rem 0.55rem;
    border-radius: var(--radius-sm);
    pointer-events: none;
}
.gallery-item-actions {
    position: absolute;
    top: 8px; right: 8px;
    display: flex;
    gap: 4px;
    opacity: 0;
    transition: opacity 0.2s;
}
.gallery-item:hover .gallery-item-actions { opacity: 1; }
.gallery-btn {
    width: 30px; height: 30px;
    background: rgba(255,255,255,0.95);
    border: none;
    border-radius: var(--radius-sm);
    color: var(--navy);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}
.gallery-btn:hover { background: var(--white); transform: scale(1.1); }
.gallery-btn-feature:hover { color: var(--gold-dark); }
.gallery-btn-delete:hover { background: #dc2626; color: var(--white); }
.gallery-item-handle {
    position: absolute;
    bottom: 8px; right: 8px;
    width: 28px; height: 28px;
    background: rgba(0,0,0,0.5);
    color: var(--white);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    pointer-events: none;
}
.gallery-item:hover .gallery-item-handle { opacity: 1; }

.upload-error-list {
    margin: 1rem 0;
    padding: 0.75rem 1rem;
    background: rgba(220,53,69,0.08);
    border: 1px solid rgba(220,53,69,0.2);
    border-radius: var(--radius-sm);
    font-size: 0.85rem;
    color: #b91c1c;
}
.upload-error-list ul { margin: 0; padding-left: 1.25rem; }
</style>

<script>
(function () {
    var listingId = document.querySelector('[data-listing-id]').dataset.listingId;
    var endpoint = 'image-handler.php';
    var uploadZone = document.getElementById('uploadZone');
    var fileInput = document.getElementById('fileInput');
    var browseBtn = document.getElementById('browseBtn');
    var galleryGrid = document.getElementById('galleryGrid');
    var emptyGallery = document.getElementById('emptyGallery');
    var imageCount = document.getElementById('imageCount');
    var uploadProgress = document.getElementById('uploadProgress');
    var progressFill = document.getElementById('progressFill');
    var progressText = document.getElementById('progressText');
    var errorBox = document.getElementById('uploadErrors');

    // Click to browse
    browseBtn.addEventListener('click', function (e) { e.stopPropagation(); fileInput.click(); });
    uploadZone.addEventListener('click', function () { fileInput.click(); });
    fileInput.addEventListener('change', function () { if (fileInput.files.length) handleFiles(fileInput.files); });

    // Drag-drop
    ['dragenter', 'dragover'].forEach(function (evt) {
        uploadZone.addEventListener(evt, function (e) {
            e.preventDefault(); e.stopPropagation();
            uploadZone.classList.add('dragover');
        });
    });
    ['dragleave', 'drop'].forEach(function (evt) {
        uploadZone.addEventListener(evt, function (e) {
            e.preventDefault(); e.stopPropagation();
            if (evt === 'dragleave' && uploadZone.contains(e.relatedTarget)) return;
            uploadZone.classList.remove('dragover');
        });
    });
    uploadZone.addEventListener('drop', function (e) {
        e.preventDefault();
        if (e.dataTransfer.files.length) handleFiles(e.dataTransfer.files);
    });

    function handleFiles(files) {
        var allowed = ['image/jpeg', 'image/png', 'image/webp'];
        var valid = [];
        var rejected = [];
        for (var i = 0; i < files.length; i++) {
            if (allowed.indexOf(files[i].type) === -1) {
                rejected.push(files[i].name + ' (invalid type)');
            } else if (files[i].size > 8 * 1024 * 1024) {
                rejected.push(files[i].name + ' (over 8MB)');
            } else {
                valid.push(files[i]);
            }
        }
        if (rejected.length) showErrors(rejected);
        if (valid.length) uploadFiles(valid);
        fileInput.value = '';
    }

    function uploadFiles(files) {
        var formData = new FormData();
        formData.append('action', 'upload');
        formData.append('listing_id', listingId);
        for (var i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        uploadProgress.style.display = 'block';
        progressFill.style.width = '0%';
        progressText.textContent = 'Uploading ' + files.length + ' image' + (files.length === 1 ? '' : 's') + '...';

        var xhr = new XMLHttpRequest();
        xhr.upload.addEventListener('progress', function (e) {
            if (e.lengthComputable) {
                var pct = (e.loaded / e.total) * 100;
                progressFill.style.width = pct + '%';
            }
        });
        xhr.addEventListener('load', function () {
            uploadProgress.style.display = 'none';
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success) {
                    if (res.uploaded && res.uploaded.length) {
                        res.uploaded.forEach(function (img) { addGalleryItem(img); });
                        updateCount();
                        emptyGallery.style.display = 'none';
                    }
                    if (res.errors && res.errors.length) showErrors(res.errors);
                    else clearErrors();
                } else {
                    showErrors([res.error || 'Upload failed']);
                }
            } catch (err) {
                showErrors(['Server error: invalid response']);
            }
        });
        xhr.addEventListener('error', function () {
            uploadProgress.style.display = 'none';
            showErrors(['Network error during upload']);
        });
        xhr.open('POST', endpoint);
        xhr.send(formData);
    }

    function addGalleryItem(img) {
        var div = document.createElement('div');
        div.className = 'gallery-item';
        div.draggable = true;
        div.dataset.imageId = img.id;
        div.dataset.imagePath = img.path;
        div.innerHTML =
            '<img src="' + escapeHtml(img.path) + '" alt="">' +
            '<div class="gallery-item-actions">' +
                '<button type="button" class="gallery-btn gallery-btn-feature" title="Set as cover">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>' +
                '</button>' +
                '<button type="button" class="gallery-btn gallery-btn-delete" title="Delete">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/></svg>' +
                '</button>' +
            '</div>' +
            '<div class="gallery-item-handle"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/></svg></div>';
        attachItemHandlers(div);
        galleryGrid.appendChild(div);
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]; });
    }

    function updateCount() {
        var count = galleryGrid.querySelectorAll('.gallery-item').length;
        imageCount.textContent = '(' + count + ')';
        emptyGallery.style.display = count === 0 ? 'block' : 'none';
    }

    function showErrors(errs) {
        if (!errs.length) { clearErrors(); return; }
        var html = '<div class="upload-error-list"><strong>Some files were skipped:</strong><ul>';
        errs.forEach(function (e) { html += '<li>' + escapeHtml(e) + '</li>'; });
        html += '</ul></div>';
        errorBox.innerHTML = html;
    }
    function clearErrors() { errorBox.innerHTML = ''; }

    // Action buttons (delegated)
    function attachItemHandlers(item) {
        var deleteBtn = item.querySelector('.gallery-btn-delete');
        var featureBtn = item.querySelector('.gallery-btn-feature');

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (!confirm('Delete this image? This cannot be undone.')) return;
                var fd = new FormData();
                fd.append('action', 'delete');
                fd.append('image_id', item.dataset.imageId);
                fetch(endpoint, { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.success) {
                            item.remove();
                            updateCount();
                        } else {
                            alert('Could not delete: ' + (res.error || 'unknown error'));
                        }
                    })
                    .catch(function () { alert('Network error'); });
            });
        }
        if (featureBtn) {
            featureBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var fd = new FormData();
                fd.append('action', 'set_featured');
                fd.append('image_id', item.dataset.imageId);
                fetch(endpoint, { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.success) {
                            // Refresh featured-image input and badges
                            var fiInput = document.querySelector('input[name="featured_image"]');
                            if (fiInput) fiInput.value = item.dataset.imagePath;
                            galleryGrid.querySelectorAll('.gallery-item-featured-badge').forEach(function (b) { b.remove(); });
                            var badge = document.createElement('span');
                            badge.className = 'gallery-item-featured-badge';
                            badge.textContent = '★ Cover';
                            item.appendChild(badge);
                        } else {
                            alert('Could not set as cover: ' + (res.error || 'unknown error'));
                        }
                    });
            });
        }

        // Drag-drop reorder
        item.addEventListener('dragstart', function (e) {
            item.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', item.dataset.imageId);
        });
        item.addEventListener('dragend', function () {
            item.classList.remove('dragging');
            galleryGrid.querySelectorAll('.gallery-item').forEach(function (i) { i.classList.remove('drop-target'); });
            saveOrder();
        });
    }

    galleryGrid.addEventListener('dragover', function (e) {
        e.preventDefault();
        var dragging = galleryGrid.querySelector('.dragging');
        if (!dragging) return;
        var afterEl = getDragAfterElement(galleryGrid, e.clientX, e.clientY);
        if (afterEl == null) {
            galleryGrid.appendChild(dragging);
        } else {
            galleryGrid.insertBefore(dragging, afterEl);
        }
    });

    function getDragAfterElement(container, x, y) {
        var draggables = Array.prototype.slice.call(container.querySelectorAll('.gallery-item:not(.dragging)'));
        var closest = { offset: Number.NEGATIVE_INFINITY, element: null };
        draggables.forEach(function (child) {
            var box = child.getBoundingClientRect();
            // Use both x and y to handle grid layouts
            var offset = (y - box.top - box.height / 2);
            // Prefer items above; fallback to horizontal
            if (Math.abs(offset) < box.height) {
                var xOffset = x - box.left - box.width / 2;
                if (xOffset < 0 && offset > closest.offset) {
                    closest = { offset: offset, element: child };
                }
            }
        });
        return closest.element;
    }

    function saveOrder() {
        var ids = Array.prototype.slice.call(galleryGrid.querySelectorAll('.gallery-item'))
            .map(function (i) { return i.dataset.imageId; });
        if (!ids.length) return;
        var fd = new FormData();
        fd.append('action', 'reorder');
        fd.append('listing_id', listingId);
        ids.forEach(function (id) { fd.append('order[]', id); });
        fetch(endpoint, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res.success) console.warn('Reorder failed:', res.error);
            });
    }

    // Initialize handlers on existing items
    galleryGrid.querySelectorAll('.gallery-item').forEach(attachItemHandlers);
})();
</script>
<?php else: ?>
<div class="form-wrapper" style="max-width:none; margin-top:2rem; text-align:center;">
    <h2 style="margin-bottom:0.5rem; font-size:1.2rem;">Property Images</h2>
    <p style="color:var(--gray-500);">Save the listing details first, then you can upload property images here with drag-and-drop.</p>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
