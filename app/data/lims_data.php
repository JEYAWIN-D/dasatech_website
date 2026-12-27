<?php
/**
 * DASA TECH — Laboratory Management System (LIMS) Domain Data
 * Featured Project: Dwaragaa Sai Diagnostics, Tirupur
 */
return [
    'departments' => [
        ['01', 'Patient Registration', 'Lifetime ID, duplicate & fuzzy matching, family linking'],
        ['02', 'Front Desk & Billing', 'Test/package selection, billing & payment release rules'],
        ['03', 'Phlebotomy', 'Patient identity verification, tube-type & fasting checks'],
        ['04', 'Sample Receiving', 'Barcode receiving verification & rejection workflows'],
        ['05', 'Laboratory Testing', 'STAT/Urgent/Routine worklists & ASTM/HL7 analyzer sync'],
        ['06', 'Clinical Validation', 'Technical validator review, delta checks & flags'],
        ['07', 'Pathologist Authorization', 'Maker-checker sign-off & critical call-back logs'],
        ['08', 'Report Generation', 'Bilingual English/Tamil A4 PDF with SHA-256 & QR'],
        ['09', 'Quality Control', 'Levey-Jennings charts, Westgard rules & CAPA'],
        ['10', 'Inventory & Procurement', '3-way matching, FEFO reagent issuing & expiry locks'],
        ['11', 'Hospital Partnerships', 'Bulk CSV/FHIR R4 orders, credit limits & statements'],
        ['12', 'Management Analytics', 'Revenue by channel, TAT compliance & pending alerts'],
    ],

    'workflow_steps' => [
        ['01', 'Patient Registration', 'Walk-in, appointment, or home collection with unique lifetime ID'],
        ['02', 'Test Selection & Billing', 'Package selection, duplicate test check & billing'],
        ['03', 'Sample Collection', 'Phlebotomy identity check, fasting & minimum tube calculation'],
        ['04', 'Barcode Generation', 'Code128 barcode & QR sample identification stickers'],
        ['05', 'Sample Receiving', 'Chain-of-custody verification & rejection/recollection triggers'],
        ['06', 'Laboratory Worklist', 'Priority-sorted queues (STAT, Urgent, Routine) & TAT timers'],
        ['07', 'Testing & Analyzer Integration', 'ASTM E1381 & HL7 v2 bidirectional analyzer communication'],
        ['08', 'Quality Control', 'Levey-Jennings & Westgard rule evaluation with auto-holds'],
        ['09', 'Technical Validation', 'Calculated parameters, delta checks & LOW/HIGH/CRITICAL flags'],
        ['10', 'Pathologist Authorization', 'Maker-checker digital sign-off & critical read-back logging'],
        ['11', 'Digital Report Generation', 'Bilingual English/Tamil A4 PDF with embedded fonts & SHA-256'],
        ['12', 'QR Verification & Delivery', 'VALID/SUPERSEDED/INVALID QR check & patient/doctor/hospital access'],
    ],

    'westgard_rules' => [
        ['1-2s', 'Warning rule: single control measurement exceeds ±2 SD from the mean.'],
        ['1-3s', 'Rejection rule: single control measurement exceeds ±3 SD (random error).'],
        ['2-2s', 'Rejection rule: two consecutive controls exceed ±2 SD on the same side (systematic error).'],
        ['R-4s', 'Rejection rule: range between two controls within a run exceeds 4 SD.'],
        ['4-1s', 'Rejection rule: four consecutive controls exceed ±1 SD on the same side.'],
        ['10x', 'Rejection rule: ten consecutive control measurements fall on the same side of the mean.'],
    ],

    'faqs' => [
        ['q' => 'What is a Laboratory Information Management System (LIMS)?', 'a' => 'A Laboratory Information Management System (LIMS) is an integrated healthcare software platform that manages the complete diagnostic laboratory lifecycle—from patient registration, billing, phlebotomy, and barcode sample tracking to analyzer integration, clinical validation, pathologist authorization, bilingual PDF reporting, quality control, and reagent inventory.'],
        ['q' => 'How does laboratory management software work?', 'a' => 'Every department operates on one shared relational database. When a patient registers, the system generates a unique lifetime ID, computes required vacutainer tubes, prints Code128 barcodes, routes samples to technician worklists, ingests analyzer readings, enforces Westgard QC checks and three-level validation, and issues SHA-256 QR-verified reports.'],
        ['q' => 'Can LIMS integrate with automated laboratory analysers?', 'a' => 'Yes. The architecture supports automated analyzer communication using ASTM E1381 and HL7 v2 protocols with duplicate message protection, calibration monitoring, automatic calculated fields, delta checks, and LOW/HIGH/CRITICAL flagging.'],
        ['q' => 'Does laboratory software support barcode sample tracking?', 'a' => 'Yes. It includes Code128 barcode and QR code generation, tube-type identification, fasting status checks, minimum tube calculation, chain-of-custody tracking, sample receiving verification, rejection handling, and automatic recollection tasks.'],
        ['q' => 'Can LIMS manage patient registration and billing?', 'a' => 'Yes. Front-desk modules handle walk-in registration, appointments, home collection booking, lifetime unique patient IDs, duplicate/fuzzy patient detection, family linking, live waiting queue displays, duplicate test detection, and integrated billing with payment-based report release controls.'],
        ['q' => 'Does the system support pathology report authorization?', 'a' => 'Yes. It enforces a three-level maker-checker workflow: technician result entry, technical validator review, and pathologist authorization—alongside critical result alerts, call-back documentation, read-back confirmation, and version-controlled amendments.'],
        ['q' => 'Can patients download reports online?', 'a' => 'Yes. Through the OTP-authenticated Patient Portal, patients can switch between linked family members, track sample status, check payment status, view historical result trends, book home collections, and download QR-verified A4 PDF reports.'],
        ['q' => 'Does the system support hospital and doctor portals?', 'a' => 'Yes. Referring doctors get secure access to referred patient reports and historical trends, while partner hospitals receive bulk order uploads, sample manifests, CSV imports, FHIR R4 and webhook integrations (where scoped), credit limits, and monthly statements.'],
        ['q' => 'Can laboratory software support multiple branches?', 'a' => 'Yes. Role-based access control (RBAC) supports branch-level scoping, centralized master test catalogues, hospital data isolation, and consolidated multi-branch management analytics.'],
        ['q' => 'Can LIMS integrate with mobile applications?', 'a' => 'Yes. The API-first REST backend is designed to power Phase 2 mobile applications for patients, home-collection phlebotomists, doctors, and hospital partners with live tracking and push notifications.'],
        ['q' => 'How does laboratory quality control work in LIMS?', 'a' => 'The NABL-oriented QC module tracks Levey-Jennings charts (±1, ±2, ±3 SD), evaluates Westgard rules (1-2s, 1-3s, 2-2s, R-4s, 4-1s, 10x), triggers automatic patient result holds on QC failures, manages CAPA workflows, tracks SOP acknowledgments, and logs equipment calibration. (Software support for NABL-oriented workflows does not by itself constitute NABL accreditation.)'],
        ['q' => 'Can DASA TECH develop custom laboratory management software?', 'a' => 'Yes. DASA TECH engineers custom LIMS and healthcare ERP platforms—such as the integrated ecosystem built for Dwaragaa Sai Diagnostics in Tirupur—tailored to your diagnostic centre, pathology lab, or multi-branch hospital requirements.'],
    ],
];
