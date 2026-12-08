<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge();
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('country_code')->nullable();
            $table->string('phone')->nullable()->unique();
            $table->unsignedTinyInteger('role')->default(1);
            $table->string('company_name')->nullable();
            $table->unsignedTinyInteger('status')->default(1);
            $table->string('google_id')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->unsignedTinyInteger('status')->default(1);
        });
    }

    public function test_signup_page_shows_company_and_terms_controls(): void
    {
        $response = $this->get(route('signup'));

        $response->assertOk();
        $response->assertSee('name="company_name"', false);
        $response->assertSee('name="terms"', false);
        $this->assertSame(2, substr_count($response->getContent(), 'minlength="8"'));
        $response->assertSee(route('terms.conditions'), false);
        $response->assertSee(route('privacy.policy'), false);
    }

    public function test_registration_rejects_passwords_shorter_than_eight_characters(): void
    {
        $response = $this->from(route('signup'))->post(route('register.perform'), [
            'name' => 'Aesort Tester',
            'email' => 'signup-test@example.com',
            'company_name' => 'Energy Company',
            'phone_code' => '+1',
            'phone' => '5551234567',
            'password' => 'short77',
            'password_confirmation' => 'short77',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('signup'));
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_requires_company_and_policy_acceptance(): void
    {
        $response = $this->from(route('signup'))->post(route('register.perform'), [
            'name' => 'Aesort Tester',
            'email' => 'signup-test@example.com',
            'phone_code' => '+1',
            'phone' => '5551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('signup'));
        $response->assertSessionHasErrors(['company_name', 'terms']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_saves_company_when_required_fields_are_provided(): void
    {
        $response = $this->post(route('register.perform'), [
            'name' => 'Aesort Tester',
            'email' => 'signup-test@example.com',
            'company_name' => 'Energy Company',
            'phone_code' => '+1',
            'phone' => '5551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'signup-test@example.com',
            'company_name' => 'Energy Company',
        ]);
    }
}
