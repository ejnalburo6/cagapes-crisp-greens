-- Baseline RBAC roles and permissions only.
-- No default administrator or password is created. Use: php bin/create-admin.php
INSERT INTO roles (name, description) VALUES
('Super Administrator', 'Full system access and user/permission administration'),
('Administrator', 'General administration access'),
('Farm Manager', 'Farm operations, harvests, and appointments'),
('Inventory Staff', 'Product, harvest, and inventory operations'),
('Order Staff', 'Order and fulfillment operations'),
('Cashier', 'Cash collection and payment recording')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO permissions (permission_key, description) VALUES
('dashboard.view', 'View administration dashboard'),
('users.manage', 'Create, update, activate, and assign staff accounts'),
('roles.manage', 'Manage roles and permission assignments'),
('audit.view', 'View audit log records'),
('products.view', 'View products'),
('products.manage', 'Create and update products'),
('inventory.view', 'View inventory and harvest batches'),
('inventory.manage', 'Manage harvests and inventory movements'),
('orders.view', 'View customer orders'),
('orders.manage', 'Manage orders and fulfillment'),
('payments.view', 'View payment records'),
('cash.collect', 'Record authorized cash collections'),
('appointments.view', 'View farm visit and pickup appointments'),
('appointments.manage', 'Manage appointment availability and requests'),
('content.manage', 'Manage farm storytelling and gallery content'),
('reports.view', 'View business reports'),
('settings.manage', 'Manage system and farm settings')
ON DUPLICATE KEY UPDATE description = VALUES(description);

-- Super Administrator receives every permission.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r CROSS JOIN permissions p
WHERE r.name = 'Super Administrator';

-- Operational role defaults; administrators can refine them in later phases.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.permission_key IN
('dashboard.view','products.view','products.manage','inventory.view','inventory.manage',
 'appointments.view','appointments.manage','content.manage')
WHERE r.name = 'Farm Manager';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.permission_key IN
('dashboard.view','products.view','inventory.view','inventory.manage')
WHERE r.name = 'Inventory Staff';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.permission_key IN
('dashboard.view','orders.view','orders.manage','appointments.view','appointments.manage')
WHERE r.name = 'Order Staff';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.permission_key IN
('dashboard.view','orders.view','payments.view','cash.collect')
WHERE r.name = 'Cashier';
