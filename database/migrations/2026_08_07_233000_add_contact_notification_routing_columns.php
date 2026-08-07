<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table): void {
            if (! Schema::hasColumn('contacts', 'source_host')) {
                $table->string('source_host')->nullable()->after('site_key');
            }
            if (! Schema::hasColumn('contacts', 'notification_recipient')) {
                $table->string('notification_recipient')->nullable()->after('reviewed_at');
            }
            if (! Schema::hasColumn('contacts', 'notification_status')) {
                $table->string('notification_status', 32)->nullable()->index()->after('notification_recipient');
            }
            if (! Schema::hasColumn('contacts', 'notification_sent_at')) {
                $table->timestamp('notification_sent_at')->nullable()->after('notification_status');
            }
            if (! Schema::hasColumn('contacts', 'notification_error')) {
                $table->string('notification_error', 500)->nullable()->after('notification_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                Schema::hasColumn('contacts', 'source_host') ? 'source_host' : null,
                Schema::hasColumn('contacts', 'notification_recipient') ? 'notification_recipient' : null,
                Schema::hasColumn('contacts', 'notification_status') ? 'notification_status' : null,
                Schema::hasColumn('contacts', 'notification_sent_at') ? 'notification_sent_at' : null,
                Schema::hasColumn('contacts', 'notification_error') ? 'notification_error' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
