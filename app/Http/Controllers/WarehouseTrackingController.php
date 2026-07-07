<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class WarehouseTrackingController extends Controller
{
    /**
     * Show the multi-warehouse allocation dashboard.
     */
    public function index(Request $request)
    {
        // In a real app these would come from Eloquent models
        // (Warehouse, StockAllocation, ZoneDensity, ActivityLog, ExpirationAlert).
        $allocations = [
            [
                'id' => 1,
                'warehouse' => 'Warehouse A',
                'zone' => 'Zone 1',
                'percent_filled' => 45,
                'occupancy_used' => 45,
                'occupancy_total' => 100,
                'assets' => [
                    ['sku' => 'AGRI-FERT-009', 'label' => 'Organic Fertilizer', 'qty' => '45 Bags'],
                ],
            ],
            [
                'id' => 2,
                'warehouse' => 'Warehouse A',
                'zone' => 'Zone 2',
                'percent_filled' => 45,
                'occupancy_used' => 45,
                'occupancy_total' => 100,
                'assets' => [
                    ['sku' => 'AGRI-FERT-009', 'label' => 'Organic Fertilizer', 'qty' => '45 Bags'],
                ],
            ],
            [
                'id' => 3,
                'warehouse' => 'Warehouse A',
                'zone' => 'Zone 3',
                'percent_filled' => 45,
                'occupancy_used' => 45,
                'occupancy_total' => 100,
                'assets' => [
                    ['sku' => 'AGRI-FERT-009', 'label' => 'Organic Fertilizer', 'qty' => '45 Bags'],
                ],
            ],
            [
                'id' => 4,
                'warehouse' => 'Warehouse B',
                'zone' => 'Zone 1',
                'percent_filled' => 45,
                'occupancy_used' => 45,
                'occupancy_total' => 100,
                'assets' => [
                    ['sku' => 'AGRI-FERT-009', 'label' => 'Organic Fertilizer', 'qty' => '45 Bags'],
                ],
            ],
            [
                'id' => 5,
                'warehouse' => 'Warehouse B',
                'zone' => 'Zone 2',
                'percent_filled' => 45,
                'occupancy_used' => 45,
                'occupancy_total' => 100,
                'assets' => [
                    ['sku' => 'AGRI-FERT-009', 'label' => 'Organic Fertilizer', 'qty' => '45 Bags'],
                ],
            ],
        ];

        $expirationAlert = [
            'title' => 'Expiration Warning',
            'message' => '3 batches of CvSU Pure Honey expiring within 30 days. Action required for rotation.',
        ];

        $zoneDensity = [
            ['label' => 'Warehouse A - Zone 1', 'items' => 45, 'percent' => 90, 'color' => 'emerald'],
            ['label' => 'Warehouse B - Zone 3', 'items' => 12, 'percent' => 24, 'color' => 'emerald-light'],
            ['label' => 'Warehouse A - Zone 2', 'items' => 8, 'percent' => 16, 'color' => 'amber'],
        ];

        $recentLogs = [
            [
                'type' => 'in',
                'title' => 'Stock-In +5',
                'sku' => 'COMP-LPT-001',
                'meta' => '2 mins ago by Admin',
            ],
            [
                'type' => 'out',
                'title' => 'Stock-Out -10',
                'sku' => 'AGRI-SEED-042',
                'meta' => '1 hour ago by Warehouse Staff',
            ],
            [
                'type' => 'edit',
                'title' => 'Updated Details',
                'sku' => 'COMP-MNT-012',
                'meta' => '3 hours ago by IT Dept',
            ],
        ];

        return view('warehouse-tracking.index', compact(
            'allocations',
            'expirationAlert',
            'zoneDensity',
            'recentLogs'
        ));
    }

    /**
     * Stream a CSV export of the current allocation data.
     */
    public function exportCsv(Request $request)
    {
        $filename = 'warehouse-allocation-' . now()->format('Y-m-d') . '.csv';

        $columns = ['Warehouse', 'Zone', 'Percent Filled', 'Occupancy Used', 'Occupancy Total', 'SKU', 'Item', 'Quantity'];

        return Response::stream(function () use ($columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            // Sample rows — replace with a real query in production.
            fputcsv($handle, ['Warehouse A', 'Zone 1', '45%', 45, 100, 'AGRI-FERT-009', 'Organic Fertilizer', '45 Bags']);

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
