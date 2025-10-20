<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('user_name');
            $table->string('product_name');
            $table->text('product_details')->nullable();
            $table->string('product_image')->nullable();
            $table->decimal('product_price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('offer_price', 10, 2)->default(0);
            $table->text('address');
            $table->decimal('payment_amount', 10, 2);
            $table->string('payment_status')->default('Success');
            $table->string('delivery_status')->default('Pending');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('orders');
    }
};
