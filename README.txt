# Fabify3D Professional Gallery

## Features
- 3 gallery sections:
  1. Previous Projects
  2. Graduation Projects
  3. Our 3D Printed Products
- Add as many images/projects as needed (15 per section or more).
- Clicking an image opens a professional details modal.
- Modal contains:
  - Project name
  - Large image
  - Description
  - Price
  - Book Now button
- Owner-only admin dashboard.
- Admin can add, edit and delete projects.
- Image upload is stored in `uploads/`.
- Responsive design for desktop, tablet and mobile.
- PHP + MySQL + PDO + secure password hashing.

## Installation
1. Put the folder inside XAMPP `htdocs`.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import `database.sql`.
5. Edit `config.php` if your MySQL username/password differs.
6. Open:
   `http://localhost/pro_gallery_3d/setup_admin.php`
7. Login:
   Username: `admin`
   Password: `admin123`
8. IMPORTANT: delete `setup_admin.php` after creating the admin.
9. Open:
   `http://localhost/pro_gallery_3d/`

## WhatsApp
In `index.php`, change:
`201000000000`
to the owner's WhatsApp number including country code, without + or spaces.

## About the 15 images
You do NOT need to hard-code 15 images.
The database and dashboard allow you to add 15 projects to each category.
The gallery automatically displays all uploaded projects.

## Security
- Dashboard requires a PHP session.
- Passwords are stored with `password_hash`.
- SQL uses prepared statements.
- Uploads are restricted to common image MIME types and 8MB.
- The owner can be the only account in the `admins` table.
