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
        Schema::create('citizengroup', function (Blueprint $table) {
            $table->id();
            $table->string('pjname');
            $table->string('vilage')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->integer('total');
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
        Schema::dropIfExists('citizengroup');
    }
};
