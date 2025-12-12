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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->string('name');           // نام دسته
            $table->string('slug')->unique(); // لینک سئو
            $table->unsignedBigInteger('parent_id')->nullable(); // دسته مادر

            $table->string('image')->nullable();


            $table->timestamps();

            // اگر دسته مادر وجود داشت (ارتباط خودارجاعی)
            $table->foreign('parent_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
