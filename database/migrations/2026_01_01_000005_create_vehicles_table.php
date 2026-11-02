<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // Owner. dealer_id null == added by the platform / admin.
            $table->foreignId('dealer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('make');
            $table->string('model');
            $table->string('trim')->nullable();
            $table->unsignedSmallInteger('year');
            $table->string('body_type', 40)->nullable();
            $table->string('condition', 20)->default('used'); // new | used | certified
            $table->unsignedInteger('mileage')->nullable();
            $table->string('transmission', 30)->nullable();
            $table->string('fuel_type', 30)->nullable();
            $table->string('drivetrain', 20)->nullable();
            $table->string('engine')->nullable();
            $table->string('exterior_color', 50)->nullable();
            $table->string('interior_color', 50)->nullable();
            $table->string('vin', 40)->nullable();
            $table->unsignedTinyInteger('doors')->nullable();
            $table->unsignedTinyInteger('seats')->nullable();
            $table->string('stock_number', 60)->nullable();

            // Pricing is optional and hidden from buyers unless explicitly published.
            $table->decimal('price', 12, 2)->nullable();
            $table->boolean('price_public')->default(false);

            $table->text('description')->nullable();
            $table->json('features')->nullable();

            $table->string('status', 20)->default('draft'); // draft | pending | published | sold | archived
            $table->boolean('is_featured')->default(false);
            $table->string('slug')->unique();
            $table->unsignedInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'make', 'model']);
            $table->index(['status', 'body_type']);
            $table->index(['status', 'year']);
        });

        Schema::create('category_vehicle', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'vehicle_id']);
        });

        Schema::create('vehicle_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('disk', 30)->default('public');
            $table->string('alt')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_images');
        Schema::dropIfExists('category_vehicle');
        Schema::dropIfExists('vehicles');
    }
};
