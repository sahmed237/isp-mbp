<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Package;
use App\Models\Setting;
use App\Models\User;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    public function test_public_homepage_renders_live_plans_and_dynamic_admin_settings(): void
    {
        Setting::set('website_brand_name', 'Trustdata Broadband Test', 'website', 'string');
        Setting::set('website_address', 'Plot 77, Compliance Avenue, Abuja', 'website', 'string');
        Setting::set('website_phone', '+234 809 555 1234', 'website', 'string');

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Trustdata Broadband Test');
        $response->assertSee('Plot 77, Compliance Avenue, Abuja');
        $response->assertSee('+234 809 555 1234');
        $response->assertSee(route('reseller.apply'));
        $response->assertSee(route('public.hotspot.index'));
        $response->assertSee(route('login'));

        $package = Package::withoutGlobalScopes()->where('status', 'active')->first();
        if ($package) {
            $response->assertSee($package->name);
        }

        // Restore defaults
        Setting::set('website_brand_name', 'Trustdata Broadband', 'website', 'string');
    }

    public function test_public_visitor_can_submit_fibre_installation_request_as_lead(): void
    {
        Customer::withoutGlobalScopes()->where('email', 'lead.fibre@example.ng')->forceDelete();

        $package = Package::withoutGlobalScopes()
            ->where('status', 'active')
            ->where('connection_type', '!=', 'hotspot')
            ->first();

        $response = $this->post(route('public.installation.store'), [
            'full_name' => 'Amina Yusuf',
            'company_name' => 'Yusuf Chambers',
            'customer_type' => 'corporate',
            'phone' => '+234 803 777 4455',
            'email' => 'lead.fibre@example.ng',
            'connection_type' => 'fibre',
            'package_id' => $package?->id,
            'city' => 'Wuse II',
            'state' => 'FCT Abuja',
            'installation_address' => '14 Adetokunbo Ademola Crescent, Wuse II',
            'notes' => 'Needs 20Mbps office fibre by Friday',
        ]);

        $response->assertRedirect(route('home').'#request-installation');
        $response->assertSessionHas('installation_success');

        $lead = Customer::withoutGlobalScopes()->where('email', 'lead.fibre@example.ng')->first();
        $this->assertNotNull($lead);
        $this->assertSame('lead', $lead->status);
        $this->assertSame('fibre', $lead->connection_type);
        $this->assertSame('Amina', $lead->first_name);
        $this->assertSame('Yusuf', $lead->last_name);

        $lead->forceDelete();
    }

    public function test_super_admin_can_access_public_website_settings_group_under_admin_prefix(): void
    {
        $superAdmin = User::where('email', 'superadmin@isp-mbp.local')->first();

        $response = $this->actingAs($superAdmin)->get('/admin/settings?group=website');

        $response->assertStatus(200);
        $response->assertSee('Public Website &amp; Contact', false);
    }
}
