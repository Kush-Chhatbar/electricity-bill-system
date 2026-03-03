<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BillImageControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function it_uploads_a_bill_image_successfully()
    {
        $file = UploadedFile::fake()->image('bill.jpg');

        $response = $this->postJson('/api/bill/image/upload', [
            'image' => $file,
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'file_path',
                     'url'
                 ]);

        Storage::disk('public')->assertExists($response->json('file_path'));
    }

    /** @test */
    public function it_rejects_upload_without_image()
    {
        $response = $this->postJson('/api/bill/image/upload', []);

        $response->assertStatus(422)
                 ->assertJsonStructure(['errors']);
    }

    /** @test */
    public function it_rejects_non_image_files()
    {
        $file = UploadedFile::fake()->create('bill.pdf', 100);

        $response = $this->postJson('/api/bill/image/upload', [
            'image' => $file,
        ]);

        $response->assertStatus(422)
                 ->assertJsonStructure(['errors']);
    }

    /** @test */
    public function it_rejects_oversized_images()
    {
        $file = UploadedFile::fake()->image('bill.jpg')->size(3000);

        $response = $this->postJson('/api/bill/image/upload', [
            'image' => $file,
        ]);

        $response->assertStatus(422)
                 ->assertJsonStructure(['errors']);
    }

    /** @test */
    public function it_retrieves_a_bill_image()
    {
        $file = UploadedFile::fake()->image('bill.jpg');
        $path = $file->storeAs('bills', 'test_bill.jpg', 'public');

        $response = $this->getJson('/api/bill/image/retrieve/test_bill.jpg');

        $response->assertStatus(200);
    }

    /** @test */
    public function it_returns_404_for_non_existent_image()
    {
        $response = $this->getJson('/api/bill/image/retrieve/non_existent.jpg');

        $response->assertStatus(404)
                 ->assertJsonStructure(['error']);
    }

    /** @test */
    public function it_deletes_a_bill_image()
    {
        $file = UploadedFile::fake()->image('bill.jpg');
        $path = $file->storeAs('bills', 'delete_test.jpg', 'public');

        Storage::disk('public')->assertExists($path);

        $response = $this->deleteJson('/api/bill/image/delete/delete_test.jpg');

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'message']);
    }

    /** @test */
    public function it_returns_404_when_deleting_non_existent_image()
    {
        $response = $this->deleteJson('/api/bill/image/delete/non_existent.jpg');

        $response->assertStatus(404)
                 ->assertJsonStructure(['error']);
    }
}
