<?php
declare(strict_types=1);

// The keys are the only routes allowed to select a policy template.
const POLICIES = [
    'privacy-policy' => ['Privacy Policy', 'Privacy request'],
    'refund-policy' => ['Refund Policy', 'Refund request'],
    'cancellation-policy' => ['Cancellation Policy', 'Cancellation request'],
    'service-agreement' => ['Service Agreement', 'Service agreement question'],
    'disclaimer' => ['Disclaimer', 'Website or service question'],
    'remote-access-policy' => ['Remote Access Policy', 'Remote access question'],
];
const POLICY_VERSION = 'December 13, 2026';
const POLICY_STATUS = 'Draft for review';
