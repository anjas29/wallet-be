<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_the_wallet_sign_in_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sign in to Wallet')
            ->assertSee('BirchLabs')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);

        $this->assertFileExists(public_path('images/birchlabs-logo.svg'));
        $this->assertFileExists(public_path('images/login-ocean.webp'));
    }

    public function test_failed_sign_in_shows_the_error_and_keeps_the_email(): void
    {
        $this->from('/')->followingRedirects()
            ->post('/', ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertOk()
            ->assertSee('These credentials do not match our records.')
            ->assertSee('value="nobody@example.com"', false);
    }
}
