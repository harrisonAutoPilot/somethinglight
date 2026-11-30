<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('allergens_prompted_at')->nullable();
        });

        DB::table('users')->whereNotNull('onboarded_at')->update([
            'allergens_prompted_at' => DB::raw('onboarded_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('allergens_prompted_at');
        });
    }
};
