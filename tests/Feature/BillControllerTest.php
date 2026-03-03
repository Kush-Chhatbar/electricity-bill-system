<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_calculates_bill_for_valid_units()
    {
        $response = $this->postJson('/api/bill/calculate', ['units' => 50]);
        $response->assertStatus(200)
                 ->assertJson([
                     'units' => 50,
                     'bill' => 250
                 ]);
    }

    /** @test */
    public function it_calculates_bill_for_multiple_slabs()
    {
        $response = $this->postJson('/api/bill/calculate', ['units' => 150]);
        $response->assertStatus(200)
                 ->assertJson([
                     'units' => 150,
                     'bill' => 850
                 ]);
    }

    /** @test */
    public function it_calculates_bill_for_above_200_units()
    {
        $response = $this->postJson('/api/bill/calculate', ['units' => 250]);
        $response->assertStatus(200)
                 ->assertJson([
                     'units' => 250,
                     'bill' => 1350
                 ]);
    }

    /** @test */
    public function it_returns_error_for_invalid_units()
    {
        $response = $this->postJson('/api/bill/calculate', ['units' => -10]);
        $response->assertStatus(422)
                 ->assertJsonStructure(['error']);
    }

    /** @test */
    public function it_returns_error_for_non_numeric_units()
    {
        $response = $this->postJson('/api/bill/calculate', ['units' => 'abc']);
        $response->assertStatus(422)
                 ->assertJsonStructure(['error']);
    }
}
