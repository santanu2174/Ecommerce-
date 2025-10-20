<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('phone', 15);
            $table->string('pincode', 10);
            $table->string('locality')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('landmark')->nullable();
            $table->string('alt_phone', 15)->nullable();
            $table->string('type', 10); // HOME or WORK
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('addresses');
    }
};
