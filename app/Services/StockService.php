<?php

namespace App\Services;

use App\Models\Device;

class StockService
{
  /**
   * Apply the common available-stock date range
   * and optional shared inventory scope.
   */
  private function availableDevicesQuery(
    ?string $startDate = null,
    ?string $endDate = null,
    ?InventoryScopeService $inventoryScope = null
  ) {
    $query = Device::query()
      ->where('status', 'in_stock');

    if ($inventoryScope) {
      $inventoryScope->applyToDevices($query);
    }

    if ($startDate && $endDate) {
      $query->whereBetween('created_at', [
        $startDate . ' 00:00:00',
        $endDate . ' 23:59:59',
      ]);
    } elseif ($startDate) {
      $query->where('created_at', '>=', $startDate . ' 00:00:00');
    } elseif ($endDate) {
      $query->where('created_at', '<=', $endDate . ' 23:59:59');
    }

    return $query;
  }

  /**
   * Calculate product-wise available stock.
   */
  public function getAvailableStockSummary(
    ?string $startDate = null,
    ?string $endDate = null,
    ?InventoryScopeService $inventoryScope = null
  ) {
    return $this->availableDevicesQuery(
      $startDate,
      $endDate,
      $inventoryScope
    )
      ->with('product')
      ->get()
      ->groupBy('product_id')
      ->map(function ($devices) {
        $product = $devices->first()->product;

        $remarks = $devices
          ->pluck('remarks')
          ->filter()
          ->map(fn($remark) => trim($remark))
          ->filter(function ($remark) {
            return !str_starts_with(
              strtolower($remark),
              'demo reference inventory'
            ) && !str_starts_with(
              strtolower($remark),
              'synthetic demo'
            );
          })
          ->unique()
          ->values()
          ->implode('; ');

        return [
          'product' => $product,

          'new_quantity' => $devices
            ->where('condition', 'new')
            ->count(),

          'old_quantity' => $devices
            ->where('condition', 'old')
            ->count(),

          'total_quantity' => $devices->count(),

          'first_entry' => $devices->min('created_at'),

          'latest_entry' => $devices->max('created_at'),

          'remarks' => $remarks,
        ];
      })
      ->filter(fn($summary) => $summary['product'] !== null)
      ->values();
  }

  /**
   * Get individual available devices for report detail pages.
   */
  public function getAvailableDeviceDetails(
    ?string $startDate = null,
    ?string $endDate = null,
    ?InventoryScopeService $inventoryScope = null
  ) {
    return $this->availableDevicesQuery(
      $startDate,
      $endDate,
      $inventoryScope
    )
      ->with(['product', 'warehouse'])
      ->whereHas('product')
      ->orderBy('product_id')
      ->orderBy('created_at')
      ->orderBy('id')
      ->get();
  }
}
