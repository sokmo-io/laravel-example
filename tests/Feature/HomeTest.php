<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_shows_what_the_migration_wrote(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Your app is live')
            ->assertSee('Hello from your database')
            ->assertSee('PHP '.PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION);
    }

    public function test_the_page_opens_when_the_database_does_not_answer(): void
    {
        Schema::drop('greetings');

        $this->get('/')->assertOk()->assertSee('The database did not answer');
    }

    public function test_https_is_seen_behind_the_web_server(): void
    {
        $this->get('/')->assertSee('This page did not come over HTTPS');
        $this->get('/', ['X-Forwarded-Proto' => 'https'])->assertSee('This page came over HTTPS');
    }

    public function test_the_health_check_answers(): void
    {
        $this->get('/up')->assertOk();
    }
}
