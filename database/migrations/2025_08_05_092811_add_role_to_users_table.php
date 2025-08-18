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
      Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['admin', 'user'])->default('user');

    // Sponsor ID (self-referencing foreign key)
    $table->foreignId('sponsor_id')
        ->nullable()
        ->constrained('users')
        ->onDelete('set null'); // if sponsor is deleted, don't delete user
          $table->string('account_number')->nullable();
        $table->string('account_title')->nullable();
        $table->string('position')->nullable();
          $table->integer('reward_income')->default(0);
    $table->integer('current_income')->default(0);
    $table->integer('total_income')->default(0);

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
