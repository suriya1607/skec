<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE access_logs MODIFY COLUMN action ENUM('opened', 'closed', 'page_changed', 'screenshot_attempt', 'capture_attempt', 'print_attempt', 'copy_attempt', 'downloaded') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE access_logs MODIFY COLUMN action ENUM('opened', 'closed', 'page_changed', 'screenshot_attempt', 'capture_attempt', 'print_attempt', 'copy_attempt') NOT NULL");
        }
    }
};
