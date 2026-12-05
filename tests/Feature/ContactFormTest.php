<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'message' => 'Halo, ini pesan uji dari Feature Test.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'email' => 'uji@example.com',
        ]);

        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }
}