<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE service_components
            MODIFY status VARCHAR(20) NOT NULL DEFAULT 'active'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE service_components
            MODIFY status TINYINT(1) NOT NULL DEFAULT 1
        ");
    }
};