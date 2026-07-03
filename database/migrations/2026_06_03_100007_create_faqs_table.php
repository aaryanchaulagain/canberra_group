<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('site_key', 64)->index();
            $table->string('question');
            $table->text('answer');
            $table->unsignedSmallInteger('display_order')->default(0)->index();
            $table->string('status', 32)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['site_key', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
