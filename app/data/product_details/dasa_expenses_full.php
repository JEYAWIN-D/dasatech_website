<?php
/**
 * DASA TECH — DASA EXPENCES Complete SaaS Product Data
 */
return [
    'id' => 'dasa-expenses',
    'name' => 'DASA EXPENCES',
    'category' => 'Business Finance ERP / Project Financial Management SaaS',
    'live_url' => 'https://expense.dasatech.in',
    'seo_title' => 'DASA EXPENCES | Business Finance & Project Management ERP',
    'seo_desc' => 'Manage quotations, projects, milestone invoices, payments, expenses, treasury accounts, and project handovers with DASA EXPENCES, a connected business finance management platform by DASA TECH.',
    'hero_img' => '/assets/img/services/crm-automation.jpg',
    'ops_img' => '/assets/img/services/business-automation.jpg',

    'problems' => [
        ['Quotations managed in separate files', 'Versioned Quotation Studio keeps line items, tax, discounts, and client revisions centralized.'],
        ['Client revisions difficult to track', 'Every commercial update preserves full revision history before conversion.'],
        ['Project budgets disconnected from expenses', 'Vendor bills and project costs link directly to project budgets for real-time P&L visibility.'],
        ['Milestone payments missed or delayed', 'Progressive milestone invoicing tracks Draft, Issued, Partially Paid, Paid, and Overdue states.'],
        ['Multiple payment modes difficult to reconcile', 'Split-payment recording links Cash, UPI, Bank Transfer, Card, and Cheque to invoices.'],
        ['Cash, UPI, and bank balances tracked separately', 'Centralized Treasury tracks Cash-in-Hand, UPI, and Bank balances plus internal transfers.'],
        ['Project handover completed without financial clearance', 'Policy-based Handover Gatekeeper evaluates outstanding dues before closing a project.'],
        ['Financial records difficult to audit', 'Centralized journals, PIN-authorized payment records, and audit logs preserve traceability.'],
    ],

    'lifecycle' => [
        ['01', 'Lead Capture', 'Capture prospective client inquiries and project requirements.', 'Zero missed commercial leads'],
        ['02', 'Client Creation', 'Convert leads into structured profiles with GST and PAN records.', 'Clean billing master data'],
        ['03', 'Quotation & Negotiation', 'Build itemized proposals with tax/discount options and revision history.', 'Traceable commercial approvals'],
        ['04', 'Project Creation', 'Convert approved quotations into active projects without re-entering data.', 'Instant budget & milestone setup'],
        ['05', 'Milestone Invoicing', 'Issue progressive GST-configured milestone invoices with reminders.', 'Predictable billing cadence'],
        ['06', 'Payment Collection', 'Record Cash, Bank, UPI, Card, or Cheque splits with PIN authorization.', 'Verified receipt generation'],
        ['07', 'Treasury Management', 'Update Cash-in-Hand, UPI, and Bank balances and log internal transfers.', 'Centralized balance visibility'],
        ['08', 'Financial Reporting', 'Review cashflow, project profitability, expenses, and journals.', 'Clear margin & dues insight'],
        ['09', 'Project Handover', 'Evaluate outstanding dues against policy before issuing handover & AMC docs.', 'Controlled financial closure'],
    ],

    'modules' => [
        ['01', 'CRM & Client Management', ['Lead and inquiry capture', 'Lead-to-client conversion', 'Client profiles with GST & PAN records', 'Linked quotations, projects, and invoices']],
        ['02', 'Quotation Studio', ['Line-item pricing with fixed/% discounts', 'With Tax / Without Tax & GST options', 'AMC package options & revision history', 'PDF/print output & 1-click project conversion']],
        ['03', 'Project Financial Management', ['Project budget & milestone configuration', 'Invoiced versus collected amount tracking', 'Vendor expense tracking per project', 'Real-time project financial status']],
        ['04', 'Milestone Invoicing', ['Progressive milestone-linked billing', 'GST invoice configuration', 'Draft, Issued, Partially Paid, Paid & Overdue', 'Structured payment reminders']],
        ['05', 'Payment Collection', ['Cash, Bank, UPI, Credit Card & Cheque', 'Multiple payment-mode splits per invoice', '4-digit PIN-authorized receipt confirmation', 'Printable payment receipts']],
        ['06', 'Expenses & Vendor Management', ['Vendor profiles & vendor bills', 'Project-linked expense allocation', 'Employee information & categorization', 'Clear project cost visibility']],
        ['07', 'Treasury & Banking', ['Cash-in-hand & UPI account tracking', 'Bank account balance ledger', 'Internal fund transfers between accounts', 'Account-wise transaction history']],
        ['08', 'Financial Reports & Dashboard', ['Cashflow & project profitability views', 'Outstanding payments & expense summaries', 'Account balances & financial journals', 'Business performance reporting']],
        ['09', 'Organization & Administration', ['Multi-tenant organization separation', 'Team & role-based permissions', 'Organization settings & plan management', 'Audit logs, backup & recovery capabilities']],
    ],

    'comparison' => [
        ['Separate quotation files', 'Centralized quotation management'],
        ['Manual revision tracking', 'Quotation version history'],
        ['Disconnected project records', 'Connected project lifecycle'],
        ['Manual milestone tracking', 'Milestone-based billing'],
        ['Separate payment registers', 'Invoice-linked payment records'],
        ['Scattered expense records', 'Project-linked expense tracking'],
        ['Separate account balances', 'Centralized treasury visibility'],
        ['Informal handover checks', 'Configurable financial handover controls'],
        ['Manual reporting', 'Centralized financial reports'],
    ],

    'audiences' => [
        ['Software Development Companies', 'Track sprint/milestone billing, developer/vendor costs, and AMC renewals per client project.'],
        ['Web & Mobile App Agencies', 'Convert multi-revision scope proposals into milestone schedules without re-entering line items.'],
        ['Digital Marketing Agencies', 'Manage monthly retainers, ad-spend vendor bills, and client payment collections cleanly.'],
        ['IT Consulting Firms', 'Monitor advisory project budgets, phase invoices, and outstanding receivables.'],
        ['Freelance Software Contractors', 'Send GST-ready quotations, track UPI/bank receipts, and organize project expenses.'],
        ['Professional Service Providers', 'Keep client PAN/GST records, split receipts, and account balances in one place.'],
        ['Project-Based Contractors', 'Track material/subcontractor vendor bills against milestone collections before handover.'],
        ['Business Consulting Firms', 'Evaluate engagement profitability across consulting phases and team expenses.'],
        ['Creative & Production Agencies', 'Link shoot/production vendor expenses directly to client project budgets.'],
        ['Small & Medium Businesses', 'Replace scattered spreadsheets with structured quotations, treasury, and handover control.'],
    ],

    'faqs' => [
        ['q' => 'What is DASA EXPENCES?', 'a' => 'DASA EXPENCES is a Business Finance & Project Financial Management SaaS ERP by DASA TECH that connects lead capture, quotations, projects, milestone invoicing, payment collection, vendor expenses, treasury accounts, and project handovers.'],
        ['q' => 'Who should use DASA EXPENCES?', 'a' => 'It is built for project-driven businesses including software development companies, web/mobile and digital marketing agencies, IT consulting firms, contractors, freelancers, and SMEs.'],
        ['q' => 'Can I manage quotations and projects in one platform?', 'a' => 'Yes. Commercial quotations with line items, taxes, discounts, and revision history can be converted directly into active projects and milestone budgets without re-entering data.'],
        ['q' => 'Does it support milestone-based invoicing?', 'a' => 'Yes. Projects can be configured with progressive milestones linked to GST-configured invoices tracking Draft, Issued, Partially Paid, Paid, and Overdue statuses.'],
        ['q' => 'Can I record multiple payment modes for one invoice?', 'a' => 'Yes. A single invoice payment can be split across Cash, Bank Transfer, UPI, Credit Card, or Cheque while updating invoice balances and linked treasury accounts.'],
        ['q' => 'Can I track cash, UPI, and bank balances?', 'a' => 'Yes. The Treasury module tracks Cash-in-Hand, UPI accounts, and Bank account balances along with internal fund transfers and account-wise transaction histories.'],
        ['q' => 'Does it support vendor and employee expenses?', 'a' => 'Yes. You can maintain vendor profiles, log vendor bills, categorize expenses, and link costs directly to specific projects for accurate profitability visibility.'],
        ['q' => 'How does the project handover gatekeeper work?', 'a' => 'When a project reaches completion, the Handover Gatekeeper evaluates outstanding dues against your organization\'s configured handover policy. If dues exceed the permitted threshold, handover is restricted until clearance conditions are met.'],
        ['q' => 'Can I generate handover and completion documents?', 'a' => 'Yes. Once financial clearance is approved, authorized users can prepare project completion certificates, handover certificates, and applicable AMC contracts.'],
        ['q' => 'Does it support GST and tax configuration?', 'a' => 'Yes. Quotations and invoices support With Tax / Without Tax options, configurable GST settings, and client GST/PAN profile records.'],
        ['q' => 'Can multiple organizations use the platform?', 'a' => 'Yes. DASA EXPENCES supports multi-tenant organization separation with organization-level settings, team management, and SaaS administration.'],
        ['q' => 'Does it support role-based access?', 'a' => 'Yes. Organizations can assign team roles and permissions to control access to quotations, invoices, payments, treasury records, and handovers.'],
        ['q' => 'Can I track pending client payments?', 'a' => 'Yes. Dashboards and invoice reports highlight partially paid and overdue milestones along with total billed versus collected amounts.'],
        ['q' => 'Can I manage AMC contracts?', 'a' => 'Yes. Quotations support AMC package options, and approved project handovers can prepare AMC contract documentation where applicable.'],
        ['q' => 'Is DASA EXPENCES suitable for software and digital marketing agencies?', 'a' => 'Yes. Its quotation-to-milestone-to-handover workflow is specifically suited for agencies managing scope revisions, vendor/freelancer bills, retainers, and final client deliverables.'],
    ],
];
