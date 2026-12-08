<?php

namespace Tests\Feature;

use App\Models\ContactRequest;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicContactRequestTest extends TestCase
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

        $migration = require base_path('database/migrations/2026_12_08_180000_create_contact_requests_table.php');
        $migration->up();
    }

    public function test_contact_request_is_saved_and_shows_success(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.submit'), [
            'name' => 'QA-AUTO-1828 Tester',
            'email' => 'qa-auto-1828@mailinator.com',
            'phone' => '5559475373',
            'subject' => 'Automation enquiry',
            'company' => 'Energy Ltd',
            'industry' => 'Office',
            'interest' => 'Energy Monitoring',
            'msg' => 'Please contact me about energy monitoring.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_requests', [
            'form_type' => 'contact',
            'email' => 'qa-auto-1828@mailinator.com',
            'message' => 'Please contact me about energy monitoring.',
        ]);
    }

    public function test_contact_request_rejects_invalid_name_email_and_phone(): void
    {
        foreach (['   ', '12345@#'] as $name) {
            $response = $this->from(route('contact'))->post(route('contact.submit'), [
                'name' => $name,
                'email' => 'qa@test',
                'phone' => 'abcdefghij',
                'subject' => 'Automation enquiry',
                'company' => 'Energy Ltd',
                'industry' => 'Office',
                'interest' => 'Energy Monitoring',
                'msg' => 'Please contact me about energy monitoring.',
            ]);

            $response->assertRedirect(route('contact'));
            $response->assertSessionHasErrors(['name', 'email', 'phone']);
        }

        $this->assertSame(0, ContactRequest::count());
    }

    public function test_demo_request_saves_required_fields_and_shows_success(): void
    {
        $response = $this->from(route('request.demo'))->post(route('request.demo.submit'), [
            'name' => 'QA-AUTO-8101 Tester',
            'company' => 'Buildings Inc',
            'email' => 'qa-auto-8101@mailinator.com',
            'phone' => '5559536178',
            'role' => 'facility_manager',
            'interest' => 'energy_monitoring',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('request.demo'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_requests', [
            'form_type' => 'demo',
            'email' => 'qa-auto-8101@mailinator.com',
            'company' => 'Buildings Inc',
        ]);
    }
}
