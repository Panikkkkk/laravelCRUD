<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_homepage_redirects_to_admin_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/admin');
    }

    public function test_admin_login_page_is_available(): void
    {
        $response = $this->get('/admin');

        $response->assertOk();
        $response->assertSee('Sign in to continue');
    }

    public function test_valid_admin_login_redirects_to_users(): void
    {
        $response = $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect('/users');
        $this->assertTrue((bool) session('admin_authenticated'));
    }

    public function test_users_page_requires_admin_login(): void
    {
        $response = $this->get('/users');

        $response->assertRedirect('/admin');
    }

    public function test_admin_can_create_update_and_delete_a_customer(): void
    {
        $this->withSession(['admin_authenticated' => true]);

        $create = $this->postJson('/customers', [
            'first_name' => 'Juan-Pedro',
            'last_name' => 'Dela Cruz',
            'phone_number' => '917 123 4567',
            'email' => 'juan@example.com',
        ]);

        $create->assertCreated()->assertJsonPath('customer.first_name', 'Juan-Pedro');
        $customer = Customer::firstOrFail();
        $this->assertDatabaseHas('customers', [
            'email' => 'juan@example.com',
            'phone_number' => '+63 917 123 4567',
        ]);

        $this->putJson("/customers/{$customer->id}", [
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'phone_number' => '+63 905 987 6543',
            'email' => 'maria@example.com',
        ])->assertOk()->assertJsonPath('customer.first_name', 'Maria');

        $this->deleteJson("/customers/{$customer->id}")->assertOk();
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_customer_details_require_a_philippine_mobile_number_and_valid_email(): void
    {
        $this->withSession(['admin_authenticated' => true]);

        $this->postJson('/customers', [
            'first_name' => 'Juan3',
            'last_name' => 'Dela@Cruz',
            'phone_number' => '+69 917 123 4567',
            'email' => 'not-an-email',
        ])->assertUnprocessable()->assertJsonValidationErrors(['first_name', 'last_name', 'phone_number', 'email']);
    }
}
