<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('voucher_id')->nullable()->after('subtotal')->constrained('vouchers')->nullOnDelete();
            $table->string('voucher_code', 50)->nullable()->after('voucher_id');
            $table->unsignedInteger('product_discount_total')->default(0)->after('voucher_code');
            $table->unsignedInteger('voucher_discount_amount')->default(0)->after('product_discount_total');
            $table->unsignedInteger('discount_total')->default(0)->after('voucher_discount_amount');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('original_unit_price')->default(0)->after('sku');
            $table->unsignedInteger('discount_amount')->default(0)->after('line_total');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['original_unit_price', 'discount_amount']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('voucher_id');
            $table->dropColumn([
                'voucher_code',
                'product_discount_total',
                'voucher_discount_amount',
                'discount_total',
            ]);
        });
    }
};
