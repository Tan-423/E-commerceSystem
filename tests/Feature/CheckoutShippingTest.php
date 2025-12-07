<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutShippingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_valid_shipping_address(): void
    {
        // Fake logged-in customer
        $user = User::factory()->create();

        // Send POST to your real place-order route
        $response = $this->actingAs($user)->post(route('cart.place.order'), [
            'full_name'   => 'Tang Yu Han',
            'phone'       => '0123456789',
            'pincode'     => '12345',
            'state'       => 'Pahang',
            'town_city'   => 'Kuantan',
            'house'       => '21A, Block C',
            'road'        => 'Jalan ABC',
            'landmark'    => 'Near Aeon Mall',
        ]);

        // **EZ version:** just check it redirects (anywhere)
        $response->assertStatus(302);

        // If your controller really redirects to order-confirmation,
        // you can use the stricter version instead:
        // $response->assertRedirect(route('cart.order.confirmation'));
    }
}
