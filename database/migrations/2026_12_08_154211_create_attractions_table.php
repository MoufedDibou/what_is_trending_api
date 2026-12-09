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
        Schema::create('attractions', function (Blueprint $table) {
            $table->id();
    // Polymorphic: يربط بأي كيان جغرافي (country / governorate / city / village)
    $table->morphs('attractable');
    $table->foreignId('category_id')->constrained()->restrictOnDelete();
    $table->string('title_ar');
    $table->string('title_en');
    $table->text('description_ar')->nullable();
    $table->text('description_en')->nullable();
    $table->string('address_ar')->nullable();
    $table->string('address_en')->nullable();
    $table->string('phone', 30)->nullable();
    $table->decimal('latitude', 10, 7)->nullable();
    $table->decimal('longitude', 10, 7)->nullable();
    $table->boolean('is_published')->default(false);
    $table->unsignedInteger('sort_order')->default(0);
    $table->timestamps();
    $table->softDeletes();

    // فهرس الأداء الأهم: كل استعلامات العرض تبدأ من الكيان الجغرافي + التبويب
    $table->index(['attractable_type', 'attractable_id', 'category_id'], 'attractions_lookup');
    $table->index(['category_id', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attractions');
    }
};
