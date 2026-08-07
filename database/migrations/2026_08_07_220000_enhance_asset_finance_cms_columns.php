<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            if (! Schema::hasColumn('articles', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
                $table->index(['site_key', 'is_featured', 'status']);
            }
        });

        Schema::table('testimonials', function (Blueprint $table): void {
            if (! Schema::hasColumn('testimonials', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            if (! Schema::hasColumn('testimonials', 'display_order')) {
                $table->unsignedInteger('display_order')->default(0)->after('is_featured');
            }
            $table->index(['site_key', 'status', 'is_featured']);
        });

        Schema::table('team_members', function (Blueprint $table): void {
            if (! Schema::hasColumn('team_members', 'email')) {
                $table->string('email')->nullable()->after('bio');
            }
            if (! Schema::hasColumn('team_members', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('email');
            }
        });

        Schema::table('contacts', function (Blueprint $table): void {
            if (! Schema::hasColumn('contacts', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('contacts', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('admin_notes')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('contacts', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table): void {
            if (Schema::hasColumn('contacts', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }
            if (Schema::hasColumn('contacts', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
            if (Schema::hasColumn('contacts', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
        });

        Schema::table('team_members', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                Schema::hasColumn('team_members', 'email') ? 'email' : null,
                Schema::hasColumn('team_members', 'linkedin_url') ? 'linkedin_url' : null,
            ]));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('testimonials', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                Schema::hasColumn('testimonials', 'is_featured') ? 'is_featured' : null,
                Schema::hasColumn('testimonials', 'display_order') ? 'display_order' : null,
            ]));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('articles', function (Blueprint $table): void {
            if (Schema::hasColumn('articles', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
        });
    }
};
