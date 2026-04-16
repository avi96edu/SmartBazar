-- Seed data for demo
USE smartbazar;

-- Admin account
-- Email: admin@smartbazar.test
-- Password: Admin@123
INSERT INTO users(name,email,phone,address,role,status,password_hash)
VALUES(
  'Admin',
  'admin@smartbazar.test',
  '0000000000',
  'AIUB Campus',
  'admin',
  'active',
  '$2y$10$AZ5Xm9NcRFoPgnzlpPHwYe/gNrghA4r4kjkJVJA0AMSTOQd0D233m'
)
ON DUPLICATE KEY UPDATE id=id;

-- Categories
INSERT INTO categories(name) VALUES ('Electronics'),('Fashion'),('Home & Kitchen'),('Groceries')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Sample active seller
-- Email: seller@smartbazar.test
-- Password: Seller@123
INSERT INTO users(name,email,phone,address,role,status,password_hash)
VALUES(
  'Demo Seller',
  'seller@smartbazar.test',
  '01700000000',
  'Dhaka',
  'seller',
  'active',
  '$2y$10$U2PxG.aBkqMKNDwTQf.0GumceIUehjj9HZ2d.bcsZZe85B1OgpB4.'
)
ON DUPLICATE KEY UPDATE id=id;

-- Sample product
INSERT INTO products(seller_id, category_id, name, price, stock, description, image_path, is_active)
SELECT u.id, c.id, 'Wireless Mouse', 650.00, 30, 'Comfortable wireless mouse for daily use.', NULL, 1
FROM users u, categories c
WHERE u.email='seller@smartbazar.test' AND c.name='Electronics'
AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name='Wireless Mouse');
