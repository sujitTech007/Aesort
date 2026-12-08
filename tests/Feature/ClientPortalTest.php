<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\DeviceReading;
use App\Models\Notification;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_an_empty_state_or_only_the_clients_energy_readings(): void
    {
        $client = User::factory()->create(['role' => 1]);
        $otherClient = User::factory()->create(['role' => 1]);
        $otherSite = $this->createSite($otherClient);
        $otherDevice = $this->createDevice($otherSite);
        DeviceReading::create([
            'device_id' => $otherDevice->id,
            'reading_time' => now(),
            'energy' => 12.5,
        ]);

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('No energy consumption data available yet.')
            ->assertDontSee('id="consumption-chart"', false);

        $site = $this->createSite($client);
        $device = $this->createDevice($site);
        DeviceReading::create([
            'device_id' => $device->id,
            'reading_time' => now(),
            'energy' => 4.25,
        ]);

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('id="consumption-chart"', false)
            ->assertDontSee('No energy consumption data available yet.');
    }

    public function test_notifications_render_aesort_alerts_instead_of_template_data(): void
    {
        $client = User::factory()->create(['role' => 1]);

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.notifications'))
            ->assertOk()
            ->assertSee('No alerts yet.')
            ->assertDontSee('Basic Data Table')
            ->assertDontSee('Consumer No')
            ->assertDontSee('Sub Division')
            ->assertDontSee('Vander Selection')
            ->assertDontSee('Open this select menu');

        Notification::create([
            'user_id' => $client->id,
            'title' => 'Energy usage alert',
            'message' => 'Your site has exceeded its expected energy usage.',
            'type' => 'warning',
        ]);

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.notifications'))
            ->assertOk()
            ->assertSee('Energy usage alert')
            ->assertSee('Your site has exceeded its expected energy usage.')
            ->assertSee('Mark as read');
    }

    public function test_site_and_device_lists_show_specific_empty_states(): void
    {
        $client = User::factory()->create(['role' => 1]);

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.sites'))
            ->assertOk()
            ->assertSee('No sites found.');

        $this->actingAs($client)
            ->withSession(['otp_verified' => true])
            ->get(route('client.devices'))
            ->assertOk()
            ->assertSee('No devices found.');
    }

    public function test_otp_form_supports_numeric_autofill_paste_and_changing_the_phone_number(): void
    {
        $this->withSession([
            'phone_for_otp' => '4165551212',
            'phone_code' => '+1',
        ])->get(route('otp.form'))
            ->assertOk()
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('autocomplete="one-time-code"', false)
            ->assertSee('fillFrom')
            ->assertSee('Change phone number');
    }

    public function test_login_errors_are_generic_and_remember_me_survives_otp(): void
    {
        $client = User::factory()->create([
            'role' => 1,
            'status' => 1,
            'country_code' => '+1',
            'phone' => '4165551212',
        ]);
        $message = 'The phone number or password is incorrect.';

        $this->from(route('login'))
            ->post(route('login.perform'), [
                'phone' => $client->phone,
                'phone_code' => $client->country_code,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['password' => $message]);

        $this->from(route('login'))
            ->post(route('login.perform'), [
                'phone' => '4165559999',
                'phone_code' => '+1',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['password' => $message]);

        $this->withSession([
            'phone_for_otp' => $client->phone,
            'phone_code' => $client->country_code,
            'remember_for_otp' => true,
        ])->post(route('otp.verify'), [
            'phone' => $client->phone,
            'otp' => '1234',
        ])
            ->assertRedirect(route('client.dashboard'))
            ->assertCookie(Auth::guard('web')->getRecallerName());

        $this->assertAuthenticatedAs($client, 'web');
        $this->assertTrue(session('otp_verified'));

        $this->get(route('login'))
            ->assertRedirect(route('client.dashboard'));
    }

    private function createSite(User $user): Site
    {
        return Site::create([
            'user_id' => $user->id,
            'name' => 'Test site',
            'address' => '1 Main Street',
            'city' => 'Toronto',
            'country' => 'Canada',
            'area_sqft' => 1000,
            'type' => 'office',
            'timezone' => 'America/Toronto',
            'status' => 1,
        ]);
    }

    private function createDevice(Site $site): Device
    {
        return Device::create([
            'site_id' => $site->id,
            'serial_number' => fake()->unique()->numerify('SN####'),
            'name' => 'Test meter',
            'type' => 'meter',
            'status' => 'active',
        ]);
    }
}
