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
        Schema::create('lga', function (Blueprint $table) {
            $table->id('uniqueid');
            $table->integer('lga_id');
            $table->string('lga_name', 50);
            $table->integer('state_id');
            $table->text('lga_description')->nullable();
            // Make these nullable so you don't have to provide them in the seeder
            $table->string('entered_by_user', 50)->nullable();
            $table->dateTime('date_entered')->nullable();
            $table->string('user_ip_address', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lga');
    }
};
