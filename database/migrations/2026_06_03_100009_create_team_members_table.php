<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('site_key', 64)->index();
            $table->string('name');
            $table->string('slug');
            $table->string('position')->nullable();
            $table->text('bio')->nullable();
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->string('status', 32)->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['site_key', 'slug']);
            $table->index(['site_key', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
