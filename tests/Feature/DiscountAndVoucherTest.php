<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\OrderService;
use App\Services\ProductService;
use App\Services\SalesReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DiscountAndVoucherTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private Category $category;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('SecretPassword123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->category = Category::create(['name' => 'Rajut', 'slug' => 'rajut', 'is_active' => true]);

        $this->customer = Customer::create([
            'name' => 'Siti',
            'phone' => '081234567890',
            'email' => 'siti@example.test',
            'password' => Hash::make('Password123'),
        ]);
    }

    public function test_admin_can_crud_vouchers(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.vouchers.store'), [
                'code' => 'decak15',
                'name' => 'Promo 15%',
                'type' => 'percent',
                'value' => 15,
                'max_discount' => 25000,
                'min_purchase' => 100000,
                'usage_limit' => 50,
                'per_customer_limit' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.vouchers.index'));

        $voucher = Voucher::where('code', 'DECAK15')->firstOrFail();
        $this->assertSame(15, $voucher->value);
        $this->assertSame(25000, $voucher->max_discount);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.vouchers.update', $voucher), [
                'code' => 'DECAK20',
                'name' => 'Promo 20K',
                'type' => 'fixed',
                'value' => 20000,
                'min_purchase' => 50000,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.vouchers.index'));

        $voucher->refresh();
        $this->assertSame('DECAK20', $voucher->code);
        $this->assertSame('fixed', $voucher->type);
        $this->assertNull($voucher->max_discount);

        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.vouchers.destroy', $voucher))
            ->assertRedirect(route('admin.vouchers.index'));

        $this->assertSoftDeleted('vouchers', ['id' => $voucher->id]);
    }

    public function test_product_discount_applies_to_base_price_only_and_shows_in_catalog(): void
    {
        $product = app(ProductService::class)->create([
            'category_id' => $this->category->id,
            'name' => 'Tas Promo',
            'sku' => 'SKU-PROMO',
            'base_price' => 100000,
            'discount_type' => 'percent',
            'discount_value' => 20,
            'discount_max_amount' => 15000,
            'stock' => 10,
            'is_active' => true,
        ], $this->admin);

        $variant = $product->variants()->create([
            'name' => 'Olive',
            'type' => 'color',
            'price_adjustment' => 10000,
            'is_active' => true,
        ]);

        // 20% of 100,000 = 20,000 capped at 15,000 => discounted base = 85,000 + variant 10,000 = 95,000
        $order = app(OrderService::class)->create([
            'customer_mode' => 'existing',
            'customer_id' => $this->customer->id,
            'items' => [[
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => 2,
            ]],
            'shipping_cost' => 10000,
        ], $this->admin);

        $this->assertSame(190000, $order->subtotal);
        $this->assertSame(30000, $order->product_discount_total);
        $this->assertSame(200000, $order->grand_total);

        $item = $order->items()->firstOrFail();
        $this->assertSame(110000, $item->original_unit_price);
        $this->assertSame(95000, $item->unit_price);
        $this->assertSame(30000, $item->discount_amount);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('85.000')
            ->assertSee('-20%');
    }

    public function test_voucher_cannot_stack_with_product_discount_and_only_discounts_normal_items(): void
    {
        $promoProduct = $this->createProduct('Tas Promo', 'SKU-P1', 100000, 'fixed', 10000);
        $normalProduct = $this->createProduct('Tas Normal', 'SKU-N1', 100000);

        $voucher = Voucher::create([
            'code' => 'HEMAT10',
            'name' => 'Diskon 10%',
            'type' => 'percent',
            'value' => 10,
            'min_purchase' => 50000,
            'usage_limit' => 2,
            'per_customer_limit' => 1,
            'is_active' => true,
        ]);

        // Only discounted product => voucher rejected
        try {
            app(OrderService::class)->create([
                'customer_mode' => 'existing',
                'customer_id' => $this->customer->id,
                'items' => [['product_id' => $promoProduct->id, 'quantity' => 1]],
                'voucher_code' => 'HEMAT10',
                'shipping_cost' => 0,
            ], $this->admin);
            $this->fail('Expected ValidationException when applying voucher to discounted-only items.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('voucher_code', $e->errors());
        }

        // Mixed cart: promo (90,000) + normal (100,000) => 10% voucher applies ONLY to 100,000 = 10,000
        $order = app(OrderService::class)->create([
            'customer_mode' => 'existing',
            'customer_id' => $this->customer->id,
            'items' => [
                ['product_id' => $promoProduct->id, 'quantity' => 1],
                ['product_id' => $normalProduct->id, 'quantity' => 1],
            ],
            'voucher_code' => 'hemat10',
            'shipping_cost' => 15000,
        ], $this->admin);

        $this->assertSame(190000, $order->subtotal);
        $this->assertSame(10000, $order->product_discount_total);
        $this->assertSame(10000, $order->voucher_discount_amount);
        $this->assertSame(20000, $order->discount_total);
        $this->assertSame(195000, $order->grand_total);
        $this->assertSame('HEMAT10', $order->voucher_code);
        $this->assertSame(1, $voucher->fresh()->used_count);

        // Per-customer limit reached
        try {
            app(OrderService::class)->create([
                'customer_mode' => 'existing',
                'customer_id' => $this->customer->id,
                'items' => [['product_id' => $normalProduct->id, 'quantity' => 1]],
                'voucher_code' => 'HEMAT10',
            ], $this->admin);
            $this->fail('Expected ValidationException for per_customer_limit.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('voucher_code', $e->errors());
        }

        // Complete order and check net revenue in SalesReportService
        $orderService = app(OrderService::class);
        $orderService->transition($order, Order::STATUS_SHIPPED, null, $this->admin);
        $orderService->transition($order->fresh(), Order::STATUS_COMPLETED, null, $this->admin);

        $today = now('Asia/Jakarta')->toDateString();
        $summary = app(SalesReportService::class)->summary($today, $today);

        // Net revenue = 190,000 - 10,000 = 180,000 (shipping excluded)
        $this->assertSame(180000, $summary['revenue']);
    }

    public function test_cancelling_order_restores_voucher_used_count(): void
    {
        $product = $this->createProduct('Tas Normal', 'SKU-N2', 100000);

        $voucher = Voucher::create([
            'code' => 'CANCELTEST',
            'name' => 'Potongan 15K',
            'type' => 'fixed',
            'value' => 15000,
            'usage_limit' => 5,
            'is_active' => true,
        ]);

        $order = app(OrderService::class)->create([
            'customer_mode' => 'existing',
            'customer_id' => $this->customer->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'voucher_code' => 'CANCELTEST',
        ], $this->admin);

        $this->assertSame(1, $voucher->fresh()->used_count);

        app(OrderService::class)->cancel($order, 'customer_request', 'Batal', $this->admin);

        $this->assertSame(0, $voucher->fresh()->used_count);
    }

    private function createProduct(string $name, string $sku, int $basePrice, ?string $discountType = null, ?int $discountValue = null): Product
    {
        return app(ProductService::class)->create([
            'category_id' => $this->category->id,
            'name' => $name,
            'sku' => $sku,
            'base_price' => $basePrice,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'stock' => 10,
            'is_active' => true,
        ], $this->admin);
    }
}
