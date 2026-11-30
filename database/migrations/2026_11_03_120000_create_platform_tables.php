<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('delivery_price', 12, 2);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('password');
            $table->string('phone')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->string('activity_level')->nullable();
            $table->string('goal')->nullable();
            $table->text('health_notes')->nullable();
            $table->string('address')->nullable();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('referral_code')->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('partner_type')->nullable();
            $table->string('partner_status')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->timestamp('onboarded_at')->nullable();
        });

        Schema::create('allergens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('allergen_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allergen_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'allergen_id']);
        });

        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('why_special')->nullable();
            $table->text('storage_instructions')->nullable();
            $table->string('meal_type');
            $table->string('image')->nullable();
            $table->json('categories')->nullable();
            $table->json('prices');
            $table->json('nutrition');
            $table->boolean('spotlight')->default(false);
            $table->boolean('is_new')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_chef_special')->default(false);
            $table->boolean('is_addon')->default(false);
            $table->boolean('is_substitutable')->default(true);
            $table->boolean('sold_out')->default(false);
            $table->boolean('preorder_enabled')->default(true);
            $table->boolean('same_day_enabled')->default(false);
            $table->unsignedInteger('prepared_qty')->default(0);
            $table->timestamps();
        });

        Schema::create('allergen_meal', function (Blueprint $table) {
            $table->foreignId('meal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allergen_id')->constrained()->cascadeOnDelete();
            $table->primary(['meal_id', 'allergen_id']);
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('unit')->default('g');
            $table->decimal('on_hand', 12, 3)->default(0);
            $table->decimal('reorder_point', 12, 3)->default(0);
            $table->decimal('cost_per_unit', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('meal_ingredient', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->unique(['meal_id', 'ingredient_id']);
        });

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->decimal('quantity', 12, 3);
            $table->decimal('balance_after', 12, 3);
            $table->string('note')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('schedule_scope');
            $table->json('meals');
            $table->unsignedTinyInteger('days_weekly');
            $table->unsignedTinyInteger('days_monthly');
            $table->json('calorie_ranges');
            $table->json('prices');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['slug', 'schedule_scope']);
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('goal')->default('cut');
            $table->boolean('is_public')->default(false);
            $table->boolean('is_spotlight')->default(false);
            $table->string('spotlight_category')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->boolean('is_user_created')->default(false);
            $table->boolean('is_trial')->default(false);
            $table->boolean('archived')->default(false);
            $table->json('target_calories')->nullable();
            $table->timestamps();
        });

        Schema::create('schedule_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->string('day');
            $table->unsignedTinyInteger('sort')->default(0);
        });

        Schema::create('schedule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_id')->constrained()->restrictOnDelete();
            $table->string('meal_type');
            $table->boolean('is_custom')->default(false);
            $table->unsignedTinyInteger('sort')->default(0);
        });

        Schema::create('body_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email');
            $table->json('goals');
            $table->decimal('weight_kg', 6, 2);
            $table->unsignedTinyInteger('height_ft');
            $table->unsignedTinyInteger('height_in')->default(0);
            $table->date('date_of_birth');
            $table->string('gender');
            $table->string('activity_level');
            $table->unsignedSmallInteger('bmr');
            $table->unsignedSmallInteger('tdee');
            $table->unsignedSmallInteger('calorie_target');
            $table->string('recommended_goal');
            $table->foreignId('recommended_plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type');
            $table->decimal('value', 12, 2);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('source');
            $table->string('status')->default('pending');
            $table->string('goal');
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->string('duration')->nullable();
            $table->string('fulfillment')->default('delivery');
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('address')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->boolean('same_day')->default(false);
            $table->date('delivery_date')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('discount_code')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->string('payment_method')->default('card');
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->boolean('stock_committed')->default(false);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('meal_type')->nullable();
            $table->string('day')->nullable();
            $table->string('goal');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('kcal', 8, 2)->default(0);
            $table->decimal('protein', 8, 2)->default(0);
            $table->boolean('same_day')->default(false);
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('goal');
            $table->string('duration')->nullable();
            $table->string('status')->default('active');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamp('paused_on')->nullable();
            $table->date('resumes_on')->nullable();
            $table->string('pause_reason')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->boolean('include_snacks')->default(false);
            $table->timestamps();
        });

        Schema::create('meal_blacklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'meal_id']);
        });

        Schema::create('partner_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending');
            $table->date('available_on')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('partner_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('paid_on');
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('kitchen');
            $table->text('excerpt');
            $table->longText('body');
            $table->boolean('featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('question');
            $table->text('answer');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('partner_payouts');
        Schema::dropIfExists('partner_earnings');
        Schema::dropIfExists('meal_blacklists');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('body_quizzes');
        Schema::dropIfExists('schedule_items');
        Schema::dropIfExists('schedule_days');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('inventory_movements');
        Schema::dropIfExists('meal_ingredient');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('allergen_meal');
        Schema::dropIfExists('meals');
        Schema::dropIfExists('allergen_user');
        Schema::dropIfExists('allergens');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
            $table->dropConstrainedForeignId('referred_by');
            $table->dropColumn([
                'role', 'phone', 'gender', 'date_of_birth', 'weight_kg', 'height_cm',
                'activity_level', 'goal', 'health_notes', 'address', 'referral_code',
                'partner_type', 'partner_status', 'bank_name', 'bank_account', 'onboarded_at',
            ]);
        });

        Schema::dropIfExists('locations');
    }
};
