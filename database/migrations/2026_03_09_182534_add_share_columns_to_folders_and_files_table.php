<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update Tabel Folders
            Schema::table('folders', function (Blueprint $table) {
                $table->boolean('is_shared')->default(false)->after('parent_id');
                $table->string('share_token')->nullable()->unique()->after('is_shared');
            });

            // Update Tabel Files
            Schema::table('files', function (Blueprint $table) {
                $table->boolean('is_shared')->default(false)->after('folder_id');
                $table->string('share_token')->nullable()->unique()->after('is_shared');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('folders', function (Blueprint $table) {
            $table->dropColumn(['is_shared', 'share_token']);
        });

        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn(['is_shared', 'share_token']);
        });
    }
};
