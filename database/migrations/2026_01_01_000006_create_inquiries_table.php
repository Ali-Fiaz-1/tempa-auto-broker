<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();

            // A query can target one listed vehicle, or be a general requirement.
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            // Resolved recipient. Mirrors the vehicle's dealer, or set by admin routing.
            $table->foreignId('dealer_id')->nullable()->constrained()->nullOnDelete();

            $table->string('service_type', 40)->default('vehicle_purchase');

            // Buyer contact
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->string('zip', 20)->nullable();
            $table->string('preferred_contact', 20)->default('phone'); // phone | email | text
            $table->string('contact_time', 40)->nullable();

            // Vehicle requirement
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('year_min')->nullable();
            $table->unsignedSmallInteger('year_max')->nullable();
            $table->string('body_type', 40)->nullable();
            $table->unsignedInteger('mileage_max')->nullable();
            $table->string('transmission', 30)->nullable();
            $table->string('fuel_type', 30)->nullable();
            $table->string('color', 50)->nullable();
            $table->decimal('budget_min', 12, 2)->nullable();
            $table->decimal('budget_max', 12, 2)->nullable();

            // Financing block (mirrors tampaautobroker.com/financing)
            $table->boolean('financing')->default(false);
            $table->boolean('buy_here_pay_here')->default(false);
            $table->boolean('lease')->default(false);
            $table->boolean('credit_restoration')->default(false);
            $table->boolean('trade_in')->default(false);
            $table->string('trade_in_details')->nullable();
            $table->string('employment_status', 40)->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->string('credit_band', 30)->nullable(); // excellent | good | fair | poor | rebuilding
            $table->decimal('down_payment', 12, 2)->nullable();
            $table->string('timeframe', 40)->nullable();

            $table->text('message')->nullable();

            // System enrichment + dealer review
            $table->json('auto_filled')->nullable();
            $table->json('needs_review')->nullable();
            $table->text('review_notes')->nullable();

            $table->string('status', 20)->default('new'); // new | enriched | in_review | contacted | negotiating | won | lost
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finalized_at')->nullable();

            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            $table->index(['dealer_id', 'status']);
            $table->index('status');
        });

        Schema::create('inquiry_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inquiry_id')->constrained()->cascadeOnDelete();
            $table->string('sender', 20); // bot | system | dealer | admin | buyer
            $table->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiry_messages');
        Schema::dropIfExists('inquiries');
    }
};
