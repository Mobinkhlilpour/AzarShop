<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('address');
            $table->string('pelak')->nullable();
            $table->string('vahed')->nullable();
            $table->string('address_name')->nullable(); // مثلا "خانه" یا "محل کار"
            $table->string('postal_code')->nullable();
            $table->enum('recipient', ['self', 'other'])->default('self');
            $table->string('other_name')->nullable();
            $table->string('other_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
