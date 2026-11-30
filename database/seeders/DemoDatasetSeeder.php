<?php

namespace Database\Seeders;

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FaultyDeviceController;
use App\Http\Controllers\RouterTransactionController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockReceiptController;
use App\Http\Controllers\UsageInfoController;
use App\Http\Controllers\WarehouseTransferController;
use App\Http\Controllers\WastageController;
use App\Models\Device;
use App\Models\FaultyDevice;
use App\Models\Organization;
use App\Models\Product;
use App\Models\RouterTransaction;
use App\Models\StockAdjustment;
use App\Models\StockReceipt;
use App\Models\UsageInfo;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseTransfer;
use App\Models\Wastage;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Rebuilds the approved, synthetic ISP inventory demo dataset.
 *
 * Run only against the approved local database with:
 * php artisan db:seed --class=Database\\Seeders\\DemoDatasetSeeder
 */
class DemoDatasetSeeder extends Seeder
{
    private array $products = [];

    private int $warehouseA;

    private int $warehouseB;

    private int $organizationA;

    private int $organizationB;

    public function run(): void
    {
        $this->guardTargetDatabase();

        if (Device::where('serial_number', 'DEMO-SN-REF-001')->exists()) {
            $this->assertCompletedDataset();
            $this->command?->info('The approved DEMO dataset is already present and verified; no rows changed.');

            return;
        }

        $this->assertInspectedBaseline();

        DB::transaction(function (): void {
            $this->removeConfirmedTestFixtures();
            $this->createSyntheticMasterData();
            $this->createReferenceDevices();
            $this->createWorkflowHistory();
            $this->assertCompletedDataset();
        });

        $this->command?->info('Approved DEMO dataset created and verified: 51 reference devices plus 2 workflow-only devices.');
    }

    private function guardTargetDatabase(): void
    {
        $host = strtolower((string) config('database.connections.mysql.host'));
        $database = (string) config('database.connections.mysql.database');

        if (
            ! app()->environment('local') ||
            config('database.default') !== 'mysql' ||
            ! in_array($host, ['127.0.0.1', 'localhost', '::1'], true) ||
            $database !== 'isp_laravel'
        ) {
            throw new RuntimeException('Refusing to run: only the confirmed local MySQL database isp_laravel is allowed.');
        }
    }

    private function assertInspectedBaseline(): void
    {
        $expectedDevices = [
            1 => ['serial_number' => 'TEST-SN-001', 'remarks' => 'Updated first device test'],
            2 => ['serial_number' => null, 'mac_address' => '02:00:00:00:00:01', 'remarks' => 'first test device'],
            3 => ['serial_number' => 'RECEIVE-TEST-001', 'remarks' => 'Status preservation test'],
            4 => ['serial_number' => 'ADJUST-TEST-001'],
            5 => ['serial_number' => '8899'],
            6 => ['serial_number' => 'TEST-SN-008', 'remarks' => 'Week 7 integration test'],
            7 => ['serial_number' => 'TEST-SN-004'],
            8 => ['serial_number' => 'TEST-SN-011'],
            9 => ['serial_number' => 'TEST-SN-012', 'remarks' => 'Remarks copy verified'],
        ];

        if (Device::count() !== count($expectedDevices)) {
            throw new RuntimeException('The live devices table differs from the inspected baseline; no records were changed.');
        }

        foreach ($expectedDevices as $id => $identity) {
            $device = Device::find($id);

            if (!$device || $device->serial_number !== $identity['serial_number']) {
                throw new RuntimeException("Device $id no longer matches its inspected test-fixture identity; no records were changed.");
            }

            foreach ($identity as $column => $expectedValue) {
                if ($device->{$column} !== $expectedValue) {
                    throw new RuntimeException("Device $id changed in column $column; no records were changed.");
                }
            }
        }

        $expectedIds = [
            'usage_infos' => [1, 2, 3, 4],
            'router_transactions' => [1, 2],
            'faulty_devices' => [1, 2, 3],
            'stock_receipts' => [1, 2],
            'stock_adjustments' => [1, 2, 3, 4, 5, 6, 7, 8],
            'warehouse_transfers' => [1, 2, 3],
            'wastages' => [2, 3],
        ];

        foreach ($expectedIds as $table => $ids) {
            $actualIds = DB::table($table)->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();

            if ($actualIds !== $ids) {
                throw new RuntimeException("The inspected $table test history has changed; no records were changed.");
            }
        }

        if (User::count() !== 2 || !User::where('role', 'admin')->exists() || !User::where('role', 'staff')->exists()) {
            throw new RuntimeException('The inspected admin/staff account baseline differs; no records were changed.');
        }
    }

    private function removeConfirmedTestFixtures(): void
    {
        $deviceIds = range(1, 9);

        // Every selected row was inspected and belongs to the explicitly
        // marked test-device set above. Delete restrictive FK children first.
        RouterTransaction::whereIn('device_id', $deviceIds)->delete();
        UsageInfo::whereIn('device_id', $deviceIds)->delete();
        FaultyDevice::whereIn('device_id', $deviceIds)->delete();
        WarehouseTransfer::whereIn('device_id', $deviceIds)->delete();
        StockAdjustment::whereIn('device_id', $deviceIds)->delete();
        StockReceipt::whereIn('device_id', $deviceIds)->delete();
        Wastage::whereIn('device_id', $deviceIds)->delete();
        Device::whereIn('id', $deviceIds)->delete();
    }

    private function createSyntheticMasterData(): void
    {
        $catalog = [
            'rb450_gx4' => ['RB450 Gx4', 'MikroTik', 'Router'],
            'rb450_g' => ['RB450 G', 'MikroTik', 'Router'],
            'hex_lite_rb750_r2' => ['hEX Lite RB750 r2', 'MikroTik', 'Router'],
            'rb750_g' => ['RB750 G', 'MikroTik', 'Router'],
            'rb750_hex_gr3' => ['RB750 hEX Gr3', 'MikroTik', 'Router'],
            'rb1100ahx4' => ['RB1100Ahx4', 'MikroTik', 'Router'],
            'rb1100ahx2' => ['RB1100Ahx2', 'MikroTik', 'Router'],
            'rb1100ah' => ['RB1100Ah', 'MikroTik', 'Router'],
            'ccr1036_8g_2s' => ['CCR1036-8G-2S+', 'MikroTik', 'Router'],
            'onu' => ['ONU', 'Huawei', 'ONU'],
            'switch_3com_8' => ['8-port switch', '3Com', 'Network Switch'],
            'ccr1009_7g_1c_1s' => ['CCR1009-7G-1C-1S+PC', 'MikroTik', 'Router'],
            'ccr2116_12g_4s' => ['CCR2116-12G-4S+', 'MikroTik', 'Router'],
            'switch_trendnet_24' => ['24-port switch', 'Trendnet', 'Network Switch'],
            'rb1100_ahx4_source_variant' => ['RB1100 AHx4', 'MikroTik', 'Router'],
            'ccr2116_source_label' => ['CCR2116', 'MikroTik', 'Router'],
            'ccr1016' => ['CCR1016', 'MikroTik', 'Router'],
            'ccr1036_12g_4s_em' => ['CCR1036-12G-4S-EM', 'MikroTik', 'Router'],
            'rb1100_ahx2_source_variant' => ['RB1100 AHx2', 'MikroTik', 'Router'],
        ];

        foreach ($catalog as $key => [$model, $brand, $type]) {
            $this->products[$key] = Product::firstOrCreate(
                ['model_name' => $model, 'brand' => $brand],
                ['type' => $type]
            )->id;
        }

        foreach (['DEMO Organization 01', 'DEMO Organization 02', 'DEMO POP 01', 'DEMO Client Site 01'] as $name) {
            Organization::firstOrCreate(
                ['name' => $name],
                ['address' => null, 'phone' => null, 'remarks' => 'Synthetic demo organization; not a verified company entity.']
            );
        }

        $this->organizationA = (int) Organization::where('name', 'DEMO Organization 01')->value('id');
        $this->organizationB = (int) Organization::where('name', 'DEMO Organization 02')->value('id');

        foreach (['DEMO Warehouse A', 'DEMO Warehouse B'] as $name) {
            Warehouse::firstOrCreate(
                ['name' => $name],
                ['location' => null, 'remarks' => 'Synthetic demo warehouse; no real address or company location is implied.']
            );
        }

        $this->warehouseA = (int) Warehouse::where('name', 'DEMO Warehouse A')->value('id');
        $this->warehouseB = (int) Warehouse::where('name', 'DEMO Warehouse B')->value('id');
    }

    private function createReferenceDevices(): void
    {
        $oldStock = [
            ['rb450_gx4', 'MikroTik RB450 Gx4', 2],
            ['rb450_g', 'MikroTik RB450 G', 3],
            ['hex_lite_rb750_r2', 'MikroTik hEX Lite RB750 r2', 3],
            ['rb750_g', 'MikroTik RB750 G', 3],
            ['rb750_hex_gr3', 'MikroTik RB750 hEX Gr3', 2],
            ['rb1100ahx4', 'MikroTik RB1100Ahx4', 3],
            ['rb1100ahx2', 'MikroTik RB1100Ahx2', 4],
            ['rb1100ah', 'MikroTik RB1100Ah', 1],
            ['ccr1036_8g_2s', 'MikroTik CCR1036-8G-2S+', 1],
            ['onu', 'ONU (brand shown as Huawei in the approved source summary)', 6],
            ['switch_3com_8', '3Com 8-port switch', 1],
        ];

        $newStock = [
            ['rb1100ahx4', 'MikroTik RB1100Ahx4', 2],
            ['ccr1009_7g_1c_1s', 'MikroTik CCR1009-7G-1C-1S+PC', 1],
            ['ccr2116_12g_4s', 'MikroTik CCR2116-12G-4S+', 1],
            ['switch_trendnet_24', 'Trendnet 24-port switch', 2],
        ];

        $number = 1;

        foreach ($oldStock as [$key, $sourceLabel, $quantity]) {
            for ($i = 0; $i < $quantity; $i++) {
                $warehouseId = $number % 2 === 1 ? $this->warehouseA : $this->warehouseB;
                $this->createDevice(
                    sprintf('DEMO-SN-REF-%03d', $number),
                    $this->products[$key],
                    'old',
                    $warehouseId,
                    "DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: {$sourceLabel}."
                );
                $number++;
            }
        }

        foreach ($newStock as [$key, $sourceLabel, $quantity]) {
            for ($i = 0; $i < $quantity; $i++) {
                $warehouseId = $number % 2 === 1 ? $this->warehouseA : $this->warehouseB;
                $this->createDevice(
                    sprintf('DEMO-SN-REF-%03d', $number),
                    $this->products[$key],
                    'new',
                    $warehouseId,
                    "DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: {$sourceLabel}."
                );
                $number++;
            }
        }

        $inUse = [
            ['rb450_gx4', 'RB450 Gx4', 2],
            ['rb1100_ahx4_source_variant', 'RB1100 AHx4', 2],
            ['ccr2116_source_label', 'CCR2116', 2],
            ['ccr1016', 'CCR1016', 1],
            ['ccr1036_12g_4s_em', 'CCR1036-12G-4S-EM', 1],
            ['rb750_hex_gr3', 'RB750 hEX Gr3', 3],
        ];

        foreach ($inUse as [$key, $sourceLabel, $quantity]) {
            for ($i = 0; $i < $quantity; $i++) {
                $this->createDevice(
                    sprintf('DEMO-SN-REF-%03d', $number),
                    $this->products[$key],
                    'old',
                    $this->warehouseA,
                    "DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: {$sourceLabel}. Source did not specify old/new condition; old is the schema-compatible demo value."
                );
                $number++;
            }
        }

        $faulty = [
            ['hex_lite_rb750_r2', 'hEX Lite RB750 r2', 1],
            ['rb450_g', 'RB450 G', 1],
            ['rb1100_ahx2_source_variant', 'RB1100 AHx2', 3],
        ];

        foreach ($faulty as [$key, $sourceLabel, $quantity]) {
            for ($i = 0; $i < $quantity; $i++) {
                $this->createDevice(
                    sprintf('DEMO-SN-REF-%03d', $number),
                    $this->products[$key],
                    'old',
                    $this->warehouseA,
                    "DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: {$sourceLabel}. Source did not specify old/new condition; old is the schema-compatible demo value."
                );
                $number++;
            }
        }

        if ($number !== 52) {
            throw new RuntimeException('Reference device allocation did not produce exactly 51 records.');
        }

        $this->referenceDeviceIds = range(1, 51);
    }

    private array $referenceDeviceIds = [];

    private function createWorkflowHistory(): void
    {
        $today = now()->toDateString();

        // Stock receipt and wastage use the same synthetic workflow-only unit.
        $wastedSerial = 'DEMO-SN-WORKFLOW-WASTAGE-001';
        $this->callController(StockReceiptController::class, 'store', [
            'product_id' => $this->products['rb450_g'],
            'serial_number' => $wastedSerial,
            'condition' => 'new',
            'warehouse_id' => $this->warehouseA,
            'received_date' => $today,
            'remarks' => 'Synthetic DEMO workflow-only device; not part of the 51 reference inventory.',
        ]);
        $wastedDevice = Device::where('serial_number', $wastedSerial)->firstOrFail();
        $this->callController(WastageController::class, 'store', [
            'device_id' => $wastedDevice->id,
            'wastage_date' => $today,
            'reason' => 'Synthetic demo workflow demonstration.',
            'remarks' => 'Synthetic DEMO record; not company-owned inventory.',
        ]);

        // Written-off is reached through the existing faulty-device lifecycle.
        $writtenOffSerial = 'DEMO-SN-WORKFLOW-WRITEOFF-001';
        $this->createDevice(
            $writtenOffSerial,
            $this->products['rb450_g'],
            'old',
            $this->warehouseA,
            'Synthetic DEMO workflow-only device; not part of the 51 reference inventory.'
        );
        $writtenOffDevice = Device::where('serial_number', $writtenOffSerial)->firstOrFail();
        $this->callController(FaultyDeviceController::class, 'store', [
            'device_id' => $writtenOffDevice->id,
            'fault_date' => $today,
            'fault_description' => 'Synthetic demo write-off workflow.',
            'remarks' => 'Synthetic DEMO workflow-only record.',
        ]);
        $fault = FaultyDevice::where('device_id', $writtenOffDevice->id)->firstOrFail();
        $this->callController(FaultyDeviceController::class, 'update', [
            'resolution_status' => 'written_off',
            'remarks' => 'Synthetic DEMO device written off through the existing faulty resolution workflow.',
        ], $fault);

        $referenceDevices = Device::whereIn('serial_number', collect(range(1, 51))
            ->map(fn ($n) => sprintf('DEMO-SN-REF-%03d', $n)))
            ->orderBy('id')
            ->get();

        if ($referenceDevices->count() !== 51) {
            throw new RuntimeException('Could not resolve the complete reference device set.');
        }

        // Issue all eleven source-reference devices. The first is returned and
        // reissued, preserving the returned usage and router transaction row.
        $inUseDevices = $referenceDevices->slice(35, 11)->values();

        foreach ($inUseDevices as $index => $device) {
            $issueDate = now()->subDays(20 - $index)->toDateString();
            $organizationId = $index % 2 === 0 ? $this->organizationA : $this->organizationB;
            $remarks = 'Synthetic DEMO usage record; source count/category reference only.';

            $this->issueDevice($device, $organizationId, $issueDate, $remarks);

            if ($index === 0) {
                $activeUsage = UsageInfo::where('device_id', $device->id)
                    ->whereNull('return_date')
                    ->firstOrFail();
                $this->recordRouterTransaction($device, $organizationId, $issueDate);

                $this->callController(UsageInfoController::class, 'returnDevice', [
                    'warehouse_id' => $this->warehouseA,
                ], $activeUsage);

                $reissueDate = now()->toDateString();
                $this->issueDevice($device->fresh(), $organizationId, $reissueDate, $remarks.' Reissued after recorded return.');
                $this->recordRouterTransaction($device->fresh(), $organizationId, $reissueDate);
            } else {
                $this->recordRouterTransaction($device, $organizationId, $issueDate);
            }
        }

        // Register five currently faulty reference units through the fault flow.
        $faultyDevices = $referenceDevices->slice(46, 5)->values();

        foreach ($faultyDevices as $index => $device) {
            $this->callController(FaultyDeviceController::class, 'store', [
                'device_id' => $device->id,
                'fault_date' => now()->subDays(5 - $index)->toDateString(),
                'fault_description' => 'Synthetic demo reference-category fault record.',
                'remarks' => 'DEMO reference status/category; not a verified physical company asset.',
            ]);
        }

        // A separate in-stock reference unit demonstrates repair and return.
        $stockDevices = $referenceDevices->slice(0, 35)->values();
        $repairDevice = $stockDevices->first(fn (Device $device) => $device->status === 'in_stock');
        $this->callController(FaultyDeviceController::class, 'store', [
            'device_id' => $repairDevice->id,
            'fault_date' => now()->subDays(2)->toDateString(),
            'fault_description' => 'Synthetic demo repair workflow.',
            'remarks' => 'DEMO repair lifecycle; unit returns to available stock after repair.',
        ]);
        $repair = FaultyDevice::where('device_id', $repairDevice->id)->latest('id')->firstOrFail();
        $this->callController(FaultyDeviceController::class, 'update', [
            'resolution_status' => 'repaired',
            'warehouse_id' => $this->warehouseA,
            'remarks' => 'Synthetic DEMO repair completed and returned to DEMO Warehouse A.',
        ], $repair);

        // One approved and one pending transfer, each attached to a distinct
        // in-stock unit located in DEMO Warehouse A.
        $transferCandidates = $stockDevices
            ->filter(fn (Device $device) => $device->fresh()->status === 'in_stock'
                && (int) $device->fresh()->current_warehouse_id === $this->warehouseA
                && $device->id !== $repairDevice->id)
            ->values();

        if ($transferCandidates->count() < 2) {
            throw new RuntimeException('Insufficient stock remains in DEMO Warehouse A to create both transfers.');
        }

        $this->createTransfer($transferCandidates[0], $this->warehouseB, $today, 'Synthetic DEMO transfer approved through the existing workflow.');
        $approvedTransfer = WarehouseTransfer::where('device_id', $transferCandidates[0]->id)
            ->where('approval_status', 'pending')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        Auth::guard()->setUser($admin);
        $this->callController(WarehouseTransferController::class, 'approve', [
            'approval_remarks' => 'Approved by the preserved local demo administrator for workflow demonstration.',
        ], $approvedTransfer);

        $this->createTransfer($transferCandidates[1], $this->warehouseB, $today, 'Synthetic DEMO pending transfer; no stock movement has been applied.');

        // Pending increases create no device until an administrator approves;
        // pending decreases leave their selected in-stock device unchanged.
        $this->callController(StockAdjustmentController::class, 'store', [
            'adjustment_type' => 'increase',
            'adjustment_date' => $today,
            'reason' => 'Synthetic demo pending stock increase.',
            'remarks' => 'Not part of the reference inventory; pending request only.',
            'product_id' => $this->products['rb450_g'],
            'serial_number' => 'DEMO-SN-ADJUST-PENDING-001',
            'condition' => 'old',
            'current_warehouse_id' => $this->warehouseA,
        ]);

        $decreaseDevice = $stockDevices->first(fn (Device $device) => $device->fresh()->status === 'in_stock'
            && !in_array($device->id, [$repairDevice->id, $transferCandidates[0]->id, $transferCandidates[1]->id], true));

        $this->callController(StockAdjustmentController::class, 'store', [
            'adjustment_type' => 'decrease',
            'adjustment_date' => $today,
            'reason' => 'Synthetic demo pending stock decrease.',
            'remarks' => 'Pending request only; reference stock quantity is unchanged.',
            'device_id' => $decreaseDevice->id,
        ]);

        Auth::guard()->forgetUser();
    }

    private function createDevice(string $serial, int $productId, string $condition, int $warehouseId, string $remarks): Device
    {
        $this->callController(DeviceController::class, 'store', [
            'product_id' => $productId,
            'serial_number' => $serial,
            'condition' => $condition,
            'current_warehouse_id' => $warehouseId,
            'remarks' => $remarks,
        ]);

        return Device::where('serial_number', $serial)->firstOrFail();
    }

    private function issueDevice(Device $device, int $organizationId, string $issueDate, string $remarks): void
    {
        $this->callController(UsageInfoController::class, 'store', [
            'device_id' => $device->id,
            'organization_id' => $organizationId,
            'issue_date' => $issueDate,
            'remarks' => $remarks,
        ]);
    }

    private function recordRouterTransaction(Device $device, int $organizationId, string $deliveryDate): void
    {
        $this->callController(RouterTransactionController::class, 'store', [
            'device_id' => $device->id,
            'organization_id' => $organizationId,
            'delivery_date' => $deliveryDate,
            'remarks' => 'Synthetic DEMO router transaction linked to the active usage assignment.',
        ]);
    }

    private function createTransfer(Device $device, int $destinationId, string $date, string $remarks): void
    {
        $this->callController(WarehouseTransferController::class, 'store', [
            'device_id' => $device->id,
            'to_warehouse_id' => $destinationId,
            'transfer_date' => $date,
            'remarks' => $remarks,
        ]);
    }

    private function callController(string $controllerClass, string $method, array $input, mixed ...$parameters): mixed
    {
        $request = Request::create('/demo-seeder-workflow', 'POST', $input);

        return app($controllerClass)->{$method}($request, ...$parameters);
    }

    private function assertCompletedDataset(): void
    {
        $statusCounts = Device::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($count) => (int) $count)
            ->all();

        $expectedStatuses = [
            'in_stock' => 35,
            'in_use' => 11,
            'faulty' => 5,
            'written_off' => 1,
            'wasted' => 1,
        ];

        ksort($statusCounts);
        ksort($expectedStatuses);

        if (Device::count() !== 53 || $statusCounts !== $expectedStatuses) {
            throw new RuntimeException('Final device total or status reconciliation failed; transaction rolled back.');
        }

        $oldAvailable = Device::where('status', 'in_stock')->where('condition', 'old')->count();
        $newAvailable = Device::where('status', 'in_stock')->where('condition', 'new')->count();

        if ($oldAvailable !== 29 || $newAvailable !== 6) {
            throw new RuntimeException('Available old/new reference quantities failed reconciliation; transaction rolled back.');
        }

        $availableModelCounts = [
            ['MikroTik', 'RB450 Gx4', 'old', 2],
            ['MikroTik', 'RB450 G', 'old', 3],
            ['MikroTik', 'hEX Lite RB750 r2', 'old', 3],
            ['MikroTik', 'RB750 G', 'old', 3],
            ['MikroTik', 'RB750 hEX Gr3', 'old', 2],
            ['MikroTik', 'RB1100Ahx4', 'old', 3],
            ['MikroTik', 'RB1100Ahx2', 'old', 4],
            ['MikroTik', 'RB1100Ah', 'old', 1],
            ['MikroTik', 'CCR1036-8G-2S+', 'old', 1],
            ['Huawei', 'ONU', 'old', 6],
            ['3Com', '8-port switch', 'old', 1],
            ['MikroTik', 'RB1100Ahx4', 'new', 2],
            ['MikroTik', 'CCR1009-7G-1C-1S+PC', 'new', 1],
            ['MikroTik', 'CCR2116-12G-4S+', 'new', 1],
            ['Trendnet', '24-port switch', 'new', 2],
        ];

        foreach ($availableModelCounts as [$brand, $model, $condition, $expected]) {
            $actual = Device::where('status', 'in_stock')
                ->where('condition', $condition)
                ->whereHas('product', fn ($query) => $query
                    ->where('brand', $brand)
                    ->where('model_name', $model))
                ->count();

            if ($actual !== $expected) {
                throw new RuntimeException("Available stock model reconciliation failed for {$brand} {$model}; transaction rolled back.");
            }
        }

        $activeUsages = UsageInfo::whereNull('return_date')->count();
        $activeTransactions = RouterTransaction::where('status', 'delivered')
            ->whereNotNull('usage_info_id')
            ->count();

        $returnedUsages = UsageInfo::whereNotNull('return_date')->count();
        $returnedTransactions = RouterTransaction::where('status', 'returned')->count();

        if ($activeUsages !== 11 || $activeTransactions !== 11 || $returnedUsages !== 1 || $returnedTransactions !== 1) {
            throw new RuntimeException('Active usage assignments and linked router transactions failed verification; transaction rolled back.');
        }

        $badLinks = RouterTransaction::query()
            ->whereNull('usage_info_id')
            ->orWhereColumn('router_transactions.device_id', '!=', 'usage_infos.device_id')
            ->leftJoin('usage_infos', 'usage_infos.id', '=', 'router_transactions.usage_info_id')
            ->count();

        if ($badLinks !== 0) {
            throw new RuntimeException('A router transaction is missing or mismatching its usage assignment; transaction rolled back.');
        }

        $usageWithActiveTransaction = UsageInfo::whereNull('return_date')
            ->whereHas('device.routerTransactions', fn ($query) => $query
                ->where('status', 'delivered')
                ->whereColumn('router_transactions.usage_info_id', 'usage_infos.id'))
            ->count();

        if ($usageWithActiveTransaction !== 11) {
            throw new RuntimeException('Not every active assignment has its own linked delivered transaction; transaction rolled back.');
        }

        $referenceCount = Device::where('serial_number', 'like', 'DEMO-SN-REF-%')->count();
        $workflowWriteOff = Device::where('serial_number', 'DEMO-SN-WORKFLOW-WRITEOFF-001')
            ->where('status', 'written_off')->count();
        $workflowWastage = Device::where('serial_number', 'DEMO-SN-WORKFLOW-WASTAGE-001')
            ->where('status', 'wasted')->count();

        if ($referenceCount !== 51 || $workflowWriteOff !== 1 || $workflowWastage !== 1) {
            throw new RuntimeException('Reference and workflow-only device identifiers/statuses failed verification; transaction rolled back.');
        }

        $pendingIncrease = StockAdjustment::where('adjustment_type', 'increase')
            ->where('approval_status', 'pending')->first();
        $pendingDecrease = StockAdjustment::where('adjustment_type', 'decrease')
            ->where('approval_status', 'pending')->first();

        if (!$pendingIncrease || $pendingIncrease->device_id !== null || !$pendingDecrease || $pendingDecrease->device_id === null) {
            throw new RuntimeException('Pending adjustment records do not match existing workflow semantics; transaction rolled back.');
        }

        if (
            StockReceipt::count() !== 1 ||
            Wastage::count() !== 1 ||
            FaultyDevice::where('resolution_status', 'repaired')->count() !== 1 ||
            FaultyDevice::where('resolution_status', 'written_off')->count() !== 1 ||
            WarehouseTransfer::where('approval_status', 'approved')->count() !== 1 ||
            WarehouseTransfer::where('approval_status', 'pending')->count() !== 1 ||
            StockAdjustment::where('adjustment_type', 'increase')->where('approval_status', 'pending')->count() !== 1 ||
            StockAdjustment::where('adjustment_type', 'decrease')->where('approval_status', 'pending')->count() !== 1
        ) {
            throw new RuntimeException('One or more required workflow records failed verification; transaction rolled back.');
        }

        if (User::count() !== 2 || !User::where('role', 'admin')->exists() || !User::where('role', 'staff')->exists()) {
            throw new RuntimeException('Admin/staff accounts were not preserved; transaction rolled back.');
        }
    }
}
