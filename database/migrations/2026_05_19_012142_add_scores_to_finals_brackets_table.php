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
    Schema::table('finals_brackets', function (Blueprint $table) {
        $table->unsignedTinyInteger('score1')->nullable()->after('seed2');
        $table->unsignedTinyInteger('score2')->nullable()->after('score1');
    });
}

public function down(): void
{
    Schema::table('finals_brackets', function (Blueprint $table) {
        $table->dropColumn(['score1', 'score2']);
    });
}
};
