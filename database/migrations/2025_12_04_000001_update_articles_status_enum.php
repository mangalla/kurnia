<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // For MySQL: Modify the enum to include new status values
        DB::statement("ALTER TABLE articles MODIFY status ENUM('draft', 'pending', 'in_review', 'review', 'published', 'archived') DEFAULT 'draft'");
    }

    public function down(): void
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE articles MODIFY status ENUM('draft', 'review', 'published') DEFAULT 'draft'");
    }
};
