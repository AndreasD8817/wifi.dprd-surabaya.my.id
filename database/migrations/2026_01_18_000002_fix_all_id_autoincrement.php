<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix all tables with id column that need auto-increment
        $tables = ['radcheck', 'radgroupreply', 'radusergroup', 'userbillinfo', 'userinfo'];
        
        foreach ($tables as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `id` INT UNSIGNED AUTO_INCREMENT");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert changes
        $tables = ['radcheck', 'radgroupreply', 'radusergroup', 'userbillinfo', 'userinfo'];
        
        foreach ($tables as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `id` INT UNSIGNED");
        }
    }
};
