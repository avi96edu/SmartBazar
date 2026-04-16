# Smart Bazar (University Web Technologies Project)

A Daraz-style mini marketplace implementing the features from your proposal.

## Tech Stack
- PHP 8+
- MySQL
- Bootstrap 5

## Setup (XAMPP)
1. Copy folder `smartbazar/` into:
   - `xampp/htdocs/smartbazar/`
2. Create DB + tables:
   - Open phpMyAdmin → SQL tab
   - Run `sql/schema.sql`
   - Then run `sql/seed.sql`
3. IMPORTANT: set the correct base URL:
   - Open `includes/config.php`
   - If you open `http://localhost/smartbazar/` then keep:
     `define('APP_BASE_URL', '/smartbazar');`
4. Start Apache + MySQL, then open:
   - `http://localhost/smartbazar/index.php`

## Demo Accounts
- Admin:
  - Email: `admin@smartbazar.test`
  - Password: `Admin@123`
- Seller (active):
  - Email: `seller@smartbazar.test`
  - Password: `Seller@123`

## Project Rules / Flow
- New registrations (customer/seller) are **pending** by default (matches "Admin approval").
- They can login and see dashboard, but **ordering/product upload/report/review** requires **Admin approval**.
- Admin approval is available at: Admin → Users → Approve.

## Feature Map
- Common (All Users):
  - Registration, Login/Logout
  - Profile view/edit/delete
  - Change password + Reset password (email+phone match)
  - Dashboard
- Admin:
  - Approve/Monitor/Remove sellers & customers
  - Category CRUD
  - View all Orders and Transactions
  - Review Reports
- Seller:
  - Add/Update/Delete product list (with image upload)
  - View received orders + update item status
  - Sales/Earnings/Performance stats
- Customer:
  - Add to cart + place orders
  - Review & rating
  - Report fake product/seller

## Folders
- `/admin` `/seller` `/customer` : role dashboards and features
- `/includes` : shared config/db/auth/layout
- `/assets` : css + placeholder image
- `/uploads` : uploaded product images
- `/sql` : schema + seed
