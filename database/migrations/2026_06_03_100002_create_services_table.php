<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('site_key', 64)->index();
            $table->string('title');
            $table->string('slug');
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0)->index();
            $table->string('status', 32)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['site_key', 'slug']);
            $table->index(['site_key', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
