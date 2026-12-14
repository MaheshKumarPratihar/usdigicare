<?php
declare(strict_types=1);

const PLANS = ['Basic', 'Standard', 'Professional'];

// Each row follows the plan order above. Booleans render as checks or crosses.
const FEATURES = [
    'Hours of service' => ['Unlimited', 'Unlimited', 'Unlimited'],
    'Response/decision time' => ['4/8', '4/8', '2/4'],
    'IT infrastructure analysis and recommendations' => [false, true, true],
    'Maintenance of computerised workstations' => [true, true, true],
    'Maintenance of peripherals (printers, routers, switches)' => [false, true, true],
    'Fault/problem identification and remote resolution' => [true, true, true],
    'Identification and resolution of faults/problems at the client’s place' => ['Hourly rate', true, true],
    'Incident reporting 24/7' => [true, true, true],
    'Workplace preparation' => [true, true, true],
    'Updating operating systems and applications' => [true, true, true],
    'Software installation/uninstallation' => [true, true, true],
    'Disposal of old equipment' => [false, true, true],
    'Warranty and post-warranty repairs of hardware' => [false, true, true],
    'Consultation of users on IT issues' => [false, true, true],
    'Consultation on equipment acquisition, optimisation issues' => [false, true, true],
    'Provision of a replacement computer (if the repair takes longer than 3 working days)' => [false, true, true],
    'Proactive maintenance of computerised workstations' => [false, true, true],
    'Additional specific configuration work' => [false, true, true],
    'Ensuring workstation security' => [false, true, true],
    'Maintenance and support 24/7' => [false, false, true],
    'Recommendations for IT infrastructure' => [false, false, true],
    'Incident reporting' => [false, false, true],
];

const SERVER_PLANS = ['Basic', 'Extended', 'Professional'];

// Display the description below the row label. Each inclusion follows SERVER_PLANS.
const SERVER_FEATURES = [
    'Inventory and setup' => ['Record server roles, installed software and configuration details.', true, true, true],
    'Technical guidance' => ['Get advice on hardware, storage and operating system choices.', true, true, true],
    'Incident tracking' => ['Log issues and keep a record of the steps taken to resolve them.', true, true, true],
    'Remote troubleshooting' => ['Investigate service interruptions during the agreed support hours.', true, true, true],
    'Server monitoring' => ['Track storage space, memory use and service availability.', true, true, true],
    'Backups and recovery' => ['Review backup jobs and help restore data from available backups.', true, true, true],
    'Scheduled updates' => ['Apply approved operating system and application updates during a planned maintenance window.', false, true, true],
    'Hardware service coordination' => ['Coordinate warranty repairs and discuss temporary equipment when needed.', false, true, true],
    'Malware protection' => ['Install and maintain the agreed protection software on supported servers.', false, true, true],
    'Performance planning' => ['Review workload trends and recommend capacity changes before resources run low.', false, false, true],
    'Security reviews' => ['Review access settings and event logs, then prioritize recommended changes.', false, false, true],
];

const NETWORK_PLANS = ['Standard', 'Professional'];
const NETWORK_FEATURES = [
    'Router maintenance' => [true, true],
    'Switch maintenance' => [true, true],
    'Wi-Fi access point maintenance' => [false, true],
    'Network camera maintenance' => [false, true],
    'Firewall maintenance' => [false, true],
];

const MICROSOFT_PLANS = ['Business Basic', 'Apps for business', 'Business Standard', 'Business Premium'];

const QUOTE_OPTIONS = [
    'azure' => ['Microsoft Azure'],
    'inventory' => ['IT infrastructure inventory'],
    'microsoft365' => MICROSOFT_PLANS,
    'computer' => PLANS,
    'server' => SERVER_PLANS,
    'network' => NETWORK_PLANS,
];
const MAINTENANCE_FEATURES = [
    'computer' => FEATURES,
    'server' => SERVER_FEATURES,
    'network' => NETWORK_FEATURES,
];
