<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experients', function (Blueprint $table) {
            if (!Schema::hasColumn('experients', 'category')) {
                $table->string('category')->default('Web App')->after('title');
            }
            if (!Schema::hasColumn('experients', 'links')) {
                $table->json('links')->nullable()->after('weblink');
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('certificates', 'category')) {
                $table->string('category')->nullable()->after('issuer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('experients', function (Blueprint $table) {
            $cols = array_filter(['category', 'links'], fn ($c) => Schema::hasColumn('experients', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};
