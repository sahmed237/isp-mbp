<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class PlaceholderController extends Controller
{
    public function show(string $module): View
    {
        $modules = [
            'mikrotik-api' => [
                'title' => 'MikroTik RouterOS Automation',
                'category' => 'Network Automation',
                'desc' => 'Direct RouterOS REST communication for PPPoE subscriber provisioning, Hotspot profiles, dynamic queue enforcement, and NAS health telemetry.',
                'features' => ['Dynamic Simple Queues & Burst Profiles', 'PPPoE & HotspotAAA Sync', 'Active Session Disconnect / CoA', 'Live RouterOS Hardware Telemetry'],
            ],
            'infrastructure' => [
                'title' => 'Fibre & Wireless Topology',
                'category' => 'Outside Plant & RF',
                'desc' => 'Centralized inventory and link health tracking across GPON OLTs, distribution splitters, wireless sectors, and PtP backhauls.',
                'features' => ['GPON OLT & ONU Optical Budgets', 'Wireless Sector Capacity Tracking', 'POP Power & Environmental Telemetry', 'Geo-Referenced Site Directory'],
            ],
            'tickets' => [
                'title' => 'Subscriber Support & SLA Desk',
                'category' => 'Service Operations',
                'desc' => 'SLA tracking, field engineering dispatch, network outage correlation, and subscriber communication history.',
                'features' => ['Multi-Tier SLA Escalation', 'Field Technician Dispatch', 'Portal Ticket Logging', 'Outage Incident Correlation'],
            ],
            'reports' => [
                'title' => 'Executive & Financial Analytics',
                'category' => 'Business Intelligence',
                'desc' => 'ARPU, monthly recurring revenue (MRR), regional branch collection efficiency, and subscriber bandwidth analytics.',
                'features' => ['Revenue Breakdown by Branch & Gateway', 'Subscriber Retention & Churn', 'Peak Bandwidth Utilization', 'Audited CSV & PDF Exports'],
            ],
        ];

        $info = $modules[$module] ?? [
            'title' => ucfirst(str_replace('-', ' ', $module)).' Workspace',
            'category' => 'Enterprise Operations',
            'desc' => 'Centralized management and operational visibility across your ISP infrastructure.',
            'features' => ['Role-Based Access Control', 'Multi-Tenant Data Isolation'],
        ];

        return view('admin.placeholder', compact('info'));
    }
}
