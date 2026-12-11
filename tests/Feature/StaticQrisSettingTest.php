<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\ProductService;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaticQrisSettingTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('SecretPassword123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->customer = Customer::create([
            'name' => 'Siti',
            'phone' => '081234567890',
            'email' => 'siti@example.test',
            'password' => Hash::make('Password123'),
        ]);
    }

    public function test_admin_can_configure_qris_mode_and_upload_static_qris_image(): void
    {
        $file = UploadedFile::fake()->image('qris-toko.png', 400, 400);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.settings.update'), [
                'store_name' => 'Decak Handmade',
                'qris_mode' => 'static',
                'static_qris_image' => $file,
            ])
            ->assertRedirect();

        $this->assertSame('static', Setting::get('qris_mode'));
        $path = Setting::get('static_qris_image');
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);

        // Remove static QRIS
        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.settings.update'), [
                'store_name' => 'Decak Handmade',
                'qris_mode' => 'midtrans',
                'remove_static_qris' => 1,
            ])
            ->assertRedirect();

        $this->assertSame('midtrans', Setting::get('qris_mode'));
        $this->assertNull(Setting::get('static_qris_image'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_checkout_uses_static_qris_when_mode_is_static_or_midtrans_fails(): void
    {
        $category = Category::create(['name' => 'Rajut', 'slug' => 'rajut', 'is_active' => true]);
        $product = app(ProductService::class)->create([
            'category_id' => $category->id,
            'name' => 'Tas Rajut',
            'sku' => 'SKU-QRIS',
            'base_price' => 100000,
            'stock' => 10,
            'is_active' => true,
        ], $this->admin);

        $file = UploadedFile::fake()->image('qris.png', 400, 400);
        $this->actingAs($this->admin, 'admin')->put(route('admin.settings.update'), [
            'store_name' => 'Decak Handmade',
            'qris_mode' => 'static',
            'static_qris_image' => $file,
        ]);

        $expectedUrl = SettingService::staticQrisUrl();

        app(CartService::class)->addItem(['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->actingAs($this->customer, 'customer')
            ->postJson(route('user.checkout.store'), [
                'recipient_name' => 'Siti Aminah',
                'phone' => '081234567890',
                'full_address' => 'Jl. Malioboro No 1',
                'province' => 'DI Yogyakarta',
                'city' => 'Yogyakarta',
                'postal_code' => '55271',
                'payment_method' => 'ewallet',
            ]);

        $response->assertCreated()
            ->assertJsonPath('payment_qris_url', $expectedUrl)
            ->assertJsonPath('is_static_qris', true);

        $order = Order::latest('id')->firstOrFail();
        $this->assertTrue($order->isStaticQris());

        // Also test fallback when qris_mode = midtrans but Midtrans is not configured
        Setting::put('qris_mode', 'midtrans', 'store');
        config(['midtrans.server_key' => '']);

        app(CartService::class)->addItem(['product_id' => $product->id, 'quantity' => 1]);

        $fallbackResponse = $this->actingAs($this->customer, 'customer')
            ->postJson(route('user.checkout.store'), [
                'recipient_name' => 'Siti Aminah',
                'phone' => '081234567890',
                'full_address' => 'Jl. Malioboro No 1',
                'province' => 'DI Yogyakarta',
                'city' => 'Yogyakarta',
                'postal_code' => '55271',
                'payment_method' => 'ewallet',
            ]);

        $fallbackResponse->assertCreated()
            ->assertJsonPath('payment_qris_url', $expectedUrl)
            ->assertJsonPath('is_static_qris', true);
    }
}
