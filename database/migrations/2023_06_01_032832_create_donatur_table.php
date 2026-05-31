<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('donatur', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('address'); 
            $table->string('nohp')->nullable(); 
            $table->string('rt')->nullable(); 
            $table->string('rw')->nullable(); 
            $table->string('village')->nullable(); 
            $table->string('city')->nullable(); 
            $table->boolean('is_proposal')->default(0); 
            $table->boolean('is_print_envelope')->default(0); 
            $table->boolean('is_print_pengantar')->default(0); 
            $table->boolean('is_donate')->default(0); 
            $table->boolean('is_cow')->default(0); 
            $table->boolean('is_goat')->default(0); 
            $table->boolean('is_money')->default(0); 
            $table->integer('money')->nullable(); 
            $table->string('created_by')->default('Sistem Siqurban'); 
            $table->string('updated_by')->default('Sistem Siqurban'); 
            $table->boolean('is_active')->default(1); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('donatur');
    }
};
