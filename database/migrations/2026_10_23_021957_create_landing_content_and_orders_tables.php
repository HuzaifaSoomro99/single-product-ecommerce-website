
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_specifications', function (Blueprint $table) {
            $table->id();
            $table->string('group_name')->default('General');
            $table->string('specification_name');
            $table->text('specification_value');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('price', 12, 2);
            $table->string('badge')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('city')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('review_text');
            $table->string('photo_path')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->longText('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('trust_badges', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->string('translation_key');
            $table->longText('value')->nullable();
            $table->timestamps();

            $table->unique(
                ['locale', 'translation_key'],
                'translations_locale_key_unique'
            );
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();

            // Customer details
            $table->string('customer_name');
            $table->string('mobile_number', 30);
            $table->string('city');

            // Snapshot: order remains understandable if product changes
            $table->string('product_name');
            $table->string('package_name')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);

            // Order management
            $table->string('status')->default('pending')->index();
            $table->text('admin_notes')->nullable();

            // Meta event deduplication and attribution
            $table->uuid('event_id')->nullable()->unique();
            $table->string('fbp')->nullable();
            $table->string('fbc')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index('created_at');
            $table->index('mobile_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('translations');
        Schema::dropIfExists('trust_badges');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('product_packages');
        Schema::dropIfExists('product_specifications');
        Schema::dropIfExists('product_features');
    }
};
