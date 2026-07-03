<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('loan_purpose')->nullable()->after('service_type');
            $table->string('property_price')->nullable()->after('loan_purpose');
            $table->string('deposit_amount')->nullable()->after('property_price');
            $table->string('employment_type')->nullable()->after('deposit_amount');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'loan_purpose',
                'property_price',
                'deposit_amount',
                'employment_type',
            ]);
        });
    }
};
