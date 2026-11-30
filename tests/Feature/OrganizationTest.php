<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_an_organization(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post(route('organizations.store'), [
            'name' => 'Dhaka Branch',
            'address' => 'Dhaka, Bangladesh',
            'phone' => '01712345678',
            'remarks' => 'Main office',
        ]);

        $response->assertRedirect(route('organizations.index'));

        $this->assertDatabaseHas('organizations', [
            'name' => 'Dhaka Branch',
            'address' => 'Dhaka, Bangladesh',
            'phone' => '01712345678',
            'remarks' => 'Main office',
        ]);
    }

    public function test_user_can_update_an_organization(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $organization = Organization::create([
            'name' => 'Dhaka Branch',
            'address' => 'Old address',
            'phone' => '01712345678',
            'remarks' => 'Old remarks',
        ]);

        $response = $this->actingAs($user)->put(
            route('organizations.update', $organization),
            [
                'name' => 'Chittagong Branch',
                'address' => 'Chittagong, Bangladesh',
                'phone' => '01812345678',
                'remarks' => 'Updated remarks',
            ]
        );

        $response->assertRedirect(route('organizations.index'));

        $this->assertDatabaseHas('organizations', [
            'id' => $organization->id,
            'name' => 'Chittagong Branch',
            'address' => 'Chittagong, Bangladesh',
            'phone' => '01812345678',
        ]);
    }

    public function test_user_can_delete_an_organization(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $organization = Organization::create([
            'name' => 'Temporary Branch',
            'address' => 'Temporary address',
            'phone' => '01912345678',
            'remarks' => 'Temporary',
        ]);

        $response = $this->actingAs($user)->delete(
            route('organizations.destroy', $organization)
        );

        $response->assertRedirect(route('organizations.index'));

        $this->assertDatabaseMissing('organizations', [
            'id' => $organization->id,
        ]);
    }

    public function test_duplicate_organization_name_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Organization::create([
            'name' => 'Dhaka Branch',
            'address' => 'Dhaka',
            'phone' => '01712345678',
            'remarks' => null,
        ]);

        $response = $this->actingAs($user)->post(route('organizations.store'), [
            'name' => 'Dhaka Branch',
            'address' => 'Another address',
            'phone' => '01812345678',
            'remarks' => null,
        ]);

        $response->assertSessionHasErrors('name');
    }
}
