<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Root URL redirects to default Indonesian locale (/id) and serves HTTP security headers.
     */
    public function test_the_application_redirects_root_to_indonesian_locale_and_loads_home(): void
    {
        $redirectResponse = $this->get('/');
        $redirectResponse->assertRedirect('/id');

        $homeResponse = $this->get('/id');
        $homeResponse->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}
