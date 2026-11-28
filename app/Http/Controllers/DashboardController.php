<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Device status summary
        $totalDevicesCount = Device::count();

        $inStockCount = Device::where('status', 'in_stock')->count();

        $inUseCount = Device::where('status', 'in_use')->count();

        $faultyCount = Device::where('status', 'faulty')->count();

        // Product-wise stock summary
        $stockByProduct = Device::with('product')
            ->where('status', 'in_stock')
            ->get()
            ->groupBy('product_id')
            ->map(function ($devices) {
                $product = $devices->first()->product;

                return [
                    'brand' => $product?->brand ?? 'Unknown',
                    'model_name' => $product?->model_name ?? 'Unknown',
                    'type' => $product?->type ?? 'Unknown',
                    'stock_count' => $devices->count(),
                ];
            })
            ->values();

        return view('dashboard', compact(
            'totalDevicesCount',
            'inStockCount',
            'inUseCount',
            'faultyCount',
            'stockByProduct'
        ));
    }
}