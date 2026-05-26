<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_read_update_and_delete_a_service(): void
    {
        $index = $this->get('/services');
        $index->assertStatus(200);

        $create = $this->post('/services', [
            'name' => 'Haircut',
            'duration' => 30,
            'price' => 2500,
        ]);

        $create->assertRedirect('/services');
        $this->assertDatabaseHas('services', [
            'name' => 'Haircut',
            'duration' => 30,
            'price' => 2500,
        ]);

        $service = Service::firstOrFail();

        $edit = $this->get("/services/{$service->id}/edit");
        $edit->assertStatus(200);

        $update = $this->put("/services/{$service->id}", [
            'name' => 'Signature Haircut',
            'duration' => 45,
            'price' => 3500,
        ]);

        $update->assertRedirect('/services');
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Signature Haircut',
            'duration' => 45,
            'price' => 3500,
        ]);

        $delete = $this->delete("/services/{$service->id}");
        $delete->assertRedirect('/services');
        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }
}
