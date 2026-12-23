<?php
/**
 * DASA TECH — Complete Product Catalog (Part 2: Smart Automation Solutions)
 */
$PRODUCTS_DETAIL_CATALOG += [
    'home-automation' => [
        'id' => 'home-automation',
        'name' => 'DASA SmartHome Automation',
        'sector' => 'Home Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Nexomatic – In Collaboration with DASA TECH',
        'tagline' => 'Residential Smart Switches, AC/TV Control, Curtains, Safety Sensors & Local Scenes',
        'intro' => 'Delivered through Nexomatic – In Collaboration with DASA TECH, our residential automation suite brings comfort, energy awareness, water tank protection, and safety monitoring to Indian apartments and villas.',
        'img' => '/assets/img/services/home-automation.jpg',
        'img_alt' => 'DASA SmartHome residential automation living room',
        'gallery' => [
            ['src' => '/assets/img/services/home-touch-panel.jpg', 'caption' => 'Glass Touch Keypad & Automated Curtains (Conceptual / Studio Visual)'],
            ['src' => '/assets/img/services/home-security-gate.jpg', 'caption' => 'Smart Gate Automation & Residential CCTV (Conceptual / Studio Visual)'],
        ],
        'challenges' => [
            'High electricity bills from ACs, geysers, and room lights left running unnecessarily.',
            'Daily overhead water tank overflows, motor dry-run damage, and forgotten open compound gates.',
            'Difficulty monitoring elderly parents living alone or detecting kitchen gas leaks early.',
            'Fear of breaking finished walls to install smart switches in existing apartments.',
        ],
        'overview' => [
            'purpose' => 'Automate residential lighting, climate, curtains, gates, water tanks, and home safety.',
            'audience' => '1 BHK, 2 BHK, 3 BHK homeowners, villa builders, and families caring for elderly parents.',
            'environment' => 'Retrofit or new-build smart modules paired with a local Home Hub, wall switches, and mobile app.',
            'operations' => 'Room-wise switching, IR AC/TV control, scheduled scenes, tank/gate automation, and safety alerts.',
        ],
        'modules' => [
            [
                'name' => 'Smart Lighting, Switches & Curtains',
                'desc' => 'Control lights, fans, geysers, and motorized curtains via wall touch panels, app, or voice.',
                'functions' => ['Retrofit behind existing switchboards', 'Room-wise & whole-home scenes', 'Physical switch manual override intact'],
                'benefit' => 'Upgrades existing homes cleanly without wall hacking.',
            ],
            [
                'name' => 'Climate (AC/TV IR) & Energy Insights',
                'desc' => 'Schedule ACs and appliances, monitor estimated consumption trends, and cut standby waste.',
                'functions' => ['Universal IR control for ACs/TVs', 'Device-wise runtime & bill insights', 'Automated sleep/away cutoffs'],
                'benefit' => 'Helps households reduce avoidable monthly electricity bills.',
            ],
            [
                'name' => 'Water Tank, Smart Gate & CCTV Kits',
                'desc' => 'Ultrasonic pump cutoff, app/remote gate control, and Nexomatic Hub NVR camera viewing.',
                'functions' => ['Dry-run & overflow pump protection', 'Entry logs & auto-close gate rules', 'Multi-camera motion clip viewing'],
                'benefit' => 'Eliminates daily water/gate chores and improves perimeter security.',
            ],
            [
                'name' => 'Safety & Elderly Care Sensors',
                'desc' => 'Gas leak, smoke, PIR motion, door/window, and indoor AQI monitoring with instant alerts.',
                'functions' => ['Local siren + mobile push alerts', 'Elderly inactivity/motion rules', 'Low-battery & tamper alerts'],
                'benefit' => 'Provides proactive family safety whether you are at home or traveling.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Free Site Visit', 'desc' => 'Assess switchboards, Wi-Fi coverage, water tank, and main gate on site.'],
            ['step' => '02', 'title' => 'Configuration Selection', 'desc' => 'Choose Starter, Essential, Smart Living, or Luxury setup per room.'],
            ['step' => '03', 'title' => 'Clean Installation', 'desc' => 'Install smart modules, hub, and sensors with zero wall damage in retrofits.'],
            ['step' => '04', 'title' => 'App & Scene Handover', 'desc' => 'Configure family accounts, smart scenes, and walk through daily usage.'],
        ],
        'benefits' => [
            'Local switches and supported hub rules keep working if home internet drops',
            'Retrofit-friendly installation preserving existing interior finishes',
            'Unified control across lights, AC, water tank, gate, CCTV, and safety sensors',
            'Dedicated local site assessment and support in Tamil Nadu',
        ],
        'roles' => [
            ['role' => 'Primary Homeowner', 'resp' => 'Full system setup, scenes, security alerts, and family access management.', 'scope' => 'All rooms & kits'],
            ['role' => 'Family Members', 'resp' => 'Daily room control, scenes, and gate access as permitted.', 'scope' => 'Assigned rooms/scenes'],
            ['role' => 'Elderly / Guests', 'resp' => 'Simple tactile wall switches or room kiosk tablet one-tap scenes.', 'scope' => 'Physical & kiosk UI'],
        ],
        'integrations' => [
            'Supported' => ['Nexomatic Home Hub & Kiosk Tablet', 'Android/iOS control app', 'IR-controlled ACs & TVs'],
            'Internet-Dependent Features' => ['Remote out-of-home control', 'Voice assistant integrations', 'Away push alerts'],
        ],
        'security' => [
            'Owner-managed family permissions and guest access controls',
            'Local-first operation for physical switches and supported hub scenes',
            'Tamper, gas, smoke, and low-battery alerting',
        ],
        'faqs' => [
            ['q' => 'Does SmartHome Automation work if our Wi-Fi or broadband goes down?', 'a' => 'Physical wall switches and supported local automation rules continue functioning on your home network; remote app control from outside the house requires internet.'],
            ['q' => 'How much does a home setup cost?', 'a' => 'Pricing depends on BHK size, switchboard count, and chosen kits (Starter, Essential, Smart Living, Luxury). Book a free site visit on +91 76399 30148 for a custom quote.'],
        ],
        'related' => ['hotel-automation', 'office-automation', 'iot-telemetry'],
    ],

    'hospital-automation' => [
        'id' => 'hospital-automation',
        'name' => 'DASA Hospital & Clinical Automation',
        'sector' => 'Hospital Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Available (Custom Engineering)',
        'tagline' => 'Patient Room Controls, OT Environmental Telemetry & Nurse Call Integration',
        'intro' => 'Engineered for hospitals, nursing homes, and diagnostic centres seeking reliable nurse-call alerting, operation theatre temperature/humidity/pressure logging, and patient room comfort automation.',
        'img' => '/assets/img/services/industrial-iot.jpg',
        'img_alt' => 'Hospital and clinical environmental telemetry automation',
        'challenges' => [
            'Delayed nurse-call response times when bedside alerts rely on legacy buzzer wiring without audit logs.',
            'Manual paper logs for Operation Theatre (OT) and cleanroom temperature, humidity, and pressure.',
            'High hospital HVAC energy bills from empty consultation rooms and waiting halls.',
        ],
        'overview' => [
            'purpose' => 'Automate ward/OT environmental monitoring, nurse-call desk visibility, and clinical energy control.',
            'audience' => 'Multi-specialty hospitals, surgical centers, diagnostic labs, and maternity clinics.',
            'environment' => 'Local ward gateways + nursing station display consoles + central engineering dashboard.',
            'operations' => 'Bedside call alerting, OT temp/RH/DP logging, medical gas pressure alerts, and HVAC scheduling.',
        ],
        'modules' => [
            [
                'name' => 'Nursing Station Call & Alert Desk',
                'desc' => 'Track bedside nurse calls, code-blue triggers, and response-time acknowledgement logs.',
                'functions' => ['Room/bed priority call routing', 'Corridor indicator lights', 'Response timestamp audit logs'],
                'benefit' => 'Improves ward responsiveness and accountability.',
            ],
            [
                'name' => 'OT & Cleanroom Environmental Telemetry',
                'desc' => 'Continuous digital monitoring of OT temperature, relative humidity, and differential pressure.',
                'functions' => ['Threshold breach alarms', 'Automated digital log exports', 'Multi-OT central view'],
                'benefit' => 'Replaces error-prone manual clipboard checks with continuous records.',
            ],
            [
                'name' => 'Patient Room Comfort & HVAC Control',
                'desc' => 'Automated lighting scenes, circadian dimming, and occupancy-based HVAC setback in non-critical zones.',
                'functions' => ['Bedside lighting & curtain control', 'Waiting-hall occupancy scheduling', 'Power sub-metering'],
                'benefit' => 'Enhances patient comfort while reducing unnecessary ward energy waste.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Clinical Zone Audit', 'desc' => 'Map OTs, ICUs, wards, and nursing stations with hospital engineering staff.'],
            ['step' => '02', 'title' => 'Sensor & Console Setup', 'desc' => 'Install environmental sensors, nurse-call nodes, and local station displays.'],
            ['step' => '03', 'title' => 'Threshold & Escalation', 'desc' => 'Configure safe temp/RH/pressure bands and nurse escalation alerts.'],
            ['step' => '04', 'title' => 'Commissioning & Logging', 'desc' => 'Verify alarm response and enable automated daily audit log archives.'],
        ],
        'benefits' => [
            'Continuous digital records supporting hospital quality & audit teams',
            'Faster ward visibility at nursing stations with clear acknowledgement logs',
            'Lower HVAC waste in lobbies and vacant consultation wings',
        ],
        'roles' => [
            ['role' => 'Nursing Supervisor', 'resp' => 'Monitor live ward calls and acknowledge patient alerts.', 'scope' => 'Assigned ward station'],
            ['role' => 'Biomedical / Facility Engineer', 'resp' => 'Monitor OT/cleanroom telemetry, thresholds, and HVAC.', 'scope' => 'Engineering console'],
            ['role' => 'Medical Superintendent', 'resp' => 'Review response-time logs and environmental compliance exports.', 'scope' => 'Read-only audit reports'],
        ],
        'integrations' => [
            'Supported' => ['Local ward LAN dashboards', 'CSV/PDF environmental log exports', 'Modbus/sensor gateways'],
            'Important Note' => ['Designed as monitoring & workflow support—never replaces certified primary medical life-support equipment.'],
        ],
        'security' => [
            'Local hospital LAN operation ensuring alerts work independently of external internet',
            'Immutable timestamped alert and environmental log history',
            'Role-separated access between ward staff and engineering admins',
        ],
        'faqs' => [
            ['q' => 'Does the nurse-call or OT monitor stop working if internet goes down?', 'a' => 'No. Ward nursing station consoles and local alarm rules operate over your internal hospital network independently of external internet.'],
        ],
        'related' => ['cold-storage-automation', 'office-automation', 'iot-telemetry'],
    ],

    'office-automation' => [
        'id' => 'office-automation',
        'name' => 'DASA Office & Workplace Automation',
        'sector' => 'Office Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Available (Custom Deployment)',
        'tagline' => 'Smart Conference Rooms, Occupancy HVAC Cutoff & Workplace Energy Management',
        'intro' => 'Reduce commercial electricity waste and streamline daily office operations with one-touch boardroom scenes, occupancy-driven AC/lighting cutoffs, and indoor air quality monitoring.',
        'img' => '/assets/img/services/crm-automation.jpg',
        'img_alt' => 'Modern automated commercial office and conference room',
        'challenges' => [
            'Conference rooms and cabins stay air-conditioned and brightly lit hours after meetings end.',
            'Starting client presentations wastes time adjusting blinds, lights, and AC remotes separately.',
            'Poor ventilation and high CO2 in closed meeting rooms causes afternoon staff fatigue.',
        ],
        'overview' => [
            'purpose' => 'Automate office lighting, HVAC, meeting room scenes, and commercial energy monitoring.',
            'audience' => 'Corporate offices, IT parks, co-working spaces, banks, and commercial showrooms.',
            'environment' => 'Floor-level automation controllers + occupancy/IAQ sensors + facility admin dashboard.',
            'operations' => '1-touch presentation scenes, inactivity auto-cutoff, daylight dimming, and energy sub-metering.',
        ],
        'modules' => [
            [
                'name' => '1-Touch Boardroom & Conference Scenes',
                'desc' => 'Wall keypad or tablet launches Presentation, Video Call, or All-Off scenes instantly.',
                'functions' => ['Synchronized lights, blinds & AC', 'Post-meeting inactivity cutoff', 'Simple wall touch control'],
                'benefit' => 'Creates an impressive client-ready meeting experience every time.',
            ],
            [
                'name' => 'Occupancy & Daylight Energy Cutoff',
                'desc' => 'Automatically turns off unoccupied cabin ACs/lights after configurable idle windows.',
                'functions' => ['PIR/mmWave presence sensing', 'Schedule-based after-hours sweep', 'Floor-wise kWh metering'],
                'benefit' => 'Cuts avoidable commercial power bills without inconveniencing staff.',
            ],
            [
                'name' => 'Workplace IAQ & Access Integration',
                'desc' => 'Monitor indoor CO2/temp/humidity and optionally bridge RFID attendance into HRMS.',
                'functions' => ['Fresh-air ventilation alerts', 'Zone comfort dashboards', 'Optional HRMS attendance API'],
                'benefit' => 'Maintains alert, comfortable workspaces throughout the workday.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Floor & Circuit Survey', 'desc' => 'Map meeting rooms, workstations, HVAC zones, and DB panels.'],
            ['step' => '02', 'title' => 'Sensor & Switch Retrofit', 'desc' => 'Install presence sensors, smart relays, and boardroom keypads.'],
            ['step' => '03', 'title' => 'Scene & Cutoff Rules', 'desc' => 'Program workday schedules, inactivity timers, and presentation scenes.'],
            ['step' => '04', 'title' => 'Energy Tracking', 'desc' => 'Monitor floor-wise electricity savings via the facility dashboard.'],
        ],
        'benefits' => [
            'Eliminates after-hours AC and lighting waste automatically',
            'Polished, effortless boardroom experience for executive and client meetings',
            'Floor-by-floor visibility into peak commercial energy demand',
        ],
        'roles' => [
            ['role' => 'Facility / Admin Manager', 'resp' => 'Manage schedules, cutoff timers, and energy dashboards.', 'scope' => 'All office floors'],
            ['role' => 'Staff / Meeting Hosts', 'resp' => 'Trigger one-touch room scenes via wall keypads.', 'scope' => 'Room controls'],
        ],
        'integrations' => [
            'Supported' => ['Standard HVAC IR/relay controls', 'Energy sub-meters', 'Web facility console'],
            'Optional' => ['Biometric/RFID turnstile sync with DASA HRMS'],
        ],
        'security' => [
            'Role-restricted facility admin schedule overrides',
            'Local controller fallback if internet drops',
            'Audit logs on energy and access events',
        ],
        'faqs' => [
            ['q' => 'Can this be installed in a leased office without major rewiring?', 'a' => 'Yes. Wireless presence sensors and modular switch controllers retrofit cleanly into existing false ceilings and switchboards.'],
        ],
        'related' => ['home-automation', 'hotel-automation', 'iot-telemetry'],
    ],

    'hotel-automation' => [
        'id' => 'hotel-automation',
        'name' => 'DASA Hotel Automation (GRMS)',
        'sector' => 'Hotel Automation (GRMS)',
        'category' => 'Smart Automation Solutions',
        'status' => 'Available (Custom Deployment)',
        'tagline' => 'Guest Room Management System, Welcome Scenes, DND/MUR Glass & Vacancy Energy Cutoff',
        'intro' => 'Elevate guest experience while cutting unoccupied-room HVAC costs with coordinated welcome scenes, bedside master touch panels, digital DND/MUR corridor indicators, and front-desk visibility.',
        'img' => '/assets/img/services/home-touch-panel.jpg',
        'img_alt' => 'Luxury hotel guest room smart touch control panel',
        'challenges' => [
            'Guests leave ACs and lights running all day when stepping out of rooms.',
            'Hanging paper Do-Not-Disturb tags get knocked off, causing awkward housekeeping interruptions.',
            'Multiple unmarked wall switches confuse guests in unfamiliar hotel rooms.',
        ],
        'overview' => [
            'purpose' => 'Deliver luxury guest room comfort alongside automated vacancy energy conservation.',
            'audience' => 'Boutique hotels, business hotels, resorts, and serviced apartments.',
            'environment' => 'In-room GRMS controller + bedside/corridor glass panels + central front-desk dashboard.',
            'operations' => 'Welcome scenes, bedside master off, digital DND/MUR status, and vacancy HVAC setback.',
        ],
        'modules' => [
            [
                'name' => 'Welcome Scenes & Bedside Master Glass',
                'desc' => 'Triggers warm welcome lighting and curtains on entry; lets guests control everything from bedside.',
                'functions' => ['1-tap Master Off at bedside', 'Reading, Relax & Night scenes', 'Motorized curtain integration'],
                'benefit' => 'Delivers memorable 5-star room usability without switch clutter.',
            ],
            [
                'name' => 'Digital DND / Make-Up-Room Corridor Panels',
                'desc' => 'Sleek illuminated doorplate showing room number, DND, or Make-Up-Room status.',
                'functions' => ['Bedside DND/MUR toggle', 'Housekeeping dashboard alerts', 'Bell/doorbell chime integration'],
                'benefit' => 'Eliminates paper door hangers and coordinates housekeeping cleanly.',
            ],
            [
                'name' => 'Vacancy HVAC Setback & Front-Desk Status',
                'desc' => 'Automatically steps back AC/power when room is unoccupied and reports status centrally.',
                'functions' => ['Occupancy/keycard-linked setback', 'Door-open AC pause rules', 'Central room energy monitoring'],
                'benefit' => 'Reduces unnecessary hospitality electricity costs year-round.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Mockup Room Setup', 'desc' => 'Configure one sample room with glass panels, relays, and scenes for approval.'],
            ['step' => '02', 'title' => 'Floor Rollout', 'desc' => 'Deploy in-room controllers and corridor DND/MUR plates across floors.'],
            ['step' => '03', 'title' => 'Front-Desk Sync', 'desc' => 'Connect room occupancy and housekeeping states to central desk console.'],
        ],
        'benefits' => [
            'Modern luxury room aesthetic with intuitive bedside master controls',
            'Automated HVAC setback on room vacancy without manual staff checks',
            'Instant housekeeping visibility into Make-Up-Room and DND requests',
        ],
        'roles' => [
            ['role' => 'Hotel Guest', 'resp' => 'Control room lights, AC, curtains, and DND/MUR status.', 'scope' => 'In-room touch panels'],
            ['role' => 'Housekeeping & Front Desk', 'resp' => 'View room occupancy, MUR, and DND status across floors.', 'scope' => 'Central GRMS console'],
            ['role' => 'Chief Engineer', 'resp' => 'Monitor room HVAC setback rules and electrical health.', 'scope' => 'Engineering admin'],
        ],
        'integrations' => [
            'Supported' => ['Central GRMS front-desk console', 'Keycard / occupancy sensors', 'Capacitive glass panels'],
            'Optional' => ['Property Management System (PMS) check-in webhook bridge where supported'],
        ],
        'security' => [
            'Isolated room controllers—one room network fault never affects other rooms',
            'Local manual switch backup in every guest room',
            'Role-restricted front-desk & engineering access',
        ],
        'faqs' => [
            ['q' => 'Can we test GRMS in a single sample room before rolling out to all rooms?', 'a' => 'Yes. We recommend starting with a 1-room mockup installation so management can verify panel finish, scenes, and wiring before full deployment.'],
        ],
        'related' => ['home-automation', 'office-automation', 'iot-telemetry'],
    ],

    'industrial-automation' => [
        'id' => 'industrial-automation',
        'name' => 'DASA Industrial Automation & Plant Telemetry',
        'sector' => 'Industrial Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Production Deployed',
        'tagline' => 'Machine OEE Monitoring, PLC/SCADA Gateways, Energy Sub-Metering & NFC Shop-Floor',
        'intro' => 'Built specifically for factories, foundries, and textile plants—connecting physical machinery, PLCs, and energy meters to live OEE dashboards and automated shift alerts.',
        'img' => '/assets/img/services/industrial-iot.jpg',
        'img_alt' => 'Industrial automation plant telemetry and machinery monitoring',
        'challenges' => [
            'Unplanned motor/spindle downtime and idle shifts go unnoticed until end-of-month output drops.',
            'High-tension plant power factor penalties and heavy machine energy waste go unmeasured per machine.',
            'Existing PLCs operate as isolated islands with no consolidated management dashboard.',
        ],
        'overview' => [
            'purpose' => 'Monitor machine uptime, power consumption, and production flow across factory floors.',
            'audience' => 'Textile mills, CNC/engineering units, foundries, and process manufacturing plants.',
            'environment' => 'Rugged industrial edge gateways + plant/cloud telemetry server + supervisor dashboards.',
            'operations' => 'Machine state logging, kWh sub-metering, PLC register reads, and NFC job tracking.',
        ],
        'modules' => [
            [
                'name' => 'Machine Run/Idle/Fault OEE Telemetry',
                'desc' => 'Track live machine states, shift runtimes, and operator-tagged stoppage reasons.',
                'functions' => ['Real-time floor layout status', 'Shift-wise uptime & idle breakdown', 'Automated stoppage alerts'],
                'benefit' => 'Reveals hidden capacity bottlenecks across shifts.',
            ],
            [
                'name' => 'PLC & Energy Sub-Metering Gateways',
                'desc' => 'Read supported Modbus/OPC UA registers and per-machine kWh/power factor meters.',
                'functions' => ['Per-line kWh & PF monitoring', 'Motor current/vibration anomaly alerts', 'Store-and-forward edge buffer'],
                'benefit' => 'Helps maintenance teams prevent motor burnouts and avoid PF penalties.',
            ],
            [
                'name' => 'NFC Workstation & ERP Integration',
                'desc' => 'Connect shop-floor batch completions directly into DASA Factory/Textile ERP.',
                'functions' => ['Touchless NFC job-card taps', 'Direct shift output sync to ERP', 'Supervisor tablet views'],
                'benefit' => 'Eliminates paper shift registers and manual Excel re-entry.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Plant & Panel Audit', 'desc' => 'Inspect electrical panels, PLC ports, and machine signal points.'],
            ['step' => '02', 'title' => 'Edge Gateway Install', 'desc' => 'Mount industrial gateways and current/energy meters safely in parallel.'],
            ['step' => '03', 'title' => 'Telemetry & Alerts', 'desc' => 'Stream encrypted readings to plant dashboard and set fault thresholds.'],
            ['step' => '04', 'title' => 'OEE & ERP Sync', 'desc' => 'Review daily shift efficiency and sync output to management reports.'],
        ],
        'benefits' => [
            'Real-time visibility into machine utilization across shifts without manual tallies',
            'Safe non-intrusive read telemetry preserving existing machine safety interlocks',
            'Direct integration path with DASA Textile & Manufacturing ERP',
        ],
        'roles' => [
            ['role' => 'Shift Supervisor', 'resp' => 'Monitor live machines and tag downtime reasons.', 'scope' => 'Floor dashboard'],
            ['role' => 'Maintenance Engineer', 'resp' => 'Track motor load, PF alerts, and fault trends.', 'scope' => 'Diagnostics & alerts'],
            ['role' => 'Plant Head / Owner', 'resp' => 'Compare multi-shift OEE and energy cost per unit.', 'scope' => 'Executive reports'],
        ],
        'integrations' => [
            'Supported' => ['MQTT / HTTP APIs', 'DASA Custom ERP sync', 'PostgreSQL telemetry logs'],
            'Hardware Dependent' => ['Modbus TCP/RTU, OPC UA PLCs, and CT/energy meters (where supported)'],
        ],
        'security' => [
            'Read-only monitoring defaults keeping safety relays isolated',
            'Authenticated TLS edge uplinks and segmented plant network routing',
            'Audit logs on threshold edits and configuration changes',
        ],
        'faqs' => [
            ['q' => 'Will installing telemetry require stopping or modifying our PLC safety logic?', 'a' => 'No. We read exposed registers or tap parallel CT/status signals safely without altering machine emergency safety interlocks.'],
        ],
        'related' => ['factory-erp', 'iot-telemetry', 'cold-storage-automation'],
    ],

    'agri-automation' => [
        'id' => 'agri-automation',
        'name' => 'DASA AgriSmart Automation',
        'sector' => 'Agri Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Available (Custom Deployment)',
        'tagline' => 'Smart Irrigation Valves, Pump Dry-Run Protection & Long-Range Field Telemetry',
        'intro' => 'Designed for farms, plantations, and solar borewell operations—automating pump start/stop schedules, protecting motors from dry-run and phase faults, and monitoring soil moisture remotely.',
        'img' => '/smart-garment-iot-factory.jpg',
        'img_alt' => 'Agricultural smart pump and field telemetry automation',
        'challenges' => [
            'Farmers travel long distances at odd hours just to switch borewell pumps ON/OFF during power windows.',
            'Dry-run and single-phasing faults burn out submersible motors.',
            'Over-irrigation wastes water, electricity, and washed-away fertilizers.',
        ],
        'overview' => [
            'purpose' => 'Protect farm pumps and automate multi-zone drip/valve irrigation remotely.',
            'audience' => 'Commercial farms, coconut/turmeric/sugarcane plantations, nurseries, and polyhouses.',
            'environment' => 'Weatherproof field pump controller + optional LoRaWAN soil nodes + mobile app.',
            'operations' => 'Remote/scheduled pump control, voltage/dry-run cutoff, valve sequencing, and moisture logs.',
        ],
        'modules' => [
            [
                'name' => 'Smart Pump Starter & Motor Protection',
                'desc' => 'Monitor 3-phase voltage, current load, and dry-run cutoff with mobile fault alerts.',
                'functions' => ['Auto-cutoff on dry-run or phase loss', 'Auto-restart on power resume (configurable)', 'Remote ON/OFF via app'],
                'benefit' => 'Prevents costly submersible motor rewinding and midnight field trips.',
            ],
            [
                'name' => 'Zone Valve & Drip Scheduling',
                'desc' => 'Sequence solenoid valves plot-by-plot for uniform irrigation and fertigation.',
                'functions' => ['Timer & volume-based valve sequencing', 'Multi-plot schedules', 'Tank-level interlocks'],
                'benefit' => 'Saves water and ensures crops receive consistent moisture.',
            ],
            [
                'name' => 'LoRaWAN Field & Soil Telemetry',
                'desc' => 'Connect distant farm plots over long-range wireless nodes where cellular signal is weak.',
                'functions' => ['Soil moisture & weather nodes', 'Single gateway covering wide acreage', 'Low-power battery/solar nodes'],
                'benefit' => 'Provides field visibility without paying SIM fees per sensor.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Farm & Pump Survey', 'desc' => 'Check starter panel, HP rating, borewell depth, and plot layout.'],
            ['step' => '02', 'title' => 'Controller Installation', 'desc' => 'Mount weatherproof controller beside existing starter panel.'],
            ['step' => '03', 'title' => 'Schedule & Limits', 'desc' => 'Set dry-run amp thresholds, phase guards, and plot irrigation timers.'],
        ],
        'benefits' => [
            'Remote pump control and instant power/dry-run alerts on your phone',
            'Extends motor lifespan by tripping automatically on electrical faults',
            'Reduces manual labour across multi-acre drip irrigation plots',
        ],
        'roles' => [
            ['role' => 'Farm Owner / Manager', 'resp' => 'Configure irrigation schedules, receive motor alerts, and control pumps.', 'scope' => 'Mobile app & alerts'],
            ['role' => 'Field Supervisor', 'resp' => 'Local manual starter override and valve checks.', 'scope' => 'On-site panel'],
        ],
        'integrations' => [
            'Supported' => ['3-phase DOL/Star-Delta/VFD starter interfaces', 'Mobile app & SMS/WhatsApp alerts'],
            'Optional' => ['LoRaWAN soil moisture & weather sensor nodes'],
        ],
        'security' => [
            'Local manual bypass switch on starter panel at all times',
            'Owner-authorized phone/app control preventing unauthorized pump starts',
        ],
        'faqs' => [
            ['q' => 'Can the farm worker still operate the pump manually at the starter box?', 'a' => 'Yes. A manual/auto selector switch on the panel ensures local operation is always available.'],
        ],
        'related' => ['iot-telemetry', 'industrial-automation', 'cold-storage-automation'],
    ],

    'cold-storage-automation' => [
        'id' => 'cold-storage-automation',
        'name' => 'DASA Cold Storage & Refrigeration Automation',
        'sector' => 'Cold Storage Automation',
        'category' => 'Smart Automation Solutions',
        'status' => 'Available (Custom Deployment)',
        'tagline' => 'Sub-Zero Multi-Zone Telemetry, Door-Open Alerts, Compressor Monitoring & Audit Logs',
        'intro' => 'Protect temperature-sensitive food, dairy, pharma, and agro inventory with continuous multi-point chamber telemetry, door-open alarms, compressor load tracking, and exportable compliance logs.',
        'img' => '/assets/img/services/erp-warehouse-tablet.jpg',
        'img_alt' => 'Cold storage temperature telemetry and warehouse operations',
        'challenges' => [
            'Overnight compressor trips or left-open chamber doors spoil lakhs worth of perishable inventory.',
            'Manual twice-daily thermometer checks miss dangerous temperature spikes between shifts.',
            'Food and pharma buyers demand continuous historical temperature logs for audits.',
        ],
        'overview' => [
            'purpose' => 'Monitor cold rooms, blast freezers, and dairy chillers continuously with instant escalation alerts.',
            'audience' => 'Agro cold storages, dairy/ghee plants, frozen food hubs, and pharma vaccine/medicine stores.',
            'environment' => 'Industrial sub-zero probes + edge gateway + web/mobile telemetry & alarm dashboard.',
            'operations' => 'Multi-zone temp/humidity logging, door-open timers, compressor kWh tracking, and audit PDFs.',
        ],
        'modules' => [
            [
                'name' => 'Multi-Zone Sub-Zero Temp & Humidity',
                'desc' => 'Continuous calibrated probe readings across chillers, ante-rooms, and deep freezers.',
                'functions' => ['Configurable high/low temp bands', 'Defrost cycle awareness (prevents false alarms)', 'Graphical 24/7 trend replay'],
                'benefit' => 'Prevents silent thermal drift across every chamber corner.',
            ],
            [
                'name' => 'Door-Open & Compressor Fault Alerts',
                'desc' => 'Instant alerts when chamber doors stay open too long or compressor power drops.',
                'functions' => ['Magnetic door-contact timers', 'Power-fail & phase-loss detection', 'Optional gas leak sensor input'],
                'benefit' => 'Gives operators minutes to react before chamber temperature climbs.',
            ],
            [
                'name' => 'Audit Logs & Energy Sub-Metering',
                'desc' => 'Export tamper-evident temperature histories alongside per-compressor kWh usage.',
                'functions' => ['Date-range PDF/CSV log exports', 'Per-chamber kWh tracking', 'Multi-branch cold-chain dashboard'],
                'benefit' => 'Simplifies buyer quality audits and highlights inefficient compressors.',
            ],
        ],
        'workflow' => [
            ['step' => '01', 'title' => 'Chamber Mapping', 'desc' => 'Identify sensor probe points, door switches, and compressor panels.'],
            ['step' => '02', 'title' => 'Probe & Gateway Install', 'desc' => 'Install sub-zero probes and UPS-backed edge gateway outside chamber.'],
            ['step' => '03', 'title' => 'Alert Calibration', 'desc' => 'Set safe bands accounting for defrost cycles and door-loading windows.'],
        ],
        'benefits' => [
            '24/7 automated protection against overnight spoilage and compressor failure',
            'Instant audit-ready temperature reports for dairy, food, and pharma clients',
            'UPS-backed gateway buffering keeps logging during brief power switches',
        ],
        'roles' => [
            ['role' => 'Cold Room Operator', 'resp' => 'Monitor live chamber temperatures and respond to door/temp alerts.', 'scope' => 'Live chamber view'],
            ['role' => 'Quality / Plant Manager', 'resp' => 'Export compliance logs, review energy trends, and tune alert bands.', 'scope' => 'Full logs & thresholds'],
        ],
        'integrations' => [
            'Supported' => ['Sub-zero PT100/digital probes', 'Door magnetic switches', 'PDF/CSV compliance exports'],
            'Optional' => ['Ammonia/refrigerant gas leak sensors', 'DASA WMS Hub batch storage sync'],
        ],
        'security' => [
            'Read-only temperature telemetry ensuring refrigeration safety controllers remain untouched',
            'Immutable timestamped temperature logs',
        ],
        'faqs' => [
            ['q' => 'Does it trigger false alarms during scheduled defrost cycles?', 'a' => 'No. Defrost grace windows can be configured per chamber so routine defrost cycles do not spam operators while genuine cooling failures alert immediately.'],
        ],
        'related' => ['warehouse-erp', 'industrial-automation', 'iot-telemetry'],
    ],
];
