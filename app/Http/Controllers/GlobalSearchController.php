<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Product;
use App\Models\Organization;
use App\Models\Warehouse;
use App\Models\UsageInfo;
use App\Models\StockReceipt;
use App\Models\RouterTransaction;
use App\Models\FaultyDevice;
use App\Models\WarehouseTransfer;
use App\Models\StockAdjustment;
use App\Models\Wastage;
use App\Services\InventoryScopeService;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
  public function index(
    Request $request,
    InventoryScopeService $inventoryScope
  ) {
    $request->validate([
      'q' => ['nullable', 'string', 'max:100'],
    ]);

    $term = trim((string) $request->input('q'));

    $results = [];

    if ($term !== '') {
      $like = '%' . $term . '%';

      // Devices
      $deviceQuery = Device::with(['product', 'warehouse']);

      $inventoryScope->applyToDevices($deviceQuery);

      $results['Devices'] = $deviceQuery
        ->where(function ($query) use ($like) {
          $query->where('serial_number', 'like', $like)
            ->orWhere('mac_address', 'like', $like)
            ->orWhere('status', 'like', $like)
            ->orWhere('condition', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhereHas('product', function ($q) use ($like) {
              $q->where('model_name', 'like', $like)
                ->orWhere('brand', 'like', $like)
                ->orWhere('type', 'like', $like);
            })
            ->orWhereHas('warehouse', function ($q) use ($like) {
              $q->where('name', 'like', $like)
                ->orWhere('location', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Products
      $productQuery = Product::query();

      $inventoryScope->applyToProducts($productQuery);

      $results['Products'] = $productQuery
        ->where(function ($query) use ($like) {
          $query->where('model_name', 'like', $like)
            ->orWhere('brand', 'like', $like)
            ->orWhere('type', 'like', $like);
        })
        ->latest()
        ->limit(10)
        ->get();

      // Organizations - Master data search remains unchanged
      $results['Organizations'] = Organization::where(function ($query) use ($like) {
        $query->where('name', 'like', $like)
          ->orWhere('address', 'like', $like)
          ->orWhere('phone', 'like', $like)
          ->orWhere('remarks', 'like', $like);
      })
        ->latest()
        ->limit(10)
        ->get();

      // Warehouses - Master data search remains unchanged
      $results['Warehouses'] = Warehouse::where(function ($query) use ($like) {
        $query->where('name', 'like', $like)
          ->orWhere('location', 'like', $like)
          ->orWhere('contact_person', 'like', $like)
          ->orWhere('contact_number', 'like', $like)
          ->orWhere('remarks', 'like', $like);
      })
        ->latest()
        ->limit(10)
        ->get();

      // Usage Infos
      $usageQuery = UsageInfo::with(['device.product', 'organization']);

      $inventoryScope->applyToDeviceActivity($usageQuery);

      $results['Usage Infos'] = $usageQuery
        ->where(function ($query) use ($like) {
          $query->where('received_by', 'like', $like)
            ->orWhere('received_by_designation', 'like', $like)
            ->orWhere('received_by_contact', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhereHas('organization', function ($q) use ($like) {
              $q->where('name', 'like', $like);
            })
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Stock Receipts
      $receiptQuery = StockReceipt::with(['device.product', 'warehouse']);

      $inventoryScope->applyToDeviceActivity($receiptQuery);

      $results['Stock Receipts'] = $receiptQuery
        ->where(function ($query) use ($like) {
          $query->where('remarks', 'like', $like)
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            })
            ->orWhereHas('warehouse', function ($q) use ($like) {
              $q->where('name', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Router Transactions
      $routerQuery = RouterTransaction::with([
        'device.product',
        'organization',
      ]);

      $inventoryScope->applyToDeviceActivity($routerQuery);

      $results['Router Transactions'] = $routerQuery
        ->where(function ($query) use ($like) {
          $query->where('status', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhereHas('organization', function ($q) use ($like) {
              $q->where('name', 'like', $like);
            })
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Faulty Devices
      $faultyQuery = FaultyDevice::with(['device.product']);

      $inventoryScope->applyToDeviceActivity($faultyQuery);

      $results['Faulty Devices'] = $faultyQuery
        ->where(function ($query) use ($like) {
          $query->where('fault_description', 'like', $like)
            ->orWhere('resolution_status', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Warehouse Transfers
      $transferQuery = WarehouseTransfer::with([
        'device.product',
        'fromWarehouse',
        'toWarehouse',
      ]);

      $inventoryScope->applyToDeviceActivity($transferQuery);

      $results['Warehouse Transfers'] = $transferQuery
        ->where(function ($query) use ($like) {
          $query->where('remarks', 'like', $like)
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            })
            ->orWhereHas('fromWarehouse', function ($q) use ($like) {
              $q->where('name', 'like', $like);
            })
            ->orWhereHas('toWarehouse', function ($q) use ($like) {
              $q->where('name', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Stock Adjustments
      $adjustmentQuery = StockAdjustment::with([
        'device.product',
        'product',
        'warehouse',
      ]);

      if ($inventoryScope->hasActiveScope()) {
        $scopedProductIds = $inventoryScope
          ->applyToProducts(Product::query())
          ->pluck('id');

        $adjustmentQuery->where(function ($query) use ($scopedProductIds) {
          $query->whereIn('product_id', $scopedProductIds)
            ->orWhereHas('device.product', function ($productQuery) use ($scopedProductIds) {
              $productQuery->whereIn('products.id', $scopedProductIds);
            });
        });
      }

      $results['Stock Adjustments'] = $adjustmentQuery
        ->where(function ($query) use ($like) {
          $query->where('serial_number', 'like', $like)
            ->orWhere('mac_address', 'like', $like)
            ->orWhere('adjustment_type', 'like', $like)
            ->orWhere('reason', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhere('approval_status', 'like', $like)
            ->orWhereHas('product', function ($q) use ($like) {
              $q->where('model_name', 'like', $like)
                ->orWhere('brand', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();

      // Wastages
      $wastageQuery = Wastage::with(['device.product']);

      $inventoryScope->applyToDeviceActivity($wastageQuery);

      $results['Wastages'] = $wastageQuery
        ->where(function ($query) use ($like) {
          $query->where('reason', 'like', $like)
            ->orWhere('remarks', 'like', $like)
            ->orWhereHas('device', function ($q) use ($like) {
              $q->where('serial_number', 'like', $like)
                ->orWhere('mac_address', 'like', $like);
            });
        })
        ->latest()
        ->limit(10)
        ->get();
    }

    $totalResults = collect($results)->sum(
      fn($items) => $items->count()
    );

    return view('global-search.index', [
      'term' => $term,
      'results' => $results,
      'totalResults' => $totalResults,
    ]);
  }
}
