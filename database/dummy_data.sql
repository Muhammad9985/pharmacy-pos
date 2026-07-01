-- =============================================
-- DUMMY DATA for Pharmacy Management System
-- Run AFTER schema.sql and seed.sql
-- =============================================

USE `pharmacy_ms`;

-- =============================================
-- MANUFACTURERS
-- =============================================
INSERT INTO `manufacturers` (`name`, `address`, `phone`, `email`) VALUES
('GlaxoSmithKline Pakistan', 'Karachi, Pakistan', '021-111-475-725', 'info@gsk.pk'),
('Getz Pharma', 'Karachi, Pakistan', '021-111-438-974', 'info@getzpharma.com'),
('Martin Dow', 'Karachi, Pakistan', '021-111-111-369', 'info@martindow.com'),
('Sami Pharmaceuticals', 'Karachi, Pakistan', '021-111-726-472', 'info@samipharma.com'),
('Hilton Pharma', 'Karachi, Pakistan', '021-111-445-866', 'info@hiltonpharma.com'),
('Searle Pakistan', 'Karachi, Pakistan', '021-111-732-753', 'info@searlepakistan.com'),
('Abbott Laboratories', 'Karachi, Pakistan', '021-111-222-878', 'info@abbott.pk'),
('Pfizer Pakistan', 'Karachi, Pakistan', '021-111-734-937', 'info@pfizer.pk'),
('Ferozsons Laboratories', 'Rawalpindi, Pakistan', '051-111-734-937', 'info@ferozsons.com'),
('PharmEvo', 'Karachi, Pakistan', '021-111-734-263', 'info@pharmevo.biz');

-- =============================================
-- GENERIC NAMES
-- =============================================
INSERT INTO `generic_names` (`name`, `description`) VALUES
('Paracetamol', 'Analgesic and antipyretic'),
('Amoxicillin', 'Broad-spectrum antibiotic'),
('Omeprazole', 'Proton pump inhibitor'),
('Metformin', 'Antidiabetic biguanide'),
('Amlodipine', 'Calcium channel blocker'),
('Ciprofloxacin', 'Fluoroquinolone antibiotic'),
('Cetirizine', 'Antihistamine'),
('Ibuprofen', 'NSAID analgesic'),
('Losartan', 'Angiotensin II receptor blocker'),
('Atorvastatin', 'HMG-CoA reductase inhibitor'),
('Azithromycin', 'Macrolide antibiotic'),
('Diclofenac', 'NSAID anti-inflammatory'),
('Metronidazole', 'Antiprotozoal and antibacterial'),
('Pantoprazole', 'Proton pump inhibitor'),
('Cefixime', 'Third-generation cephalosporin'),
('Montelukast', 'Leukotriene receptor antagonist'),
('Dexamethasone', 'Corticosteroid'),
('Ranitidine', 'H2 receptor antagonist'),
('Clarithromycin', 'Macrolide antibiotic'),
('Levofloxacin', 'Fluoroquinolone antibiotic');

-- =============================================
-- SUPPLIERS
-- =============================================
INSERT INTO `suppliers` (`name`, `company`, `contact_person`, `phone`, `email`, `address`, `city`, `ntn`, `credit_limit`, `credit_days`) VALUES
('Ahmed Medical Distributors', 'Ahmed Medical', 'Ahmed Khan', '0321-4567890', 'ahmed@medicals.pk', 'Hall Road, Lahore', 'Lahore', '1234567-8', 500000, 30),
('Karachi Drug House', 'KDH Pvt Ltd', 'Farhan Ali', '0300-1234567', 'farhan@kdh.pk', 'Saddar, Karachi', 'Karachi', '2345678-9', 1000000, 45),
('Punjab Pharma Distributors', 'PPD', 'Usman Malik', '0333-9876543', 'usman@ppd.pk', 'GT Road, Gujranwala', 'Gujranwala', '3456789-0', 300000, 30),
('National Drug Store', 'NDS Trading', 'Bilal Raza', '0345-1112233', 'bilal@nds.pk', 'McLeod Road, Lahore', 'Lahore', '4567890-1', 750000, 60),
('Islamabad Pharma Supply', 'IPS', 'Kamran Shah', '0312-5556677', 'kamran@ips.pk', 'Blue Area, Islamabad', 'Islamabad', '5678901-2', 400000, 30);

-- =============================================
-- CUSTOMERS
-- =============================================
INSERT INTO `customers` (`name`, `phone`, `email`, `address`, `city`, `cnic`, `credit_limit`, `current_balance`, `loyalty_points`) VALUES
('Muhammad Ali', '0300-1234567', 'ali@email.com', 'Model Town, Lahore', 'Lahore', '35201-1234567-1', 10000, 0, 150),
('Fatima Bibi', '0321-9876543', 'fatima@email.com', 'DHA Phase 5, Lahore', 'Lahore', '35202-9876543-2', 5000, 2500, 80),
('Ahmad Raza', '0333-4445556', 'ahmad.raza@email.com', 'Gulberg III, Lahore', 'Lahore', '35203-4445556-3', 15000, 0, 320),
('Ayesha Khan', '0345-7778889', 'ayesha@email.com', 'Johar Town, Lahore', 'Lahore', '35204-7778889-4', 8000, 1200, 45),
('Usman Tariq', '0312-1112223', 'usman.t@email.com', 'Cantt, Lahore', 'Lahore', '35205-1112223-5', 20000, 5000, 500),
('Sana Malik', '0300-5556667', NULL, 'Township, Lahore', 'Lahore', NULL, 3000, 0, 20),
('Hassan Mehmood', '0321-3334445', NULL, 'Iqbal Town, Lahore', 'Lahore', '35207-3334445-7', 10000, 3500, 200),
('Zainab Fatima', '0333-8889990', 'zainab@email.com', 'Wapda Town, Lahore', 'Lahore', NULL, 5000, 0, 90),
('Imran Sheikh', '0345-2223334', NULL, 'Faisal Town, Lahore', 'Lahore', '35209-2223334-9', 12000, 0, 175),
('Nadia Perveen', '0312-6667778', 'nadia@email.com', 'Garden Town, Lahore', 'Lahore', '35210-6667778-0', 7000, 800, 60);

-- =============================================
-- DOCTORS
-- =============================================
INSERT INTO `doctors` (`name`, `specialization`, `hospital`, `phone`, `pmdc_no`) VALUES
('Dr. Khalid Mahmood', 'General Physician', 'Mayo Hospital, Lahore', '0300-1111111', 'PMDC-12345'),
('Dr. Ayesha Siddiqui', 'Gynecologist', 'Services Hospital, Lahore', '0321-2222222', 'PMDC-23456'),
('Dr. Faisal Ahmed', 'Cardiologist', 'Punjab Institute of Cardiology', '0333-3333333', 'PMDC-34567'),
('Dr. Saba Nazir', 'Dermatologist', 'Jinnah Hospital, Lahore', '0345-4444444', 'PMDC-45678'),
('Dr. Asad Ali', 'Pediatrician', 'Children Hospital, Lahore', '0312-5555555', 'PMDC-56789'),
('Dr. Hina Riaz', 'ENT Specialist', 'Hameed Latif Hospital', '0300-6666666', 'PMDC-67890'),
('Dr. Naveed Akhtar', 'Orthopedic', 'Doctors Hospital, Lahore', '0321-7777777', 'PMDC-78901'),
('Dr. Sadia Mumtaz', 'Pulmonologist', 'Gulab Devi Hospital', '0333-8888888', 'PMDC-89012');

-- =============================================
-- MEDICINES (Pakistani brands with batch-wise pricing)
-- =============================================
INSERT INTO `medicines` (`brand_name`, `generic_id`, `category_id`, `dosage_form_id`, `manufacturer_id`, `supplier_id`, `strength`, `barcode`, `sku`, `purchase_unit`, `strips_per_box`, `tablets_per_strip`, `default_selling_price_box`, `default_selling_price_strip`, `default_selling_price_tablet`, `pricing_mode`, `markup_percentage`, `min_stock_level`, `max_stock_level`, `reorder_level`, `prescription_required`, `tax_applicable`, `tax_rate`) VALUES
('Panadol', 1, 3, 1, 1, 1, '500mg', '8964000230012', 'PAN-500', 'Box', 10, 10, 180.00, 18.00, 1.80, 'batch_wise', 25, 50, 5000, 100, 0, 0, 0),
('Augmentin', 2, 1, 1, 1, 1, '625mg', '8964000230029', 'AUG-625', 'Box', 2, 6, 850.00, 425.00, 70.83, 'batch_wise', 20, 20, 1000, 40, 1, 0, 0),
('Risek', 3, 11, 1, 2, 2, '20mg', '8964001230013', 'RSK-20', 'Box', 2, 7, 320.00, 160.00, 22.86, 'batch_wise', 22, 30, 2000, 60, 0, 0, 0),
('Glucophage', 4, 7, 1, 3, 3, '500mg', '8964002230014', 'GLC-500', 'Box', 5, 10, 250.00, 50.00, 5.00, 'batch_wise', 20, 40, 3000, 80, 1, 0, 0),
('Norvasc', 5, 6, 1, 8, 4, '5mg', '8964003230015', 'NRV-5', 'Box', 3, 10, 420.00, 140.00, 14.00, 'batch_wise', 25, 25, 1500, 50, 1, 0, 0),
('Ciproxin', 6, 1, 1, 4, 2, '500mg', '8964004230016', 'CPX-500', 'Box', 1, 10, 380.00, 380.00, 38.00, 'batch_wise', 20, 20, 1000, 40, 1, 0, 0),
('Zyrtec', 7, 5, 1, 1, 1, '10mg', '8964005230017', 'ZYR-10', 'Box', 2, 10, 195.00, 97.50, 9.75, 'batch_wise', 25, 30, 2000, 60, 0, 0, 0),
('Brufen', 8, 2, 1, 7, 4, '400mg', '8964006230018', 'BRF-400', 'Box', 3, 10, 165.00, 55.00, 5.50, 'batch_wise', 22, 40, 3000, 80, 0, 0, 0),
('Cozaar', 9, 6, 1, 3, 3, '50mg', '8964007230019', 'CZR-50', 'Box', 2, 14, 650.00, 325.00, 23.21, 'batch_wise', 20, 20, 1000, 40, 1, 0, 0),
('Lipitor', 10, 9, 1, 8, 4, '20mg', '8964008230020', 'LPT-20', 'Box', 3, 10, 750.00, 250.00, 25.00, 'batch_wise', 25, 15, 800, 30, 1, 0, 0),
('Zithromax', 11, 1, 1, 8, 2, '500mg', '8964009230021', 'ZTX-500', 'Box', 1, 3, 450.00, 450.00, 150.00, 'batch_wise', 20, 20, 500, 40, 1, 0, 0),
('Voltaren', 12, 2, 1, 1, 1, '50mg', '8964010230022', 'VLT-50', 'Box', 2, 10, 220.00, 110.00, 11.00, 'batch_wise', 22, 30, 2000, 60, 0, 0, 0),
('Flagyl', 13, 1, 1, 4, 3, '400mg', '8964011230023', 'FLG-400', 'Box', 10, 10, 150.00, 15.00, 1.50, 'batch_wise', 25, 50, 5000, 100, 1, 0, 0),
('Pantocid', 14, 11, 1, 5, 5, '40mg', '8964012230024', 'PTC-40', 'Box', 2, 7, 280.00, 140.00, 20.00, 'batch_wise', 20, 30, 2000, 60, 0, 0, 0),
('Cefspan', 15, 1, 1, 1, 1, '400mg', '8964013230025', 'CFS-400', 'Box', 1, 5, 520.00, 520.00, 104.00, 'batch_wise', 20, 15, 500, 30, 1, 0, 0),
('Singulair', 16, 10, 1, 3, 3, '10mg', '8964014230026', 'SGL-10', 'Box', 2, 14, 780.00, 390.00, 27.86, 'batch_wise', 22, 15, 800, 30, 1, 0, 0),
('Decadron', 17, 1, 1, 3, 4, '0.5mg', '8964015230027', 'DCD-05', 'Box', 5, 10, 120.00, 24.00, 2.40, 'batch_wise', 25, 30, 3000, 60, 1, 0, 0),
('Amoxil', 2, 1, 1, 1, 1, '500mg', '8964016230028', 'AMX-500', 'Box', 10, 10, 350.00, 35.00, 3.50, 'batch_wise', 22, 40, 3000, 80, 1, 0, 0),
('Disprin', 1, 2, 1, 9, 5, '300mg', '8964017230029', 'DSP-300', 'Box', 5, 10, 95.00, 19.00, 1.90, 'batch_wise', 30, 50, 5000, 100, 0, 0, 0),
('Entamizole', 13, 11, 1, 5, 5, '400mg+400mg', '8964018230030', 'ENT-400', 'Box', 4, 10, 200.00, 50.00, 5.00, 'batch_wise', 25, 30, 2000, 60, 0, 0, 0);

-- =============================================
-- INVENTORY RECORDS (Initialize for each medicine)
-- =============================================
INSERT INTO `inventory` (`medicine_id`, `branch_id`, `total_qty`) VALUES
(1, 1, 2000), (2, 1, 240), (3, 1, 560), (4, 1, 1500), (5, 1, 600),
(6, 1, 200), (7, 1, 800), (8, 1, 900), (9, 1, 280), (10, 1, 300),
(11, 1, 60), (12, 1, 600), (13, 1, 3000), (14, 1, 420), (15, 1, 50),
(16, 1, 168), (17, 1, 1000), (18, 1, 2000), (19, 1, 2500), (20, 1, 1200);

-- =============================================
-- BATCHES (Multiple batches per medicine with different prices)
-- =============================================

-- Panadol 500mg - 3 batches with different purchase prices
INSERT INTO `batches` (`medicine_id`, `batch_number`, `mfg_date`, `expiry_date`, `supplier_id`, `purchase_price`, `cost_price`, `selling_price_box`, `selling_price_strip`, `selling_price_tablet`, `markup_percentage`, `qty_received`, `qty_available`, `branch_id`, `status`) VALUES
(1, 'PAN-B001', '2025-01-15', '2027-01-15', 1, 140.00, 1.40, 175.00, 17.50, 1.75, 25, 1000, 800, 1, 'active'),
(1, 'PAN-B002', '2025-06-01', '2027-06-01', 1, 150.00, 1.50, 188.00, 18.80, 1.88, 25, 800, 700, 1, 'active'),
(1, 'PAN-B003', '2026-01-10', '2028-01-10', 4, 155.00, 1.55, 194.00, 19.40, 1.94, 25, 500, 500, 1, 'active'),

-- Augmentin 625mg - 2 batches
(2, 'AUG-B001', '2025-03-01', '2027-03-01', 1, 700.00, 58.33, 840.00, 420.00, 70.00, 20, 120, 100, 1, 'active'),
(2, 'AUG-B002', '2025-09-15', '2027-09-15', 2, 720.00, 60.00, 864.00, 432.00, 72.00, 20, 144, 140, 1, 'active'),

-- Risek 20mg - 2 batches
(3, 'RSK-B001', '2025-02-01', '2027-02-01', 2, 260.00, 18.57, 312.00, 156.00, 22.29, 20, 280, 200, 1, 'active'),
(3, 'RSK-B002', '2025-08-01', '2027-08-01', 2, 270.00, 19.29, 324.00, 162.00, 23.14, 20, 420, 360, 1, 'active'),

-- Glucophage 500mg - 2 batches
(4, 'GLC-B001', '2025-04-01', '2027-04-01', 3, 200.00, 4.00, 240.00, 48.00, 4.80, 20, 1000, 800, 1, 'active'),
(4, 'GLC-B002', '2026-01-01', '2028-01-01', 3, 210.00, 4.20, 252.00, 50.40, 5.04, 20, 750, 700, 1, 'active'),

-- Norvasc 5mg - 2 batches
(5, 'NRV-B001', '2025-05-01', '2027-05-01', 4, 340.00, 11.33, 408.00, 136.00, 13.60, 20, 300, 250, 1, 'active'),
(5, 'NRV-B002', '2026-02-01', '2028-02-01', 4, 350.00, 11.67, 420.00, 140.00, 14.00, 20, 360, 350, 1, 'active'),

-- Ciproxin 500mg
(6, 'CPX-B001', '2025-06-01', '2027-06-01', 2, 310.00, 31.00, 372.00, 372.00, 37.20, 20, 200, 200, 1, 'active'),

-- Zyrtec 10mg - 2 batches
(7, 'ZYR-B001', '2025-03-15', '2027-03-15', 1, 155.00, 7.75, 186.00, 93.00, 9.30, 20, 400, 350, 1, 'active'),
(7, 'ZYR-B002', '2025-11-01', '2027-11-01', 1, 160.00, 8.00, 192.00, 96.00, 9.60, 20, 500, 450, 1, 'active'),

-- Brufen 400mg
(8, 'BRF-B001', '2025-07-01', '2027-07-01', 4, 130.00, 4.33, 156.00, 52.00, 5.20, 20, 600, 500, 1, 'active'),
(8, 'BRF-B002', '2026-03-01', '2028-03-01', 4, 135.00, 4.50, 162.00, 54.00, 5.40, 20, 450, 400, 1, 'active'),

-- Cozaar 50mg
(9, 'CZR-B001', '2025-04-15', '2027-04-15', 3, 530.00, 18.93, 636.00, 318.00, 22.71, 20, 280, 280, 1, 'active'),

-- Lipitor 20mg
(10, 'LPT-B001', '2025-08-01', '2027-08-01', 4, 600.00, 20.00, 720.00, 240.00, 24.00, 20, 300, 300, 1, 'active'),

-- Zithromax 500mg
(11, 'ZTX-B001', '2025-09-01', '2027-09-01', 2, 370.00, 123.33, 444.00, 444.00, 148.00, 20, 60, 60, 1, 'active'),

-- Voltaren 50mg
(12, 'VLT-B001', '2025-05-15', '2027-05-15', 1, 175.00, 8.75, 210.00, 105.00, 10.50, 20, 400, 350, 1, 'active'),
(12, 'VLT-B002', '2026-01-01', '2028-01-01', 1, 180.00, 9.00, 216.00, 108.00, 10.80, 20, 300, 250, 1, 'active'),

-- Flagyl 400mg - 2 batches
(13, 'FLG-B001', '2025-02-15', '2027-02-15', 3, 110.00, 1.10, 132.00, 13.20, 1.32, 20, 2000, 1500, 1, 'active'),
(13, 'FLG-B002', '2025-10-01', '2027-10-01', 3, 120.00, 1.20, 144.00, 14.40, 1.44, 20, 2000, 1500, 1, 'active'),

-- Pantocid 40mg
(14, 'PTC-B001', '2025-06-15', '2027-06-15', 5, 225.00, 16.07, 270.00, 135.00, 19.29, 20, 420, 420, 1, 'active'),

-- Cefspan 400mg
(15, 'CFS-B001', '2025-11-01', '2027-11-01', 1, 430.00, 86.00, 516.00, 516.00, 103.20, 20, 50, 50, 1, 'active'),

-- Singulair 10mg
(16, 'SGL-B001', '2025-07-15', '2027-07-15', 3, 630.00, 22.50, 756.00, 378.00, 27.00, 20, 168, 168, 1, 'active'),

-- Decadron 0.5mg
(17, 'DCD-B001', '2025-04-01', '2027-04-01', 4, 95.00, 1.90, 114.00, 22.80, 2.28, 20, 1000, 1000, 1, 'active'),

-- Amoxil 500mg - 2 batches
(18, 'AMX-B001', '2025-03-01', '2027-03-01', 1, 280.00, 2.80, 336.00, 33.60, 3.36, 20, 1000, 900, 1, 'active'),
(18, 'AMX-B002', '2025-12-01', '2027-12-01', 1, 290.00, 2.90, 348.00, 34.80, 3.48, 20, 1200, 1100, 1, 'active'),

-- Disprin 300mg
(19, 'DSP-B001', '2025-01-01', '2027-01-01', 5, 72.00, 1.44, 90.00, 18.00, 1.80, 25, 2500, 2500, 1, 'active'),

-- Entamizole 400mg
(20, 'ENT-B001', '2025-05-01', '2027-05-01', 5, 155.00, 3.88, 186.00, 46.50, 4.65, 20, 800, 700, 1, 'active'),
(20, 'ENT-B002', '2026-02-15', '2028-02-15', 5, 160.00, 4.00, 192.00, 48.00, 4.80, 20, 600, 500, 1, 'active');

-- =============================================
-- NEAR EXPIRY BATCH (for testing alerts)
-- =============================================
INSERT INTO `batches` (`medicine_id`, `batch_number`, `mfg_date`, `expiry_date`, `supplier_id`, `purchase_price`, `cost_price`, `selling_price_box`, `selling_price_strip`, `selling_price_tablet`, `qty_received`, `qty_available`, `branch_id`, `status`) VALUES
(1, 'PAN-EXP01', '2024-01-01', '2026-08-15', 1, 130.00, 1.30, 160.00, 16.00, 1.60, 200, 150, 1, 'active'),
(13, 'FLG-EXP01', '2024-03-01', '2026-07-30', 3, 100.00, 1.00, 125.00, 12.50, 1.25, 300, 200, 1, 'active');

-- =============================================
-- SAMPLE SALES (Last 30 days)
-- =============================================
INSERT INTO `sales` (`invoice_number`, `customer_id`, `branch_id`, `cashier_id`, `sale_date`, `subtotal`, `discount_amount`, `discount_type`, `tax_amount`, `total_amount`, `paid_amount`, `change_amount`, `due_amount`, `payment_method`, `payment_status`, `sale_status`, `created_at`) VALUES
('INV-20260625-0001', 1, 1, 1, '2026-06-25', 370.00, 0, 'fixed', 0, 370.00, 500.00, 130.00, 0, 'Cash', 'paid', 'completed', '2026-06-25 10:15:00'),
('INV-20260625-0002', NULL, 1, 1, '2026-06-25', 53.00, 0, 'fixed', 0, 53.00, 100.00, 47.00, 0, 'Cash', 'paid', 'completed', '2026-06-25 11:30:00'),
('INV-20260626-0001', 3, 1, 1, '2026-06-26', 1284.00, 50, 'fixed', 0, 1234.00, 1234.00, 0, 0, 'Cash', 'paid', 'completed', '2026-06-26 09:45:00'),
('INV-20260626-0002', 2, 1, 1, '2026-06-26', 840.00, 0, 'fixed', 0, 840.00, 0, 0, 840.00, 'Credit', 'unpaid', 'completed', '2026-06-26 14:20:00'),
('INV-20260627-0001', NULL, 1, 1, '2026-06-27', 225.00, 10, 'fixed', 0, 215.00, 215.00, 0, 0, 'Cash', 'paid', 'completed', '2026-06-27 10:00:00'),
('INV-20260627-0002', 5, 1, 1, '2026-06-27', 1500.00, 0, 'fixed', 0, 1500.00, 1000.00, 0, 500.00, 'Cash', 'partial', 'completed', '2026-06-27 15:30:00'),
('INV-20260628-0001', 4, 1, 1, '2026-06-28', 456.00, 0, 'fixed', 0, 456.00, 500.00, 44.00, 0, 'Cash', 'paid', 'completed', '2026-06-28 09:15:00'),
('INV-20260628-0002', NULL, 1, 1, '2026-06-28', 95.00, 0, 'fixed', 0, 95.00, 100.00, 5.00, 0, 'Cash', 'paid', 'completed', '2026-06-28 12:00:00'),
('INV-20260629-0001', 7, 1, 1, '2026-06-29', 2150.00, 100, 'fixed', 0, 2050.00, 2050.00, 0, 0, 'Card', 'paid', 'completed', '2026-06-29 10:30:00'),
('INV-20260629-0002', NULL, 1, 1, '2026-06-29', 175.00, 0, 'fixed', 0, 175.00, 200.00, 25.00, 0, 'Cash', 'paid', 'completed', '2026-06-29 16:45:00'),
('INV-20260630-0001', 9, 1, 1, '2026-06-30', 3200.00, 200, 'fixed', 0, 3000.00, 3000.00, 0, 0, 'Bank Transfer', 'paid', 'completed', '2026-06-30 11:00:00'),
('INV-20260630-0002', NULL, 1, 1, '2026-06-30', 52.00, 0, 'fixed', 0, 52.00, 52.00, 0, 0, 'Cash', 'paid', 'completed', '2026-06-30 14:30:00'),
('INV-20260701-0001', 1, 1, 1, '2026-07-01', 750.00, 0, 'fixed', 0, 750.00, 750.00, 0, 0, 'Cash', 'paid', 'completed', '2026-07-01 09:00:00'),
('INV-20260701-0002', 6, 1, 1, '2026-07-01', 186.00, 0, 'fixed', 0, 186.00, 200.00, 14.00, 0, 'Cash', 'paid', 'completed', '2026-07-01 10:45:00');

-- =============================================
-- SALE ITEMS (with batch-wise pricing and profit)
-- =============================================
INSERT INTO `sale_items` (`sale_id`, `medicine_id`, `batch_id`, `batch_number`, `quantity`, `unit`, `base_quantity`, `unit_price`, `cost_price`, `discount`, `tax`, `total`, `profit`) VALUES
-- INV-0001: Panadol 1 Box (Batch 1) + Augmentin 1 Strip (Batch 1)
(1, 1, 1, 'PAN-B001', 1, 'Box', 100, 175.00, 140.00, 0, 0, 175.00, 35.00),
(1, 2, 4, 'AUG-B001', 1, 'Strip', 6, 420.00, 350.00, 0, 0, 420.00, 70.00),

-- INV-0002: Walk-in - Panadol 3 strips (Batch 2)
(2, 1, 2, 'PAN-B002', 3, 'Strip', 30, 18.80, 15.00, 0, 0, 56.40, 11.40),

-- INV-0003: Lipitor + Norvasc + Risek
(3, 10, 20, 'LPT-B001', 1, 'Box', 30, 720.00, 600.00, 0, 0, 720.00, 120.00),
(3, 5, 10, 'NRV-B001', 1, 'Box', 30, 408.00, 340.00, 0, 0, 408.00, 68.00),
(3, 3, 6, 'RSK-B001', 1, 'Box', 14, 312.00, 260.00, 0, 0, 312.00, 52.00),

-- INV-0004: Credit sale - Augmentin 1 Box (Batch 2)
(4, 2, 5, 'AUG-B002', 1, 'Box', 12, 864.00, 720.00, 0, 0, 864.00, 144.00),

-- INV-0005: Zyrtec 10 tablets + Brufen 5 tablets
(5, 7, 13, 'ZYR-B001', 10, 'Tablet', 10, 9.30, 7.75, 0, 0, 93.00, 15.50),
(5, 8, 15, 'BRF-B001', 5, 'Tablet', 5, 5.20, 4.33, 0, 0, 26.00, 4.35),

-- INV-0006: Cozaar + Lipitor + Singulair
(6, 9, 19, 'CZR-B001', 1, 'Box', 28, 636.00, 530.00, 0, 0, 636.00, 106.00),
(6, 10, 20, 'LPT-B001', 1, 'Box', 30, 720.00, 600.00, 0, 0, 720.00, 120.00),
(6, 16, 29, 'SGL-B001', 1, 'Strip', 14, 378.00, 315.00, 0, 0, 378.00, 63.00),

-- INV-0007: Glucophage 2 Box + Risek 1 Strip
(7, 4, 8, 'GLC-B001', 2, 'Box', 100, 240.00, 200.00, 0, 0, 480.00, 80.00),
(7, 3, 7, 'RSK-B002', 1, 'Strip', 7, 162.00, 135.00, 0, 0, 162.00, 27.00),

-- INV-0008: Disprin 1 Box (walk-in)
(8, 19, 32, 'DSP-B001', 1, 'Box', 50, 90.00, 72.00, 0, 0, 90.00, 18.00),

-- INV-0009: Large order - Augmentin + Cefspan + Zithromax + Norvasc
(9, 2, 5, 'AUG-B002', 2, 'Box', 24, 864.00, 720.00, 0, 0, 1728.00, 288.00),
(9, 15, 28, 'CFS-B001', 1, 'Box', 5, 516.00, 430.00, 0, 0, 516.00, 86.00),
(9, 11, 21, 'ZTX-B001', 1, 'Box', 3, 444.00, 370.00, 0, 0, 444.00, 74.00),
(9, 5, 11, 'NRV-B002', 1, 'Box', 30, 420.00, 350.00, 0, 0, 420.00, 70.00),

-- INV-0010: Walk-in - Panadol 10 tablets (Batch 1)
(10, 1, 1, 'PAN-B001', 10, 'Tablet', 10, 1.75, 1.40, 0, 0, 17.50, 3.50),

-- INV-0011: Large order with discount
(11, 4, 9, 'GLC-B002', 5, 'Box', 250, 252.00, 210.00, 0, 0, 1260.00, 210.00),
(11, 5, 11, 'NRV-B002', 3, 'Box', 90, 420.00, 350.00, 0, 0, 1260.00, 210.00),
(11, 9, 19, 'CZR-B001', 1, 'Box', 28, 636.00, 530.00, 0, 0, 636.00, 106.00),

-- INV-0012: Walk-in - Entamizole 1 strip
(12, 20, 33, 'ENT-B001', 1, 'Strip', 10, 46.50, 38.75, 0, 0, 46.50, 7.75),

-- INV-0013: Panadol + Flagyl + Voltaren
(13, 1, 3, 'PAN-B003', 2, 'Box', 200, 194.00, 155.00, 0, 0, 388.00, 78.00),
(13, 13, 23, 'FLG-B001', 1, 'Box', 100, 132.00, 110.00, 0, 0, 132.00, 22.00),
(13, 12, 22, 'VLT-B001', 2, 'Strip', 20, 105.00, 87.50, 0, 0, 210.00, 35.00),

-- INV-0014: Zyrtec 1 Box (Batch 2)
(14, 7, 14, 'ZYR-B002', 1, 'Box', 20, 192.00, 160.00, 0, 0, 192.00, 32.00);

-- =============================================
-- PURCHASE INVOICES (Sample purchases)
-- =============================================
INSERT INTO `purchase_invoices` (`invoice_number`, `supplier_id`, `branch_id`, `invoice_date`, `subtotal`, `discount`, `total`, `paid_amount`, `payment_status`, `notes`, `created_by`, `created_at`) VALUES
('SI-2026-001', 1, 1, '2026-05-15', 28000.00, 500, 27500.00, 27500.00, 'paid', 'Monthly stock purchase from Ahmed Medical', 1, '2026-05-15 10:00:00'),
('SI-2026-002', 2, 1, '2026-05-20', 45000.00, 0, 45000.00, 30000.00, 'partial', 'Antibiotics stock', 1, '2026-05-20 11:00:00'),
('SI-2026-003', 3, 1, '2026-06-01', 18500.00, 200, 18300.00, 18300.00, 'paid', 'Diabetes and cardiac medicines', 1, '2026-06-01 09:30:00'),
('SI-2026-004', 4, 1, '2026-06-10', 32000.00, 0, 32000.00, 0, 'unpaid', 'General stock replenishment', 1, '2026-06-10 14:00:00'),
('SI-2026-005', 5, 1, '2026-06-20', 12000.00, 0, 12000.00, 12000.00, 'paid', 'GI medicines', 1, '2026-06-20 10:30:00');

-- =============================================
-- EXPENSES (Last 2 months)
-- =============================================
INSERT INTO `expenses` (`category_id`, `branch_id`, `amount`, `expense_date`, `payment_method`, `description`, `created_by`, `status`, `created_at`) VALUES
(1, 1, 45000.00, '2026-05-01', 'Bank Transfer', 'Shop rent - May 2026', 1, 'approved', '2026-05-01 09:00:00'),
(2, 1, 120000.00, '2026-05-05', 'Bank Transfer', 'Staff salaries - May 2026', 1, 'approved', '2026-05-05 10:00:00'),
(3, 1, 8500.00, '2026-05-10', 'Cash', 'Electricity bill - May 2026', 1, 'approved', '2026-05-10 11:00:00'),
(4, 1, 3500.00, '2026-05-10', 'Cash', 'Internet bill - May 2026', 1, 'approved', '2026-05-10 11:30:00'),
(6, 1, 5000.00, '2026-05-20', 'Cash', 'AC repair and maintenance', 1, 'approved', '2026-05-20 14:00:00'),
(7, 1, 2500.00, '2026-05-25', 'Cash', 'Receipt rolls, labels, stationery', 1, 'approved', '2026-05-25 10:00:00'),
(1, 1, 45000.00, '2026-06-01', 'Bank Transfer', 'Shop rent - June 2026', 1, 'approved', '2026-06-01 09:00:00'),
(2, 1, 125000.00, '2026-06-05', 'Bank Transfer', 'Staff salaries - June 2026', 1, 'approved', '2026-06-05 10:00:00'),
(3, 1, 9200.00, '2026-06-12', 'Cash', 'Electricity bill - June 2026', 1, 'approved', '2026-06-12 11:00:00'),
(4, 1, 3500.00, '2026-06-12', 'Cash', 'Internet bill - June 2026', 1, 'approved', '2026-06-12 11:30:00'),
(5, 1, 4000.00, '2026-06-18', 'Cash', 'Delivery charges for stock', 1, 'approved', '2026-06-18 15:00:00'),
(8, 1, 1500.00, '2026-06-25', 'Cash', 'Water cooler refill + cleaning supplies', 1, 'approved', '2026-06-25 09:00:00');

-- =============================================
-- EMPLOYEES
-- =============================================
INSERT INTO `employees` (`user_id`, `name`, `phone`, `cnic`, `designation`, `department`, `salary`, `joining_date`, `branch_id`, `status`, `created_at`) VALUES
(1, 'Admin User', '0300-1234567', '35201-1234567-1', 'Administrator', 'Management', 80000, '2024-01-01', 1, 'active', NOW()),
(NULL, 'Ali Hassan', '0321-1112233', '35202-2345678-2', 'Pharmacist', 'Pharmacy', 55000, '2024-03-15', 1, 'active', NOW()),
(NULL, 'Sara Fatima', '0333-4445566', '35203-3456789-3', 'Cashier', 'Sales', 35000, '2024-06-01', 1, 'active', NOW()),
(NULL, 'Waqas Ahmed', '0345-7778899', '35204-4567890-4', 'Helper', 'Store', 25000, '2025-01-10', 1, 'active', NOW()),
(NULL, 'Hira Naz', '0312-0001122', '35205-5678901-5', 'Cashier', 'Sales', 35000, '2025-04-01', 1, 'active', NOW());

-- =============================================
-- SUPPLIER LEDGER ENTRIES
-- =============================================
INSERT INTO `supplier_ledger` (`supplier_id`, `transaction_type`, `reference_id`, `debit`, `credit`, `balance`, `description`, `created_at`) VALUES
(1, 'purchase', 1, 0, 27500.00, 27500.00, 'Purchase SI-2026-001', '2026-05-15 10:00:00'),
(1, 'payment', 1, 27500.00, 0, 0, 'Payment for SI-2026-001', '2026-05-15 10:00:00'),
(2, 'purchase', 2, 0, 45000.00, 45000.00, 'Purchase SI-2026-002', '2026-05-20 11:00:00'),
(2, 'payment', 2, 30000.00, 0, 15000.00, 'Partial payment for SI-2026-002', '2026-05-20 11:00:00'),
(3, 'purchase', 3, 0, 18300.00, 18300.00, 'Purchase SI-2026-003', '2026-06-01 09:30:00'),
(3, 'payment', 3, 18300.00, 0, 0, 'Payment for SI-2026-003', '2026-06-01 09:30:00'),
(4, 'purchase', 4, 0, 32000.00, 32000.00, 'Purchase SI-2026-004', '2026-06-10 14:00:00'),
(5, 'purchase', 5, 0, 12000.00, 12000.00, 'Purchase SI-2026-005', '2026-06-20 10:30:00'),
(5, 'payment', 5, 12000.00, 0, 0, 'Payment for SI-2026-005', '2026-06-20 10:30:00');

-- Update supplier balances
UPDATE `suppliers` SET `current_balance` = 0 WHERE `id` = 1;
UPDATE `suppliers` SET `current_balance` = 15000 WHERE `id` = 2;
UPDATE `suppliers` SET `current_balance` = 0 WHERE `id` = 3;
UPDATE `suppliers` SET `current_balance` = 32000 WHERE `id` = 4;
UPDATE `suppliers` SET `current_balance` = 0 WHERE `id` = 5;

-- =============================================
-- CUSTOMER LEDGER ENTRIES (for credit customers)
-- =============================================
INSERT INTO `customer_ledger` (`customer_id`, `transaction_type`, `reference_id`, `debit`, `credit`, `balance`, `description`, `created_at`) VALUES
(2, 'sale', 4, 840.00, 0, 2500.00, 'Sale Invoice: INV-20260626-0002', '2026-06-26 14:20:00'),
(5, 'sale', 6, 500.00, 0, 5000.00, 'Sale Invoice: INV-20260627-0002', '2026-06-27 15:30:00'),
(7, 'sale', NULL, 3500.00, 0, 3500.00, 'Previous balance', '2026-06-01 00:00:00');

-- Update customer balances match the ledger
UPDATE `customers` SET `current_balance` = 2500 WHERE `id` = 2;
UPDATE `customers` SET `current_balance` = 5000 WHERE `id` = 5;
UPDATE `customers` SET `current_balance` = 3500 WHERE `id` = 7;

-- =============================================
-- PAYMENT RECORDS
-- =============================================
INSERT INTO `payments` (`sale_id`, `customer_id`, `payment_method`, `amount`, `payment_date`, `created_by`, `created_at`) VALUES
(1, 1, 'Cash', 500.00, '2026-06-25', 1, '2026-06-25 10:15:00'),
(2, NULL, 'Cash', 100.00, '2026-06-25', 1, '2026-06-25 11:30:00'),
(3, 3, 'Cash', 1234.00, '2026-06-26', 1, '2026-06-26 09:45:00'),
(5, NULL, 'Cash', 215.00, '2026-06-27', 1, '2026-06-27 10:00:00'),
(6, 5, 'Cash', 1000.00, '2026-06-27', 1, '2026-06-27 15:30:00'),
(7, 4, 'Cash', 500.00, '2026-06-28', 1, '2026-06-28 09:15:00'),
(8, NULL, 'Cash', 100.00, '2026-06-28', 1, '2026-06-28 12:00:00'),
(9, 7, 'Card', 2050.00, '2026-06-29', 1, '2026-06-29 10:30:00'),
(10, NULL, 'Cash', 200.00, '2026-06-29', 1, '2026-06-29 16:45:00'),
(11, 9, 'Bank Transfer', 3000.00, '2026-06-30', 1, '2026-06-30 11:00:00'),
(12, NULL, 'Cash', 52.00, '2026-06-30', 1, '2026-06-30 14:30:00'),
(13, 1, 'Cash', 750.00, '2026-07-01', 1, '2026-07-01 09:00:00'),
(14, 6, 'Cash', 200.00, '2026-07-01', 1, '2026-07-01 10:45:00');

-- =============================================
-- NOTIFICATIONS (Sample alerts)
-- =============================================
INSERT INTO `notifications` (`type`, `title`, `message`, `reference_type`, `reference_id`, `is_read`, `created_at`) VALUES
('low_stock', 'Low Stock Alert', 'Cefspan 400mg is low in stock. Current: 50 tablets (Min: 15)', 'medicine', 15, 0, '2026-06-30 08:00:00'),
('low_stock', 'Low Stock Alert', 'Zithromax 500mg is low in stock. Current: 60 tablets (Min: 20)', 'medicine', 11, 0, '2026-06-30 08:00:00'),
('near_expiry', 'Near Expiry Alert', 'Panadol 500mg - Batch PAN-EXP01 expires in 45 days (15-Aug-2026)', 'batch', 35, 0, '2026-06-30 08:00:00'),
('near_expiry', 'Near Expiry Alert', 'Flagyl 400mg - Batch FLG-EXP01 expires in 29 days (30-Jul-2026)', 'batch', 36, 0, '2026-06-30 08:00:00'),
('system', 'System Backup', 'It has been 7 days since last backup. Please create a backup.', NULL, NULL, 1, '2026-06-28 00:00:00');

-- =============================================
-- SUPPLIER PAYMENTS
-- =============================================
INSERT INTO `supplier_payments` (`supplier_id`, `amount`, `payment_method`, `reference_no`, `payment_date`, `notes`, `created_by`, `created_at`) VALUES
(1, 27500.00, 'Bank Transfer', 'CHQ-001234', '2026-05-15', 'Full payment for SI-2026-001', 1, '2026-05-15 10:00:00'),
(2, 30000.00, 'Bank Transfer', 'CHQ-001235', '2026-05-20', 'Partial payment for SI-2026-002', 1, '2026-05-20 11:00:00'),
(3, 18300.00, 'Cash', NULL, '2026-06-01', 'Full payment for SI-2026-003', 1, '2026-06-01 09:30:00'),
(5, 12000.00, 'Cash', NULL, '2026-06-20', 'Full payment for SI-2026-005', 1, '2026-06-20 10:30:00');

-- =============================================
-- AUDIT LOGS (Sample entries)
-- =============================================
INSERT INTO `audit_logs` (`user_id`, `action`, `module`, `record_id`, `ip_address`, `created_at`) VALUES
(1, 'login', 'auth', 1, '127.0.0.1', '2026-06-25 09:00:00'),
(1, 'create_sale', 'pos', 1, '127.0.0.1', '2026-06-25 10:15:00'),
(1, 'create_sale', 'pos', 2, '127.0.0.1', '2026-06-25 11:30:00'),
(1, 'create', 'medicines', 1, '127.0.0.1', '2026-05-01 10:00:00'),
(1, 'create_purchase', 'purchases', 1, '127.0.0.1', '2026-05-15 10:00:00'),
(1, 'create_purchase', 'purchases', 2, '127.0.0.1', '2026-05-20 11:00:00'),
(1, 'create_sale', 'pos', 3, '127.0.0.1', '2026-06-26 09:45:00'),
(1, 'create_sale', 'pos', 4, '127.0.0.1', '2026-06-26 14:20:00'),
(1, 'update', 'settings', NULL, '127.0.0.1', '2026-06-01 08:00:00'),
(1, 'login', 'auth', 1, '127.0.0.1', '2026-06-30 09:00:00'),
(1, 'create_sale', 'pos', 11, '127.0.0.1', '2026-06-30 11:00:00'),
(1, 'create_sale', 'pos', 13, '127.0.0.1', '2026-07-01 09:00:00'),
(1, 'logout', 'auth', 1, '127.0.0.1', '2026-06-30 18:00:00');

-- =============================================
-- Done! Dummy data loaded successfully.
-- =============================================
