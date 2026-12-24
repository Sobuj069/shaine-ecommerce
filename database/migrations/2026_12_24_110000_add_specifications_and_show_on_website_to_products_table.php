<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'specifications')) {
                $table->longText('specifications')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'show_on_website')) {
                $table->boolean('show_on_website')->default(true)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'specifications')) {
                $table->dropColumn('specifications');
            }
            if (Schema::hasColumn('products', 'show_on_website')) {
                $table->dropColumn('show_on_website');
            }
        });
    }
};
