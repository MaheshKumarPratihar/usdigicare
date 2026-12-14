<?php
declare(strict_types=1);

// Choose classic, gulf, plum or midnight. See /colors.php locally.
const PALETTE = 'gulf';
const COMPANY = 'US Digi Care';
const ADDRESS = '17350 State Hwy 249 Ste 220, Houston, TX 77064';
const HOME = '/en/';
const ABOUT = HOME . 'about-us';
const MAINTENANCE = '/en/services/it-infrastructure-support/computer-maintenance';
const SERVER_MAINTENANCE = '/en/services/it-infrastructure-support/server-maintenance';
const NETWORK_MAINTENANCE = '/en/services/it-infrastructure-support/network-maintenance';
const INVENTORY = '/en/services/it-infrastructure-support/it-infrastructure-inventory';
const MICROSOFT_365 = '/en/services/cloud-services/microsoft-365';
const MICROSOFT_AZURE = '/en/services/cloud-services/microsoft-azure';
const SERVICE_PAGES = [
    'azure' => MICROSOFT_AZURE,
    'inventory' => INVENTORY,
    'microsoft365' => MICROSOFT_365,
    'computer' => MAINTENANCE,
    'server' => SERVER_MAINTENANCE,
    'network' => NETWORK_MAINTENANCE,
];
const CONTACT = MAINTENANCE . '#contact';

// Keys also identify the icons in assets/img/menu and assets/img/services.
const SERVICES = [
    'support' => 'IT infrastructure support',
    'computer' => 'Computer maintenance',
    'server' => 'Server maintenance',
    'network' => 'Network maintenance',
    'inventory' => 'IT infrastructure inventory',
    'cloud' => 'Cloud services',
    'microsoft365' => 'Microsoft 365',
    'azure' => 'Microsoft Azure',
    'rental' => 'Cloud resource rental',
    'ai' => 'AI solutions',
    'workforce' => 'Workforce analytics',
    'workstation' => 'Computer workstation security',
    'phone' => 'Mobile device security',
    'security' => 'Network security',
    'backups' => 'Backups',
    'equipment' => 'Equipment',
    'projects' => 'Projects and consultations',
];

const MENUS = [
    'IT infrastructure support' => ['computer', 'server', 'network', 'inventory'],
    'Cloud services' => ['microsoft365', 'azure', 'rental', 'ai', 'workforce'],
    'Security solutions' => ['workstation', 'phone', 'security', 'backups'],
];
const CARDS = ['support', 'cloud', 'security', 'inventory', 'server', 'backups'];

function serviceLink(string $key): string
{
    if ($key === 'support') {
        return MAINTENANCE;
    }
    if ($key === 'cloud') {
        return MICROSOFT_365;
    }
    return SERVICE_PAGES[$key] ?? MAINTENANCE . '?service=' . rawurlencode($key) . '#contact';
}
