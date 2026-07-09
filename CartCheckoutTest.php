<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function makeProduct(array $overrides = []): Product
    {
        $category = Category::create([
            'name' => 'Espresso Blend',
            'slug' => 'espresso-blend',
        ]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Kopi Arabika 250g',
            'slug' => 'kopi-arabika-250g',
            'description' => 'Kopi arabika pilihan',
            'price' => 50000,
            'stock' => 10,
            'rating' => 5,
        ], $overrides));
    }

    public function test_customer_can_add_product_to_cart(): void
    {
        $product = $this->makeProduct();

        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $this->assertEquals(2, session('cart')[$product->id]['quantity']);
    }

    public function test_cannot_add_more_than_available_stock(): void
    {
        $product = $this->makeProduct(['stock' => 3]);

        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $response->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_percent_coupon_reduces_subtotal_on_cart_page(): void
    {
        $product = $this->makeProduct(['price' => 100000]);

        Coupon::create([
            'code' => 'DISKON10',
            'type' => 'percent',
            'value' => 10,
            'is_active' => true,
        ]);

        $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->post(route('cart.coupon.apply'), ['code' => 'diskon10']);

        $response = $this->get(route('cart'));

        // Subtotal 100.000, diskon 10% = 10.000, sisa 90.000 + PPN 11% = 99.900
        $response->assertViewHas('discount', 10000.0);
        $response->assertViewHas('total', 99900.0);
    }

    /**
     * KNOWN ISSUE (found during codebase audit):
     * CheckoutController::process() recalculates subtotal/tax/total directly
     * from the session cart and never reads session('coupon'). The discount
     * a customer applied on /cart is silently dropped once they check out —
     * the order is created and charged at the FULL subtotal + tax.
     *
     * This test documents the CURRENT (buggy) behavior. If/when the coupon
     * fix is implemented in CheckoutController, this assertion should be
     * updated to expect the discounted total instead.
     */
    public function test_checkout_currently_ignores_applied_coupon_discount(): void
    {
        $user = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $product = $this->makeProduct(['price' => 100000, 'stock' => 5]);

        Coupon::create([
            'code' => 'DISKON10',
            'type' => 'percent',
            'value' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->post(route('cart.coupon.apply'), ['code' => 'diskon10']);

        $this->post(route('checkout.process'), [
            'name' => 'Test Customer',
            'address' => 'Jl. Contoh No. 1',
            'phone' => '081234567890',
            'payment_method' => 'cod',
        ]);

        $order = $user->orders()->latest()->first();

        $this->assertNotNull($order);

        // Subtotal penuh 100.000 + PPN 11% = 111.000 (diskon TIDAK terpotong)
        $this->assertEquals(100000, $order->subtotal);
        $this->assertEquals(111000, $order->total);

        // Kalau bug ini sudah diperbaiki, seharusnya total = 99.900 (lihat komentar di atas)
    }

    public function test_stock_is_decremented_after_successful_checkout(): void
    {
        $user = User::create([
            'name' => 'Test Customer',
            'email' => 'customer2@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $product = $this->makeProduct(['stock' => 5]);

        $this->actingAs($user);
        $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 2]);

        $this->post(route('checkout.process'), [
            'name' => 'Test Customer',
            'address' => 'Jl. Contoh No. 1',
            'phone' => '081234567890',
            'payment_method' => 'cod',
        ]);

        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertEmpty(session('cart', []));
    }
}
