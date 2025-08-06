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
    Schema::table('pin_requests', function (Blueprint $table) {
        $table->boolean('checked')->default(false); // or 'is_used'
    });
}

public function down(): void
{
    Schema::table('pin_requests', function (Blueprint $table) {
        $table->dropColumn('checked');
    });
}

};
