<?php

namespace Tests\Feature;

use App\Models\DeliveryDistrict;
use App\Models\DeliveryLocation;
use App\Models\DeliveryRegion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDeliveryLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_locations(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create(['region_id' => $region->id, 'district_name' => 'University of Ghana']);
        $location = DeliveryLocation::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'location_name' => 'Staff Village',
        ]);

        $response = $this->actingAs($admin)->get('/admin/locations');

        $response->assertOk();
        $response->assertSee('Staff Village');
    }

    public function test_admin_can_view_add_location_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('add.location'));

        $response->assertOk();
    }

    public function test_admin_can_add_hall_with_residence_type(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create(['region_id' => $region->id, 'district_name' => 'University of Ghana']);

        $response = $this->actingAs($admin)->post(route('store.hall'), [
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_name' => 'Evandy Hostel',
            'residence_type' => 'non-resident',
        ]);

        $response->assertRedirect(route('all.halls'));
        $this->assertDatabaseHas('delivery_cities', [
            'city' => 'Evandy Hostel',
            'residence_type' => 'non-resident',
        ]);
    }

    public function test_hall_get_ajax_filters_by_residence_type(): void
    {
        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create(['region_id' => $region->id, 'district_name' => 'University of Ghana']);

        \App\Models\DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Akuafo Hall',
            'residence_type' => 'resident',
        ]);

        \App\Models\DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Evandy Hostel',
            'residence_type' => 'non-resident',
        ]);

        $resResident = $this->get('/hall-get/ajax/' . $district->id . '?type=resident');
        $resResident->assertOk();
        $resResident->assertSee('Akuafo Hall');
        $resResident->assertDontSee('Evandy Hostel');

        $resNonResident = $this->get('/hall-get/ajax/' . $district->id . '?type=non-resident');
        $resNonResident->assertOk();
        $resNonResident->assertSee('Evandy Hostel');
        $resNonResident->assertDontSee('Akuafo Hall');
    }
}
