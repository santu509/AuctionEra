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
            
            // Foreign Keys (Seller & Category)
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            
            // Product Details
            $table->string('title');
            $table->text('description');
            $table->enum('condition', ['NEW', 'USED', 'REFURBISHED']);
            
            // Pricing & Bidding
            $table->decimal('starting_price', 10, 2);
            $table->decimal('reserve_price', 10, 2)->nullable();
            $table->decimal('current_price', 10, 2); 
            $table->decimal('bid_increment', 10, 2);
            
            // Auction Timings (Solved MySQL Timestamp Error)
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            
            // Status
            $table->enum('status', ['DRAFT', 'ACTIVE', 'SOLD', 'UNSOLD', 'CANCELLED'])->default('DRAFT');
            
            // Images
            $table->string('main_image');
            $table->string('image_1')->nullable();
            $table->string('image_2')->nullable();
            $table->string('image_3')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};