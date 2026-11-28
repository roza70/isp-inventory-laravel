<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Organization;
use App\Models\Product;
use App\Models\UsageInfo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    // Helper: create a product
    private function createProduct(string $modelName): Product
    {
        return Product::create([
            'model_name' => $modelName,
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);
    }

    // Helper: create a device
    private function createDevice(
        Product $product,
        string $serial,
        string $condition = 'new',
        string $status = 'in_stock',
        ?string $remarks = null
    ): Device {
        return Device::create([
            'product_id' => $product->id,
            'serial_number' => $serial,
            'condition' => $condition,
            'status' => $status,
            'remarks' => $remarks,
        ]);
    }

    // Helper: create an organization
    private function createOrganization(string $name): Organization
    {
        return Organization::create([
            'name' => $name,
            'address' => 'Dhaka',
        ]);
    }

    // 1. Guest cannot access Available Stock Report
    public function test_guest_cannot_access_available_stock_report(): void
    {
        $response = $this->get(route('reports.available-stock'));

        $response->assertRedirect('/login');
    }

    // 2. Guest cannot access Usage Report
    public function test_guest_cannot_access_usage_report(): void
    {
        $response = $this->get(route('reports.usage'));

        $response->assertRedirect('/login');
    }

    // 3. Available stock calculation is correct product-wise
    public function test_available_stock_report_calculates_new_old_and_total_correctly(): void
    {
        $user = User::factory()->create();

        $productA = $this->createProduct('Router Model A');
        $productB = $this->createProduct('Router Model B');

        // Product A: 2 new + 1 old available
        $this->createDevice($productA, 'REPORT-A-001', 'new');
        $this->createDevice($productA, 'REPORT-A-002', 'new');
        $this->createDevice($productA, 'REPORT-A-003', 'old');

        // Product B: 1 old available
        $this->createDevice($productB, 'REPORT-B-001', 'old');

        $response = $this->actingAs($user)
            ->get(route('reports.available-stock'));

        $response->assertOk();

        $summary = $response->viewData('stockSummary');

        $this->assertCount(2, $summary);

        $productASummary = $summary->firstWhere(
            'product.model_name',
            'Router Model A'
        );

        $productBSummary = $summary->firstWhere(
            'product.model_name',
            'Router Model B'
        );

        $this->assertNotNull($productASummary);
        $this->assertNotNull($productBSummary);

        $this->assertEquals(2, $productASummary['new_quantity']);
        $this->assertEquals(1, $productASummary['old_quantity']);
        $this->assertEquals(3, $productASummary['total_quantity']);

        $this->assertEquals(0, $productBSummary['new_quantity']);
        $this->assertEquals(1, $productBSummary['old_quantity']);
        $this->assertEquals(1, $productBSummary['total_quantity']);

        // Grand totals across both products
        $response->assertViewHas('totalNew', 2);
        $response->assertViewHas('totalOld', 2);
        $response->assertViewHas('totalQuantity', 4);
    }

    // 4. Non-available devices are not included in available stock
    public function test_available_stock_report_excludes_devices_that_are_not_in_stock(): void
    {
        $user = User::factory()->create();

        $product = $this->createProduct('Router Model C');

        // Available devices
        $this->createDevice($product, 'REPORT-C-001', 'new', 'in_stock');
        $this->createDevice($product, 'REPORT-C-002', 'old', 'in_stock');

        // Not available
        $this->createDevice($product, 'REPORT-C-003', 'new', 'in_use');
        $this->createDevice($product, 'REPORT-C-004', 'old', 'faulty');

        $response = $this->actingAs($user)
            ->get(route('reports.available-stock'));

        $response->assertOk();

        $summary = $response->viewData('stockSummary');

        $this->assertCount(1, $summary);

        $productSummary = $summary->first();

        $this->assertEquals(1, $productSummary['new_quantity']);
        $this->assertEquals(1, $productSummary['old_quantity']);
        $this->assertEquals(2, $productSummary['total_quantity']);

        $response->assertViewHas('totalQuantity', 2);
    }

    // 5. Empty available stock does not cause an error
    public function test_available_stock_report_works_when_no_available_devices_exist(): void
    {
        $user = User::factory()->create();

        $product = $this->createProduct('Router Model D');

        // Devices exist, but none are available
        $this->createDevice($product, 'REPORT-D-001', 'new', 'in_use');
        $this->createDevice($product, 'REPORT-D-002', 'old', 'faulty');

        $response = $this->actingAs($user)
            ->get(route('reports.available-stock'));

        $response->assertOk();

        $this->assertCount(0, $response->viewData('stockSummary'));

        $response->assertViewHas('totalNew', 0);
        $response->assertViewHas('totalOld', 0);
        $response->assertViewHas('totalQuantity', 0);
    }

    // 6. Usage report calculates total, active and returned records correctly
    public function test_usage_report_calculates_total_active_and_returned_records(): void
    {
        $user = User::factory()->create();

        $product = $this->createProduct('Usage Router');
        $organizationA = $this->createOrganization('Usage Branch A');
        $organizationB = $this->createOrganization('Usage Branch B');

        $device1 = $this->createDevice(
            $product,
            'REPORT-USAGE-001',
            'new',
            'in_use'
        );

        $device2 = $this->createDevice(
            $product,
            'REPORT-USAGE-002',
            'old',
            'in_use'
        );

        $device3 = $this->createDevice(
            $product,
            'REPORT-USAGE-003',
            'new',
            'in_stock'
        );

        // 2 active usage records
        UsageInfo::create([
            'device_id' => $device1->id,
            'organization_id' => $organizationA->id,
            'issue_date' => '2026-11-01',
            'return_date' => null,
        ]);

        UsageInfo::create([
            'device_id' => $device2->id,
            'organization_id' => $organizationB->id,
            'issue_date' => '2026-11-02',
            'return_date' => null,
        ]);

        // 1 returned usage record
        UsageInfo::create([
            'device_id' => $device3->id,
            'organization_id' => $organizationA->id,
            'issue_date' => '2026-11-03',
            'return_date' => '2026-11-10',
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.usage'));

        $response->assertOk();

        $response->assertViewHas('totalUsageRecords', 3);
        $response->assertViewHas('currentlyInUse', 2);
        $response->assertViewHas('returnedDevices', 1);

        $this->assertCount(3, $response->viewData('usageInfos'));
    }

    // 7. Usage report loads device, product and organization relationships
    public function test_usage_report_loads_device_product_and_organization_data(): void
    {
        $user = User::factory()->create();

        $product = $this->createProduct('Relationship Router');
        $organization = $this->createOrganization('Relationship Branch');

        $device = $this->createDevice(
            $product,
            'REPORT-REL-001',
            'new',
            'in_use'
        );

        UsageInfo::create([
            'device_id' => $device->id,
            'organization_id' => $organization->id,
            'issue_date' => '2026-11-15',
            'return_date' => null,
            'remarks' => 'Report relationship test',
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.usage'));

        $response->assertOk();

        $usageInfos = $response->viewData('usageInfos');

        $this->assertCount(1, $usageInfos);

        $usage = $usageInfos->first();

        $this->assertNotNull($usage->device);
        $this->assertNotNull($usage->device->product);
        $this->assertNotNull($usage->organization);

        $this->assertEquals(
            'Relationship Router',
            $usage->device->product->model_name
        );

        $this->assertEquals(
            'Relationship Branch',
            $usage->organization->name
        );
    }

    // 8. Usage report works when there are no usage records
    public function test_usage_report_works_when_no_usage_records_exist(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('reports.usage'));

        $response->assertOk();

        $this->assertCount(0, $response->viewData('usageInfos'));

        $response->assertViewHas('totalUsageRecords', 0);
        $response->assertViewHas('currentlyInUse', 0);
        $response->assertViewHas('returnedDevices', 0);
    }
}
