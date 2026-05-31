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
        Schema::create('typestock', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->double('qty')->nullable();
            $table->string('unit')->nullable();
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
        Schema::dropIfExists('typestock');
    }
};
