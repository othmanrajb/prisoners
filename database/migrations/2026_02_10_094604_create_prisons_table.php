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
        Schema::create('prisons', function (Blueprint $table) {
            $table->id();
            $table->string('prison_name');
            $table->string('prison_city');
            $table->string('prison_code');
            $table->string('prison_manager');
            $table->integer('prisoners_number');
                     
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prisons');
    }
};
