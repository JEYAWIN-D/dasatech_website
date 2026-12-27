<?php
/**
 * DASA TECH — RestoPOS Product Domain Data (/products/restopos)
 */
return [
    'problems' => [
        'Manual billing mistakes',
        'Slow counter operations',
        'Duplicate bills during network retries',
        'Confusion in kitchen token management',
        'Untracked parcel packaging costs',
        'Poor visibility of daily expenses',
        'Employee wage calculation mistakes',
        'Customer pending balances',
        'Cash and UPI reconciliation mismatches',
        'Unclear daily business profit',
        'Difficulty tracking supplier payments',
        'Missing transaction history',
    ],

    'roles' => [
        ['Super Admin', 'Full system administration, user management, permissions, settings, backups, and audit logs.'],
        ['Admin', 'Complete business operations, finance, expenses, wages, reports, and settings.'],
        ['Manager', 'Daily operations, discount approvals, shift closing, expenses, wages, and scheduled orders.'],
        ['Cashier', 'Touchscreen billing, split payments, kitchen tokens, customers, and shift cash counter.'],
        ['Parcel Operator', 'Parcel orders, scheduled & catering orders, packaging stock, and customer management.'],
        ['Inventory Operator', 'Menu items, packaging categories, stock tracking, and supplier purchase records.'],
    ],

    'workflow' => [
        ['01', 'Staff Login', 'Role-scoped JWT session login with frontend & backend RBAC verification.'],
        ['02', 'Opening Balances', 'Carry forward previous shift closing or verify opening Cash & Bank balances.'],
        ['03', 'Restaurant Billing', 'Touchscreen dine-in/parcel billing with F2/F6/F7/F8 shortcuts & Tamil/English UI.'],
        ['04', 'Payment Collection', 'Record Cash, GPay/UPI, Card, Bank Transfer, Split Payments, or Credit Pending.'],
        ['05', 'Kitchen Token Processing', 'Auto-generated tokens flow PENDING → PREPARING → READY → DELIVERED.'],
        ['06', 'Parcel & Scheduled Orders', 'Track takeaway, catering, transport, vessels given/returned, and advance dues.'],
        ['07', 'Expenses & Suppliers', 'Post electricity, rent, groceries, and supplier settlements directly to Cash/Bank ledger.'],
        ['08', 'Attendance & Wages', 'Mark Present/Half-day/Absent/Overtime and manage advances without double-counting.'],
        ['09', 'Customer Pending Settlement', 'Collect partial or full receivables against customer accounts with receipt history.'],
        ['10', 'Shift Closing & Reconciliation', 'Count physical cash denominations and detect exact shortage or excess automatically.'],
        ['11', 'Management Reports', 'Review daily sales, gross vs net collection, expenses, wages, and P&L trends.'],
        ['12', 'Backup & Data Recovery', 'Encrypted automated database backups with verified point-in-time restore capability.'],
    ],

    'business_types' => [
        'Restaurants', 'Small Hotels', 'Family Restaurants', 'Cafés', 'Bakeries',
        'Catering Businesses', 'Takeaway Counters', 'Parcel Shops', 'Food Courts', 'Multi-Counter Food Businesses',
    ],

    'faqs' => [
        ['q' => 'What is RestoPOS?', 'a' => 'RestoPOS is a touchscreen-first Restaurant Billing & Daily Business Management System built by DASA TECH. It connects POS billing, kitchen tokens, parcel & scheduled orders, expenses, employee wages, supplier payments, and Cash & Bank reconciliation in one platform.'],
        ['q' => 'Is RestoPOS only restaurant billing software?', 'a' => 'No. Beyond counter billing, RestoPOS includes a central financial ledger linking split payments, customer dues, daily expenses, supplier settlements, staff attendance & wages, packaging stock, and shift closing reconciliation.'],
        ['q' => 'Can RestoPOS manage dine-in and parcel orders?', 'a' => 'Yes. Cashiers and parcel operators can handle dine-in tables, takeaway parcels, delivery orders, and scheduled/catering orders with separate packaging tracking.'],
        ['q' => 'Does RestoPOS support Tamil language?', 'a' => 'Yes. RestoPOS supports Tamil, Tamil-English bilingual, and English interfaces so counter and kitchen staff can operate comfortably.'],
        ['q' => 'Can I enable or disable GST?', 'a' => 'Yes. GST is disabled by default and can be optionally enabled with configurable tax settings. Historical bills retain their original item prices and tax snapshots even if menu prices change later.'],
        ['q' => 'Does RestoPOS support split payments?', 'a' => 'Yes. A single bill can be settled across multiple methods—for example Cash, UPI, Card, and Credit Pending—and each portion posts to its respective financial account.'],
        ['q' => 'Can I track GPay, PhonePe and other UPI payments?', 'a' => 'Yes. Cash, GPay, PhonePe, Paytm, general UPI, Card, Bank Transfer, and Credit Pending are tracked and reconciled separately from physical cash.'],
        ['q' => 'Can RestoPOS manage kitchen tokens?', 'a' => 'Yes. Tokens generate automatically on billing and progress through PENDING, PREPARING, READY, and DELIVERED (or CANCELLED) with item remarks and reprint support.'],
        ['q' => 'Can I manage scheduled and catering orders?', 'a' => 'Yes. Scheduled, pre-planned, emergency, and catering orders track delivery date/time, customer/restaurant vehicle transport, advance payments, remaining balances, and vessels given/returned.'],
        ['q' => 'Can I track restaurant daily expenses?', 'a' => 'Yes. Daily expenses such as electricity, rent, groceries, maintenance, and transport are recorded and posted to the selected Cash or Bank account in the ledger.'],
        ['q' => 'Does it support employee attendance and wages?', 'a' => 'Yes. Track Present, Half-day, Absent, and Overtime attendance, daily/weekly/monthly/hourly wages, and employee advances & recoveries without double-counting ledger transactions.'],
        ['q' => 'Can I track customer pending balances?', 'a' => 'Yes. Customer accounts track advance payments, credit pending bills, partial or full settlements, and complete payment history.'],
        ['q' => 'How does Cash & Bank reconciliation work?', 'a' => 'RestoPOS computes Expected Closing = Opening Balance + Credits - Debits per account, lets managers enter physical cash denominations at shift close, and highlights exact shortages or excesses.'],
        ['q' => 'Can I use 58mm and 80mm thermal printers?', 'a' => 'RestoPOS supports 58mm and 80mm thermal receipt printing as well as A4 and A5 printing, subject to printer model, OS driver, and deployment configuration.'],
        ['q' => 'Can I manage multiple staff roles?', 'a' => 'Yes. Six structured roles—Super Admin, Admin, Manager, Cashier, Parcel Operator, and Inventory Operator—are enforced across both frontend UI and backend APIs.'],
        ['q' => 'Does RestoPOS support reports and profit-and-loss analysis?', 'a' => 'Yes. Management reports clearly separate daily sales, gross vs. net collection, pending receivables, category/item sales, daily expenses, employee wages, supplier balances, and P&L summaries.'],
        ['q' => 'Can I restore my restaurant data from backups?', 'a' => 'Yes. Encrypted database backups and tested restore procedures are built into the operational deployment workflow.'],
        ['q' => 'Is RestoPOS suitable for small restaurants?', 'a' => 'Yes. It is designed specifically for small and medium restaurants, hotels, cafés, bakeries, takeaway counters, and catering businesses that want simple counter speed with real financial control.'],
        ['q' => 'Can the system be customised for my restaurant?', 'a' => 'Yes. DASA TECH builds and configures RestoPOS around your specific counter count, menu/packaging setup, roles, and operational workflow.'],
        ['q' => 'How can I request a RestoPOS demonstration?', 'a' => 'Use the demo request form at the bottom of this page, call +91 76399 30148, or message DASA TECH directly on WhatsApp.'],
    ],
];
