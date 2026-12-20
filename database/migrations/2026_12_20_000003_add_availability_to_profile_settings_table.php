<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profile_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('profile_settings', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('bio');
            }
            if (!Schema::hasColumn('profile_settings', 'availability_text')) {
                $table->string('availability_text', 120)->nullable()->after('is_available');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profile_settings', function (Blueprint $table) {
            $cols = array_filter(['is_available', 'availability_text'], fn ($c) => Schema::hasColumn('profile_settings', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
