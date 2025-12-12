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

            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('brand')->nullable();
                $table->enum('gender', ['مردانه', 'زنانه', 'مردانه و زنانه', 'بچگانه'])->default('مردانه و زنانه');
                $table->unsignedBigInteger('price')->default(0);
                $table->unsignedBigInteger('discount_price')->nullable();
                $table->boolean('status')->default(true);
                $table->integer('position')->default(0);
                $table->string('main_image')->nullable();
                $table->json('attributes')->nullable(); // flexible attributes json
                $table->integer('stock')->default(0); // تعداد موجودی
                $table->timestamps();

                $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('set null');
            });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
