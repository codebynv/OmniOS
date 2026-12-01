-- ============================================================================
-- OmniOS Comprehensive Business Database Seeder
-- Business: Sharma Office Supplies, Ahmedabad, Gujarat (B2B Stationery & Supplies)
-- Target: MySQL database `omnios`
-- Designed to be fully idempotent (safe to run multiple times)
-- ============================================================================

START TRANSACTION;

-- 1. Ensure Business Context Exists
INSERT INTO `businesses` (`id`, `name`)
VALUES (1, 'Sharma Office Supplies')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Retrieve / ensure Owner (Nirav Vala)
INSERT INTO `users` (`id`, `name`, `email`, `business_id`, `company`, `department`, `role`, `status`, `password_hash`)
VALUES (1, 'Nirav Vala', 'nirav.vala@omnios.local', 1, 'Sharma Office Supplies', 'Management', 'owner', 'active', '$2y$10$cwcs3G14T49UJa.a2NL1iO2LZh6Xo0.YhxvubFjXm0pJqzgPoHcJG')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `company` = VALUES(`company`),
  `department` = VALUES(`department`),
  `role` = VALUES(`role`),
  `status` = VALUES(`status`),
  `business_id` = VALUES(`business_id`);

-- Also keep legacy owners table synced
INSERT INTO `owners` (`id`, `name`, `email`, `company`, `role`, `password_hash`)
VALUES (1, 'Nirav Vala', 'nirav.vala@omnios.local', 'Sharma Office Supplies', 'owner', '$2y$10$/K6ndz33nwFVELOcouXhYOEEvH94rNcZhAFje9EsZZSqmOJTHG446')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `company` = VALUES(`company`);

-- 2. Team Members (8 realistic staff members for Sharma Office Supplies)
-- Store bcrypt hashes only (generated via PHP password_hash())
INSERT INTO `users` (`id`, `name`, `email`, `business_id`, `company`, `department`, `role`, `status`, `password_hash`, `created_by`)
VALUES
  (29, 'Harsh Patel',    'harsh.patel@omnios.local',    1, 'Sharma Office Supplies', 'Operations',       'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (30, 'Yash Shah',      'yash.shah@omnios.local',      1, 'Sharma Office Supplies', 'Sales',            'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (31, 'Kunal Dave',     'kunal.dave@omnios.local',     1, 'Sharma Office Supplies', 'Procurement',      'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (35, 'Rohit Kumar',    'rohit.kumar@omnios.local',    1, 'Sharma Office Supplies', 'Warehouse',        'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (36, 'Meera Iyer',     'meera.iyer@omnios.local',     1, 'Sharma Office Supplies', 'Finance',          'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (37, 'Deepak Rana',    'deepak.rana@omnios.local',    1, 'Sharma Office Supplies', 'Customer Support', 'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (38, 'Pooja Trivedi',  'pooja.trivedi@omnios.local',  1, 'Sharma Office Supplies', 'Quality Assurance','team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1),
  (39, 'Tanvi Joshi',    'tanvi.joshi@omnios.local',    1, 'Sharma Office Supplies', 'Logistics',        'team_member', 'active', '$2y$10$pEFiul0ek3/rfHnxL6jwR.Fy0JIryQr87QoRxvonFxAEWKQfOnFfi', 1)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `company` = VALUES(`company`),
  `department` = VALUES(`department`),
  `status` = VALUES(`status`),
  `business_id` = VALUES(`business_id`);

-- 3. Customers (18 realistic B2B clients for Sharma Office Supplies)
INSERT INTO `customers` (`id`, `business_id`, `name`, `email`, `company`, `phone`, `created_at`)
VALUES
  (8,  1, 'Rajesh Sharma',  'rajesh@sharmatraders.in',        'Sharma Traders',            '+91 98200 11223', '2026-04-10 10:15:00'),
  (9,  1, 'Priya Patel',    'priya.p@apexglobal.com',          'Apex Global Logistics',     '+91 98765 43210', '2026-04-15 11:30:00'),
  (10, 1, 'Amit Desai',     'amit@desaitech.com',              'Desai Tech Solutions',      '+91 99099 88776', '2026-05-02 09:45:00'),
  (11, 1, 'Sunita Mehta',   'sunita@mehtagroup.org',           'Mehta Group',               '+91 98450 33445', '2026-05-18 14:20:00'),
  (12, 1, 'Ananya Rao',     'ananya@zenithenterprise.com',     'Zenith Enterprise',         '+91 97123 55667', '2026-06-20 16:10:00'),
  (13, 1, 'Rohan Gupta',    'rohan.g@guptaretail.in',          'Gupta Retailers',           '+91 98111 22334', '2026-07-08 11:00:00'),
  (14, 1, 'Neha Joshi',     'neha@joshiadvisors.in',           'Joshi Financial Advisors',  '+91 99024 66110', '2026-07-22 15:40:00'),
  (15, 1, 'Vikram Verma',   'v.verma@horizonbuild.in',         'Horizon Builders',          '+91 93154 77821', '2026-06-05 13:15:00'),
  (16, 1, 'Suresh Nair',    'suresh@nairindustries.com',       'Nair Industrial Parts',     '+91 90000 44312', '2026-08-04 10:30:00'),
  (17, 1, 'Pooja Kulkarni', 'pooja@kulkarnidesign.studio',     'Kulkarni Design Studio',    '+91 98202 87654', '2026-08-19 12:00:00'),
  (18, 1, 'Manish Chawla',  'manish@chawlasupply.com',         'Chawla Supplies Corp',      '+91 99870 12345', '2026-09-02 09:20:00'),
  (19, 1, 'Divya Iyer',     'divya@iyeranalytics.io',          'Iyer Data Labs',            '+91 98761 00987', '2026-09-15 17:05:00'),
  (91, 1, 'Amit Sharma',    'amit.sharma@techpro.in',          'TechPro Solutions',         '+91 98765 10001', '2026-09-28 11:45:00'),
  (92, 1, 'Priya Singh',    'priya.singh@vertex.co.in',        'Vertex Enterprises',        '+91 98765 10002', '2026-10-04 14:10:00'),
  (93, 1, 'Rahul Mehta',    'rahul.mehta@bluepeak.in',         'BluePeak Systems',          '+91 98765 10003', '2026-10-18 10:00:00'),
  (94, 1, 'Sneha Verma',    'sneha.verma@oriontech.in',        'OrionTech Industries',      '+91 98765 10004', '2026-11-02 16:30:00'),
  (95, 1, 'Vikas Jain',     'vikas.jain@quantum.co.in',        'Quantum Consulting',        '+91 98765 10005', '2026-11-12 11:20:00'),
  (96, 1, 'Harish Bhatt',   'harish.bhatt@bhattlogistics.in',  'Bhatt Freight & Logistics', '+91 97234 56789', '2026-11-20 13:50:00')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `company` = VALUES(`company`),
  `phone` = VALUES(`phone`),
  `business_id` = VALUES(`business_id`);

-- 4. Clean previous demo orders/items and tasks for business 1 to ensure a clean, reconciled state
DELETE FROM `order_items` WHERE `order_id` IN (SELECT `id` FROM `orders` WHERE `business_id` = 1);
DELETE FROM `orders` WHERE `business_id` = 1;
DELETE FROM `tasks` WHERE `business_id` = 1;
DELETE FROM `notifications` WHERE `business_id` = 1;

-- 5. Insert 30 Commercial Orders for Sharma Office Supplies (FY 2026-27)
-- Includes:
-- - Historical months (Apr, May, Jun, Jul, Aug, Sep, Oct 2026) for authentic 12-month FY curve
-- - Current month (November 2026) Delivered orders for MTD metrics
-- - Current week (Nov 23 to Nov 26, 2026) for daily weekly sales chart bars
-- - Pending and Processing orders for active Receivables pipeline
-- - Cancelled orders to verify audit trail & non-revenue filtering
INSERT INTO `orders` (`id`, `business_id`, `order_number`, `customer_id`, `item_summary`, `status`, `payment_method`, `total_amount`, `order_date`, `delivery_date`, `notes`, `created_by`, `created_at`)
VALUES
  (101, 1, 'ORD-2026-101', 8,  'Bulk Copier Paper 75 GSM (20 Reams)',                  'Delivered',  'UPI',         7200.00,  '2026-04-18', '2026-04-20', 'Standard dispatch to warehouse loading bay', 29, '2026-04-18 10:30:00'),
  (102, 1, 'ORD-2026-102', 9,  'Executive Ergonomic Chairs ×4',                        'Delivered',  'NEFT',        25300.00, '2026-04-26', '2026-04-29', 'White glove delivery and on-site assembly', 30, '2026-04-26 14:15:00'),
  (103, 1, 'ORD-2026-103', 10, 'Brother TN-2480 Toner Cartridges ×3',                  'Delivered',  'Net Banking', 16200.00, '2026-05-12', '2026-05-15', 'Original OEM consumables verified',        31, '2026-05-12 11:00:00'),
  (104, 1, 'ORD-2026-104', 11, 'Thermal Billing Rolls Box (50 Rolls)',                 'Delivered',  'Credit Card', 25000.00, '2026-05-24', '2026-05-27', 'Direct delivery to retail billing desks',    30, '2026-05-24 16:45:00'),
  (105, 1, 'ORD-2026-105', 15, 'Expanding Document Folders & Ring Binders',            'Delivered',  'UPI',         14000.00, '2026-06-11', '2026-06-13', 'Heavy-duty poly-fabric filing set',         29, '2026-06-11 09:20:00'),
  (106, 1, 'ORD-2026-106', 12, 'Magnetic Dry-Erase Whiteboards (4x3 ft) ×2',           'Delivered',  'NEFT',        24000.00, '2026-06-25', '2026-06-28', 'Includes aluminum marker trays and magnets', 30, '2026-06-25 15:30:00'),
  (107, 1, 'ORD-2026-107', 13, 'Pilot V5 Pens (5 Boxes) & Sticky Notes Kit',           'Delivered',  'UPI',         8600.00,  '2026-07-09', '2026-07-11', 'Quarterly office stationery replenishment',   37, '2026-07-09 10:10:00'),
  (108, 1, 'ORD-2026-108', 14, 'Casio Desktop Calculators MJ-120D ×10',                'Delivered',  'Net Banking', 18500.00, '2026-07-17', '2026-07-20', 'GST dual-tax rate supported models',         36, '2026-07-17 12:40:00'),
  (109, 1, 'ORD-2026-109', 16, 'Heavy-Duty 2-Hole Punchers & Stapler Pack',            'Delivered',  'NEFT',        27500.00, '2026-07-28', '2026-07-31', 'Workshop and logistics admin department',   35, '2026-07-28 14:00:00'),
  (110, 1, 'ORD-2026-110', 17, 'A3 Premium Cartridge Sheets & Drafting Markers',       'Delivered',  'Credit Card', 19400.00, '2026-08-08', '2026-08-10', 'Architectural studio supplies',             30, '2026-08-08 11:25:00'),
  (111, 1, 'ORD-2026-111', 18, 'A4 Copier Paper (50 Reams Bulk Pallet)',               'Delivered',  'UPI',         18000.00, '2026-08-16', '2026-08-19', 'Palletised shipment via tempo freight',     29, '2026-08-16 16:15:00'),
  (112, 1, 'ORD-2026-112', 19, 'Ergonomic Desk Accessories & Cable Organizers',        'Delivered',  'Net Banking', 25000.00, '2026-08-27', '2026-08-30', 'Data laboratory floor upgrade',             31, '2026-08-27 13:50:00'),
  (113, 1, 'ORD-2026-113', 91, 'Office Stationery Starter Kit (15 Desks)',             'Delivered',  'NEFT',        31800.00, '2026-09-08', '2026-09-11', 'Complete new staff desk onboarding packs',  30, '2026-09-08 10:00:00'),
  (114, 1, 'ORD-2026-114', 92, 'Brother Laser Toner Cartridges ×4',                    'Delivered',  'UPI',         21600.00, '2026-09-19', '2026-09-22', 'Scheduled monthly print supplies',          36, '2026-09-19 14:20:00'),
  (115, 1, 'ORD-2026-115', 93, 'Executive High-Back Mesh Chairs ×3',                   'Delivered',  'Net Banking', 18400.00, '2026-09-26', '2026-09-29', 'Warranty cards stamped upon dispatch',      29, '2026-09-26 15:35:00'),
  (116, 1, 'ORD-2026-116', 15, 'Drafting Paper Rolls & Blueprint Binders',             'Delivered',  'NEFT',        26500.00, '2026-10-06', '2026-10-09', 'Heavy stock blueprint protective folders',   30, '2026-10-06 11:10:00'),
  (117, 1, 'ORD-2026-117', 8,  'Thermal Printer Paper Rolls (100 Units)',              'Delivered',  'UPI',         24000.00, '2026-10-14', '2026-10-17', 'Warehouse packing slip #WP-8841',           35, '2026-10-14 16:00:00'),
  (118, 1, 'ORD-2026-118', 12, 'Heavy-Duty Cross-Cut Paper Shredder Machine',          'Delivered',  'NEFT',        34000.00, '2026-10-23', '2026-10-26', '2-year on-site manufacturer warranty',      31, '2026-10-23 13:40:00'),
  (119, 1, 'ORD-2026-119', 10, 'Duplicate Purchase Order — Client Cancelled',          'Cancelled',  'Pending',     4700.00,  '2026-10-18', NULL,         'Cancelled as per client request (duplicate)', 37, '2026-10-18 09:15:00'),
  (120, 1, 'ORD-2026-120', 95, 'A4 Copier Paper 75 GSM (30 Reams)',                   'Delivered',  'UPI',         10800.00, '2026-11-05', '2026-11-07', 'November corporate restocking batch',       29, '2026-11-05 10:20:00'),
  (121, 1, 'ORD-2026-121', 94, 'Toner Cartridges & Billing Consumables Kit',           'Delivered',  'Net Banking', 24500.00, '2026-11-12', '2026-11-15', 'Direct delivery to OrionTech front office',  30, '2026-11-12 14:40:00'),
  (122, 1, 'ORD-2026-122', 13, 'Specification Change Requested by Buyer',              'Cancelled',  'Pending',     6500.00,  '2026-11-14', NULL,         'Order cancelled; revised spec requested',     30, '2026-11-14 16:00:00'),
  -- THIS WEEK'S DELIVERED SALES (Mon Nov 23 to Thu Nov 26, 2026) -> Bar chart in Dashboard!
  (123, 1, 'ORD-2026-123', 9,  'A4 Copier Paper (40 Reams Bulk Pallet)',               'Delivered',  'UPI',         14500.00, '2026-11-23', '2026-11-24', 'Monday dispatch; POD signed by security',    29, '2026-11-23 09:45:00'),
  (124, 1, 'ORD-2026-124', 11, 'Executive Mesh Chairs ×3 + Footrests',                 'Delivered',  'NEFT',        22800.00, '2026-11-24', '2026-11-25', 'Tuesday priority delivery and setup',       30, '2026-11-24 11:30:00'),
  (125, 1, 'ORD-2026-125', 91, 'High-Yield Toner Cartridges ×3 (Black + Cyan)',        'Delivered',  'Net Banking', 19200.00, '2026-11-25', '2026-11-26', 'Wednesday express dispatch',                31, '2026-11-25 15:10:00'),
  (126, 1, 'ORD-2026-126', 96, 'Complete Logistics Dispatch Stationery & Receipt Rolls','Delivered',  'UPI',         28500.00, '2026-11-26', '2026-11-26', 'Today (Thursday) delivered via express tempo',29, '2026-11-26 10:15:00'),
  -- ACTIVE PIPELINE: Processing and Pending orders in late November
  (127, 1, 'ORD-2026-127', 15, 'Job-Site Durable Water-Resistant Folders ×100',       'Processing', 'Net Banking', 12400.00, '2026-11-22', '2026-11-28', 'Packing in warehouse bin #4',               35, '2026-11-22 14:00:00'),
  (128, 1, 'ORD-2026-128', 12, 'Modular Office Desk Organizer Trays ×25',             'Processing', 'NEFT',        35000.00, '2026-11-24', '2026-11-29', 'Custom branding engraving in progress',      30, '2026-11-24 16:30:00'),
  (129, 1, 'ORD-2026-129', 8,  'Whiteboard Markers & Cleaner Spray Sets ×20',          'Pending',    'Cash',        8600.00,  '2026-11-25', NULL,         'Awaiting batch packaging at warehouse',       29, '2026-11-25 11:00:00'),
  (130, 1, 'ORD-2026-130', 94, 'Thermal Printer Paper ×10 Boxes & Stapler Pack',      'Pending',    'Pending',     15200.00, '2026-11-26', NULL,         'Inquiry received today; awaiting payment confirmation', 30, '2026-11-26 13:20:00');

-- 6. Insert Order Items for All 30 Orders
INSERT INTO `order_items` (`order_id`, `item_name`, `quantity`, `unit_price`, `total_price`)
VALUES
  (101, 'A4 Copier Paper 75 GSM (Carton of 5 Reams)', 4, 1800.00, 7200.00),
  (102, 'Executive Ergonomic High-Back Mesh Chair', 4, 6325.00, 25300.00),
  (103, 'Brother TN-2480 High-Yield Black Toner', 3, 5400.00, 16200.00),
  (104, 'Thermal POS Billing Paper Rolls (Pack of 50)', 10, 2500.00, 25000.00),
  (105, 'Expanding 12-Pocket Document Organizer', 20, 700.00, 14000.00),
  (106, 'Magnetic Whiteboard 4x3 ft with Aluminum Frame', 2, 8500.00, 17000.00),
  (106, 'Whiteboard Marker & Duster Premium Kit', 7, 1000.00, 7000.00),
  (107, 'Pilot V5 Hi-Tecpoint Rollerball Pens (Box of 12)', 5, 1200.00, 6000.00),
  (107, 'Neon 3x3 Sticky Notes Pad (Pack of 10)', 13, 200.00, 2600.00),
  (108, 'Casio MJ-120D Plus Desktop Check Calculator', 10, 1850.00, 18500.00),
  (109, 'Heavy-Duty 2-Hole Steel Punch (60 Sheets)', 5, 2500.00, 12500.00),
  (109, 'Kangaro Heavy-Duty Desktop Stapler + Pins Box', 10, 1500.00, 15000.00),
  (110, 'A3 Cartridge Technical Drawing Paper (100 Sheets)', 8, 1400.00, 11200.00),
  (110, 'Dual-Tip Architectural Marker Pen Set', 4, 2050.00, 8200.00),
  (111, 'A4 75 GSM Copier Paper Bulk Pallet (50 Reams)', 1, 18000.00, 18000.00),
  (112, 'Mesh Multi-Compartment Desk Organizer', 20, 750.00, 15000.00),
  (112, 'Heavy-Duty Monitor Riser Stand with Drawers', 10, 1000.00, 10000.00),
  (113, 'Complete Desk Stationery Kit (Files, Stapler, Pens)', 15, 2120.00, 31800.00),
  (114, 'Brother TN-2480 High-Yield Toner Cartridge', 4, 5400.00, 21600.00),
  (115, 'Executive High-Back Mesh Workstation Chair', 3, 6133.33, 18400.00),
  (116, 'High-Strength Blueprint Storage Binders', 25, 600.00, 15000.00),
  (116, 'Wide-Format Technical Plotter Paper Roll (80 GSM)', 5, 2300.00, 11500.00),
  (117, 'Thermal Receipt Paper Rolls 79mm x 50m (Pack of 50)', 4, 6000.00, 24000.00),
  (118, 'Fellowes Heavy-Duty Cross-Cut Paper Shredder 15-Sheet', 1, 34000.00, 34000.00),
  (119, 'Basic Office Supplies Pack (Duplicate Order)', 1, 4700.00, 4700.00),
  (120, 'A4 Copier Paper 75 GSM (Carton of 5 Reams)', 6, 1800.00, 10800.00),
  (121, 'Brother TN-2480 Toner Cartridges', 3, 5500.00, 16500.00),
  (121, 'Thermal Billing Paper Rolls Box', 2, 4000.00, 8000.00),
  (122, 'Assorted Colored Binders and Folders', 13, 500.00, 6500.00),
  (123, 'A4 Copier Paper 75 GSM (Carton of 5 Reams)', 8, 1812.50, 14500.00),
  (124, 'Executive Mesh Office Chair with Lumbar Support', 3, 6600.00, 19800.00),
  (124, 'Adjustable Ergonomic Footrest', 3, 1000.00, 3000.00),
  (125, 'Brother Laser Toner Cartridge TN-2480 (Black)', 2, 5400.00, 10800.00),
  (125, 'Brother Laser Toner Cartridge TN-2480 (Cyan)', 1, 8400.00, 8400.00),
  (126, 'Thermal Billing Paper Rolls 79mm (Box of 50)', 4, 3500.00, 14000.00),
  (126, 'Courier Delivery Receipt Challan Books (Pack of 20)', 10, 850.00, 8500.00),
  (126, 'Transparent Packing Tape Rolls 2-inch (Box of 36)', 2, 3000.00, 6000.00),
  (127, 'Durable Heavy-Duty PVC Job-Site File Folders', 100, 124.00, 12400.00),
  (128, 'Executive Desk Organizer Rack with Pen Stand', 25, 1400.00, 35000.00),
  (129, 'Chalkboard / Whiteboard Dry Erase Markers (Pack of 12)', 20, 350.00, 7000.00),
  (129, 'Non-Toxic Whiteboard Cleaner Spray 250ml', 8, 200.00, 1600.00),
  (130, 'Thermal Billing Paper 79mm (Pack of 50)', 2, 4000.00, 8000.00),
  (130, 'Kangaro Heavy-Duty Stapler Set with 2000 Pins', 8, 900.00, 7200.00);

-- 7. Insert 17 Clean Business Tasks for Sharma Office Supplies Operations
INSERT INTO `tasks` (`id`, `business_id`, `title`, `description`, `status`, `priority`, `assigned_to`, `created_by`, `start_date`, `due_date`, `created_at`)
VALUES
  (101, 1, 'Urgent bulk delivery dispatch for Zenith Enterprise', 'Coordinate pallet loading and courier manifests for workstation order #ORD-2026-128.', 'in-progress', 'High', 29, 1, '2026-11-25', 'Today, 6:00 PM', '2026-11-25 09:30:00'),
  (102, 1, 'Resolve payment mismatch on Horizon Builders invoice', 'Contact accounts team at Horizon Builders regarding invoice #ORD-2026-127 GST reconciliation.', 'todo', 'High', 36, 1, '2026-11-26', 'Tomorrow, 2:00 PM', '2026-11-26 10:15:00'),
  (103, 1, 'Finalize GSTR-1 commercial sales ledger for CA filing', 'Reconcile November delivered order invoices with government portal return draft.', 'in-progress', 'High', 36, 1, '2026-11-24', 'Friday, 5:00 PM', '2026-11-24 11:00:00'),
  (104, 1, 'Procure 100 boxes Brother TN-2480 toner cartridges', 'Issue purchase order to regional distributor for bulk refill ahead of December enterprise demand.', 'todo', 'High', 31, 1, '2026-11-26', '28 Nov 2026', '2026-11-26 11:45:00'),
  (105, 1, 'Prepare wholesale quotation for Bhatt Freight & Logistics', 'Draft customized pricing schedule for 500 thermal paper roll boxes and warehouse binders.', 'in-progress', 'Medium', 30, 1, '2026-11-25', '28 Nov 2026', '2026-11-25 14:00:00'),
  (106, 1, 'Schedule bi-weekly stock count for warehouse bin #4', 'Perform physical audit of 75 GSM copier paper reams and verify discrepancies against ledger.', 'todo', 'Medium', 35, 1, '2026-11-26', '29 Nov 2026', '2026-11-26 14:30:00'),
  (107, 1, 'Follow up with Apex Global Logistics on courier POD tracking', 'Verify signed proof-of-delivery copy for order #ORD-2026-123 and update customer record.', 'in-progress', 'Medium', 37, 1, '2026-11-25', '27 Nov 2026', '2026-11-25 16:00:00'),
  (108, 1, 'Dispatch sample stationery catalog to newly registered client DynaPro', 'Package 2026-27 catalog with sample paper grades and send via express registered courier.', 'todo', 'Medium', 30, 1, '2026-11-26', '28 Nov 2026', '2026-11-26 15:00:00'),
  (109, 1, 'Verify courier tracking number for Sharma Traders delivery', 'Confirm courier consignment note number for order #ORD-2026-126 and notify customer dispatch.', 'done', 'Medium', 29, 1, '2026-11-24', 'Yesterday', '2026-11-24 10:00:00'),
  (110, 1, 'Annual vendor pricing agreement renewal with JK Paper Mills', 'Review Q4 contract rate sheet for 75 GSM and 80 GSM paper master rolls.', 'in-progress', 'Medium', 31, 1, '2026-11-20', '02 Dec 2026', '2026-11-20 09:15:00'),
  (111, 1, 'Client operational onboarding sync with TechPro Solutions', 'Introductory operational sync with Amit Sharma for monthly stationery provisioning workflow.', 'done', 'Medium', 37, 1, '2026-11-23', '24 Nov 2026', '2026-11-23 11:30:00'),
  (112, 1, 'Reconcile delivery challans with courier return receipts', 'Audit signed delivery acknowledgments for orders completed over the last 14 days.', 'todo', 'Medium', 35, 1, '2026-11-26', '30 Nov 2026', '2026-11-26 16:20:00'),
  (113, 1, 'Inspect packaging quality for fragile whiteboard shipment', 'QA inspection of reinforced bubble wrap and corner guards on 4x3 ft magnetic boards.', 'done', 'Medium', 38, 1, '2026-11-24', '25 Nov 2026', '2026-11-24 15:45:00'),
  (114, 1, 'Coordinate express freight dispatch with local logistics partner', 'Arrange 1-ton pickup tempo for bulk pallet order #ORD-2026-126.', 'done', 'Medium', 39, 1, '2026-11-25', '26 Nov 2026', '2026-11-25 17:00:00'),
  (115, 1, 'Update product price list in master inventory system', 'Input revised GST tax slabs and supplier price adjustments into internal catalog.', 'done', 'Low', 30, 1, '2026-11-21', '22 Nov 2026', '2026-11-21 11:00:00'),
  (116, 1, 'Archive digital delivery challans for Q2 orders to secure vault', 'Scan and upload signed customer delivery slips to cloud repository.', 'done', 'Low', 35, 1, '2026-11-19', '20 Nov 2026', '2026-11-19 14:30:00'),
  (117, 1, 'Inspect warehouse safety equipment and fire extinguisher tags', 'Complete annual workplace safety and emergency equipment audit in accordance with local regulations.', 'done', 'Low', 29, 1, '2026-11-17', '18 Nov 2026', '2026-11-17 10:00:00');

-- 8. Insert Meaningful Notifications
-- For Owner (user_id = 1): 3 Unread and 9 Read notifications
INSERT INTO `notifications` (`id`, `business_id`, `user_id`, `type`, `title`, `message`, `entity_type`, `entity_id`, `read_at`, `created_at`)
VALUES
  (201, 1, 1, 'task_urgent',       'High-Priority Task Pending',       'Urgent bulk delivery dispatch for Zenith Enterprise requires immediate team coordination.', 'task', 101, NULL, '2026-11-26 09:30:00'),
  (202, 1, 1, 'order_created',      'New Commercial Order Placed',      'Order #ORD-2026-130 (₹15,200) received from OrionTech Industries awaiting fulfillment.', 'order', 130, NULL, '2026-11-26 13:20:00'),
  (203, 1, 1, 'customer_added',     'New Customer Registered',          'Bhatt Freight & Logistics (Harish Bhatt) has been added to the client directory.', 'customer', 96, NULL, '2026-11-25 16:45:00'),
  (204, 1, 1, 'order_delivered',     'Order Delivered Successfully',     'Order #ORD-2026-126 was marked delivered to Bhatt Freight & Logistics.', 'order', 126, '2026-11-26 18:00:00', '2026-11-26 17:45:00'),
  (205, 1, 1, 'payment_received',    'Payment Received (UPI)',           '₹28,500 received via UPI settlement for order #ORD-2026-126.', 'order', 126, '2026-11-26 18:05:00', '2026-11-26 17:50:00'),
  (206, 1, 1, 'task_done',           'Task Milestone Completed',         'Harsh Patel completed "Verify courier tracking number for Sharma Traders delivery".', 'task', 109, '2026-11-25 17:30:00', '2026-11-25 16:30:00'),
  (207, 1, 1, 'order_delivered',     'Order Delivered Successfully',     'Order #ORD-2026-125 was marked delivered to TechPro Solutions.', 'order', 125, '2026-11-25 16:00:00', '2026-11-25 15:30:00'),
  (208, 1, 1, 'order_created',       'New Commercial Order Placed',      'Order #ORD-2026-128 (₹35,000) placed by Zenith Enterprise.', 'order', 128, '2026-11-24 17:00:00', '2026-11-24 16:30:00'),
  (209, 1, 1, 'milestone',           'Monthly Revenue Milestone',        'November delivered sales crossed ₹1,00,000 threshold.', 'sales', NULL, '2026-11-24 18:00:00', '2026-11-24 17:30:00'),
  (210, 1, 1, 'order_dispatched',    'Order Dispatched via Courier',     'Order #ORD-2026-124 dispatched via local courier service to Mehta Group.', 'order', 124, '2026-11-24 12:00:00', '2026-11-24 11:45:00'),
  (211, 1, 1, 'task_assigned',       'Task Assigned to Procurement',     'Kunal Dave was assigned "Procure 100 boxes Brother TN-2480 toner cartridges".', 'task', 104, '2026-11-23 15:00:00', '2026-11-23 14:30:00'),
  (212, 1, 1, 'customer_added',      'New Customer Registered',          'OrionTech Industries (Sneha Verma) account verified.', 'customer', 94, '2026-11-12 10:00:00', '2026-11-12 09:30:00'),

  -- Meaningful Task Assignment Notifications for Team Members
  (213, 1, 29, 'task_assigned', 'New Task Assigned', 'You were assigned to "Urgent bulk delivery dispatch for Zenith Enterprise".', 'task', 101, NULL, '2026-11-25 09:30:00'),
  (214, 1, 30, 'task_assigned', 'New Task Assigned', 'You were assigned to "Prepare wholesale quotation for Bhatt Freight & Logistics".', 'task', 105, NULL, '2026-11-25 14:00:00'),
  (215, 1, 31, 'task_assigned', 'New Task Assigned', 'You were assigned to "Procure 100 boxes Brother TN-2480 toner cartridges".', 'task', 104, NULL, '2026-11-26 11:45:00'),
  (216, 1, 36, 'task_assigned', 'New Task Assigned', 'You were assigned to "Resolve payment mismatch on Horizon Builders invoice".', 'task', 102, NULL, '2026-11-26 10:15:00');

COMMIT;
