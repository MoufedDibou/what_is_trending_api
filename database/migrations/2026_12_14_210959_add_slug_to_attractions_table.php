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
        Schema::table('attractions', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
        });

        DB::table('attractions')->whereNull('slug')->orderBy('id')->each(function ($a) {
            DB::table('attractions')->where('id', $a->id)->update([
                'slug' => \Illuminate\Support\Str::slug($a->title_en ?: "attraction-{$a->id}") . "-{$a->id}",
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attractions', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
