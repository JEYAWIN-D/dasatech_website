<?php
/**
 * DASA TECH — DASA Pharmacy ERP Complete Product Data
 */
return [
    'id' => 'pharmacy-erp',
    'name' => 'DASA Pharmacy ERP',
    'category' => 'Healthcare & Pharmacy SaaS ERP',
    'live_url' => 'https://pharmacy.dasatech.in/',
    'seo_title' => 'DASA Pharmacy ERP | Enterprise Pharmacy Management & FEFO Billing Software – DASA TECH',
    'seo_desc' => 'Complete control over pharmacy inventory, batch & expiry tracking, procurement, FEFO dispensing, cold storage, POS billing, and multi-branch warehouses with DASA Pharmacy ERP.',
    'hero_img' => '/assets/img/media/dasa-pharmacy-erp.jpg',
    'hospital_img' => '/assets/img/lims/hero-lab.jpg',
    'warehouse_img' => '/assets/img/services/erp-warehouse-tablet.jpg',
    'cold_img' => '/assets/img/lims/inventory-reagents.jpg',
    'pos_img' => '/assets/img/lims/sample-phlebotomy.jpg',
    'security_img' => '/assets/img/lims/healthcare-security.jpg',

    'segments' => [
        ['Retail Pharmacy', 'Fast walk-in & prescription POS billing, batch stock deduction, and near-expiry alerts.', '/assets/img/media/dasa-pharmacy-erp.jpg'],
        ['Hospital Pharmacy', 'Doctor-verified prescription queues, inpatient/outpatient dispensing, and FEFO safety.', '/assets/img/lims/hero-lab.jpg'],
        ['Multi-Branch Chains', 'Centralized medicine catalog, inter-branch stock transfers, and consolidated reporting.', '/assets/img/lims/automated-analyzers.jpg'],
        ['Centralized Warehousing', 'Rack, compartment, shelf & bin management with GRN intake and cold-chain logs.', '/assets/img/services/erp-warehouse-tablet.jpg'],
    ],

    'challenges' => [
        ['Untracked medicine stock', 'Real-time batch & rack stock ledger across warehouses and counters.'],
        ['Expired medicine losses', 'Automated near-expiry alerts, quarantine workflows, and FEFO dispensing.'],
        ['Manual procurement processes', 'Structured Purchase Requests, approval flows, POs, and Goods Received Notes.'],
        ['Supplier payment confusion', 'Supplier invoices, payments, returns, and credit notes linked to every GRN.'],
        ['Disconnected branch inventory', 'Centralized multi-branch stock visibility and inter-branch stock transfers.'],
        ['Slow billing operations', 'Fast POS counter with prescription link, GST calculation, and thermal/A4 print.'],
        ['Inaccurate reports', 'Centralized Sales, Purchase, GRN, Expiry, Low-Stock, and Monthly reports.'],
        ['Poor visibility into performance', 'Role-aware dashboards with KPIs, active alerts, and branch comparisons.'],
    ],

    'modules' => [
        ['01', 'Dashboard & Business Intelligence', ['Role-aware dashboards', 'Sales KPIs & inventory overview', 'Purchase monitoring', 'Active process alerts & notifications']],
        ['02', 'Medicine Master Management', ['Generic and brand name catalog', 'Categories, manufacturers & GST setup', 'Prescription-required flags', 'Reorder thresholds & packaging status']],
        ['03', 'Supplier Management', ['Supplier directory & brand mapping', 'Medicine-supplier mapping', 'Purchase terms & price history', 'Supplier documents & performance tracking']],
        ['04', 'Procurement Management', ['Purchase Requests & Purchase Orders', 'Approval workflows & GRNs', 'Supplier invoices & payments', 'Supplier returns & credit notes']],
        ['05', 'Inventory & Batch Management', ['Real-time stock & batch numbers', 'Manufacturing & expiry dates', 'Warehouse & rack stock visibility', 'Stock movement history & ledger']],
        ['06', 'Expiry Management', ['Expiry & near-expiry alerts', 'Expired stock identification', 'Quarantine workflow', 'Batch-level tracking & expiry reports']],
        ['07', 'Warehouse Management', ['Multiple warehouses & rack setup', 'Compartments, shelves & bin locations', 'Warehouse stock tracking', 'Inter-branch stock transfers']],
        ['08', 'Cold Storage Management', ['Cold storage units & temp logging', 'Vaccine inventory tracking', 'Insulin inventory tracking', 'Cold-chain monitoring logs']],
        ['09', 'Prescription Management', ['Digital prescription entry', 'Doctor verification workflow', 'Prescription status tracking', 'Pending queues & dispensing handoff']],
        ['10', 'Medicine Dispensing', ['FEFO (First-Expired, First-Out) selection', 'Pharmacist verification', 'Dispensing records', 'Batch-level stock deduction']],
        ['11', 'Pharmacy POS & Billing', ['Fast counter & walk-in billing', 'Prescription-linked billing & GST', 'Multiple payment modes & cash register', 'Thermal & A4 invoice printing']],
        ['12', 'Sales & Returns', ['Sales history & invoice search', 'Customer purchase history', 'Patient returns & refund management', 'Supplier returns']],
        ['13', 'Reports & Analytics', ['Sales, Purchase & Inventory reports', 'Warehouse, Supplier & GRN reports', 'Payment, Expiry & Low-Stock reports', 'Monthly business summaries']],
        ['14', 'HR & Payroll', ['Employee directory, departments & roles', 'Shift & attendance management', 'Leave management', 'Payroll generation & employee documents']],
        ['15', 'Administration & Security', ['User, role & RBAC permission management', 'Application settings & expense tracking', 'Audit logs', 'JWT & refresh token authentication']],
    ],

    'workflow' => [
        ['01', 'Medicine Master Setup'],
        ['02', 'Purchase Request'],
        ['03', 'Purchase Order'],
        ['04', 'Goods Received Note'],
        ['05', 'Batch Creation'],
        ['06', 'Warehouse Storage'],
        ['07', 'Stock Transfer'],
        ['08', 'Prescription'],
        ['09', 'FEFO Dispensing'],
        ['10', 'POS Billing'],
        ['11', 'Payment'],
        ['12', 'Reports & Analytics'],
    ],

    'roles' => [
        'Admin' => ['Full RBAC permission control, multi-branch settings, audit logs, expense oversight, and user management.', ['All 15 Modules', 'RBAC Policy Control', 'Audit Logs', 'Branch Configuration']],
        'Pharmacy Manager' => ['Monitors daily sales KPIs, near-expiry stock, supplier performance, staff shifts, and branch transfers.', ['KPI Dashboard', 'Expiry Quarantine', 'Branch Transfers', 'Monthly Reports']],
        'Pharmacist' => ['Verifies digital prescriptions, executes FEFO batch allocation, and confirms safe dispensing records.', ['Prescription Queue', 'FEFO Allocation', 'Dispensing Verification', 'Cold-Chain Check']],
        'Billing Staff' => ['Runs fast counter POS billing for walk-in and prescription customers with GST and split payments.', ['Fast POS Counter', 'Cash Register', 'Thermal/A4 Print', 'Patient Returns']],
        'Inventory Staff' => ['Receives GRNs, assigns warehouse racks/bins, logs cold-storage temps, and tracks batch movements.', ['GRN Receiving', 'Rack & Bin Mapping', 'Batch Ledger', 'Near-Expiry Watch']],
        'Purchase Manager' => ['Manages supplier mappings, Purchase Requests, PO approvals, supplier invoices, and credit notes.', ['Purchase Requests', 'PO Approvals', 'Supplier Price History', 'Supplier Payments']],
        'Doctor' => ['Creates and verifies digital prescriptions and monitors prescription status before pharmacist handoff.', ['Digital Rx Entry', 'Rx Verification', 'Pending Queue', 'Dispensing Handoff']],
    ],

    'future_roadmap' => [
        'Barcode & QR scanner hardware integration',
        'WhatsApp, SMS & email patient/branch alerts',
        'Automated prescription refill reminders',
        'Direct GST return file exports',
        'Google OAuth single sign-on',
        'Self-service password reset workflow',
        'Scheduled automated database backups',
    ],
];
