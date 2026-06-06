<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\SystemSetting;

class SettingsReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Run the migrations
        $this->artisan('migrate', ['--database' => 'sqlite'])->run();
    }

    public function test_manager_can_update_settings_and_receipt_renders_footer()
    {
        // create super-admin user
        $user = User::factory()->create(['role' => 'super-admin', 'username' => 'admin1']);

        $this->actingAs($user)
            ->post(route('admin.settings.update'), [
                'system_name' => 'TestPOS',
                'system_expiry_days' => 365,
                'receipt_footer' => "Thanks for buying!\nVisit again",
            ])
            ->assertRedirect();

        // runtime config is request-scoped; assert the value is persisted in SystemSetting
        $this->assertEquals('TestPOS', SystemSetting::getValue('system_name'));
        $this->assertEquals('Thanks for buying!\nVisit again', SystemSetting::getValue('receipt_footer'));

        // create a fake sale to render receipt (no factory available)
        $sale = \App\Models\Sale::create([
            'sale_date' => now(),
            'invoice_number' => 'T-1',
            'shipping_fee' => 0,
            'tax' => 0,
            'discount_amount' => 0,
            'total_amount' => 100,
            'cashier_id' => $user->id,
        ]);

        $response = $this->get(route('pos.receipt', ['id' => $sale->id]));
        $response->assertStatus(200);
        $response->assertSee('Thanks for buying!');
        $response->assertSee('Visit again');
    }
}
