<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g. 'lppm'
            $table->string('chairman_name')->nullable();
            $table->text('greeting')->nullable();
            $table->text('vision')->nullable();
            $table->json('missions')->nullable();
            $table->json('study_programs')->nullable();
            $table->json('facilities')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_profiles');
    }
};
