# Abuja Property Agency - PHP Website

A complete real estate agency website for Abuja, Nigeria. Built with PHP, MySQL, HTML, CSS, and vanilla JavaScript. Designed for easy deployment on shared cPanel hosting.

## Features

- **Modern responsive design** - Works perfectly on desktop, tablet, and mobile
- **Property listings** - With filters by area, type, price, and bedrooms
- **Property detail pages** - With image gallery, full descriptions, title documents, and inspection requests
- **Property request system** - Users submit what they're looking for
- **Errand services** - Property inspection, document verification, agent meetings, etc.
- **WhatsApp integration** - Floating button + per-listing WhatsApp links
- **Drag-and-drop image upload** - Multi-image upload with thumbnail previews, reorder, delete, set-cover (uses GD library for resize)
- **Admin dashboard** - Full CRUD for listings, view inquiries and requests
- **Secure** - PDO prepared statements, input sanitization, password hashing, MIME validation on uploads


## Folder Structure

```
abuja-property/
├── index.php              ← Home page
├── listings.php           ← Property listings with filters
├── property.php           ← Property detail page
├── request-property.php   ← Property request form
├── errand.php             ← Errand services page
├── database.sql           ← MySQL schema + sample data
├── .htaccess              ← Apache config + security
├── README.md              ← This file
│
├── includes/
│   ├── config.php         ← Site & database settings (EDIT THIS)
│   ├── db.php             ← Database connection
│   ├── header.php         ← Site header
│   └── footer.php         ← Site footer
│
├── admin/
│   ├── login.php          ← Admin login
│   ├── logout.php
│   ├── dashboard.php      ← Stats overview
│   ├── listings.php       ← Manage listings
│   ├── listing-form.php   ← Add/edit listing
│   ├── inquiries.php      ← View customer inquiries
│   ├── requests.php       ← Property requests
│   ├── errands.php        ← Errand requests
│   ├── admin_header.php
│   └── admin_footer.php
│
└── assets/
    ├── css/style.css
    ├── js/main.js
    └── uploads/           ← Property images uploaded here
```

## cPanel Installation Guide

### 1. Create a MySQL Database

1. Log into your cPanel
2. Go to **MySQL Databases**
3. Create a new database (e.g., `cpaneluser_abuja`)
4. Create a new database user with a strong password
5. Add the user to the database with **ALL PRIVILEGES**
6. Note down: database name, username, password

### 2. Import the Database Schema

1. In cPanel, open **phpMyAdmin**
2. Select your newly created database from the left sidebar
3. Click the **Import** tab at the top
4. Choose the `database.sql` file from this package
5. Click **Go** to import
6. You should see all tables created with sample listings

### 3. Upload Files via cPanel File Manager

1. In cPanel, open **File Manager**
2. Navigate to `public_html` (or your subdomain folder)
3. Upload all files and folders from this package
4. (Or upload as a zip and extract via File Manager)
5. Make sure folder structure is preserved

### 4. Configure Database Connection

1. Open `includes/config.php` via File Manager → Edit
2. Update these values to match what you created in Step 1:

```php
define('DB_HOST', 'localhost');                  // usually localhost
define('DB_NAME', 'cpaneluser_abuja');           // your database name
define('DB_USER', 'cpaneluser_admin');           // your database user
define('DB_PASS', 'your_strong_password');       // your password
```

3. Also update site info:

```php
define('SITE_URL', 'https://yourdomain.com');
define('SITE_EMAIL', 'info@yourdomain.com');
define('SITE_PHONE', '+234 ...');
define('SITE_WHATSAPP', '234...'); // No + sign
```

4. Save the file.

### 5. Set Folder Permissions

In File Manager, set:
- `assets/uploads/` folder: **755**
- All `.php` files: **644**

### 6. Access Your Site

- **Public site**: `https://yourdomain.com/`
- **Admin login**: `https://yourdomain.com/admin/login.php`
- **Default credentials**:
  - Username: `admin`
  - Password: `admin123`

⚠️ **IMPORTANT: Change the admin password immediately after first login!**

To change the password:
1. Open phpMyAdmin
2. Select your database → `admins` table
3. Generate a new password hash using: `password_hash('your_new_password', PASSWORD_DEFAULT)` 
   (You can use any online "PHP password_hash generator")
4. Update the `password` column with the new hash

OR visit the site, log in once with `admin / admin123`, and the system will auto-rehash the password.

## Adding Property Images

The admin panel has a **drag-and-drop image manager** built right into the listing form:

1. Go to **Admin → Listings → Add New** (or edit an existing listing)
2. Save the listing details first (title, area, price, etc.)
3. Scroll to **Property Images** — you'll see a drop zone
4. **Drag and drop** image files (or click to browse)
5. Multiple uploads at once, real-time progress bar
6. Each image is automatically:
   - Validated (JPG/PNG/WebP only, max 8MB)
   - Resized to max 1600px wide using GD library
   - Compressed to 82% quality (≈ 80% smaller files)
   - EXIF-rotated correctly (so phone photos display upright)
7. Once uploaded, you can:
   - **★ Set as cover** — click the star icon on any thumbnail
   - **🗑 Delete** — click the trash icon (removes from disk + database)
   - **Drag to reorder** — drag thumbnails to rearrange the gallery; first image becomes the cover automatically

Behind the scenes:
- Uploaded files go into `assets/uploads/` with random unique filenames (e.g. `20260102-3a7f1b8c2d4e.jpg`)
- Paths are saved in the `listing_images` table with `display_order`
- The `assets/uploads/.htaccess` blocks PHP execution in that folder for security
- The AJAX endpoint `admin/image-handler.php` handles all upload/delete/reorder/set-featured calls

**Alternative — External URLs:** If you prefer to host images on a CDN, you can still paste an external URL into the "Featured Image URL" field on the listing form.


## Customization

- **Logo/Branding**: Edit `includes/header.php` and `includes/footer.php`
- **Colors**: Edit CSS variables at the top of `assets/css/style.css`
- **Site info**: Edit `includes/config.php`
- **Areas list**: Edit the `<option>` values in `index.php` and `listings.php`

## Security Recommendations

1. ✅ Change default admin password
2. ✅ Use HTTPS (enable SSL in cPanel — usually free with Let's Encrypt)
3. ✅ Uncomment HTTPS redirect in `.htaccess` after SSL is set up
4. ✅ Use strong database password
5. ✅ Keep PHP updated (PHP 7.4+ recommended, PHP 8.0+ ideal)
6. ✅ Regular database backups (cPanel → Backup Wizard)

## Database Tables

- `admins` - Admin user accounts
- `listings` - Property listings
- `listing_images` - Gallery images per listing
- `inquiries` - Contact / inspection requests
- `property_requests` - "Find me a property" submissions
- `errand_requests` - Errand service requests

## Support / Troubleshooting

**"Database connection failed"**
- Check `includes/config.php` credentials
- Verify the database exists in cPanel → MySQL Databases
- Verify the user has ALL PRIVILEGES on the database

**"Internal Server Error"**
- Check `.htaccess` is uploaded correctly
- Check PHP version (need 7.4+); switch in cPanel → Select PHP Version

**Images not loading**
- Ensure `assets/uploads/` folder is uploaded and has 755 permissions
- Use full URLs for external images

**Admin can't log in**
- Make sure you imported `database.sql` (creates default admin)
- Use `admin / admin123` for first login

## License

This is a custom-built solution. You're free to modify and use for your business.

---

Built for property agencies serving Abuja, Federal Capital Territory, Nigeria 🇳🇬
