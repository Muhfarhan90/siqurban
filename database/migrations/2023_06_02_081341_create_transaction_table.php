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
        Schema::create('transaction', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('typestock_id');
            $table->date('date');
            $table->integer('qty');
            $table->string('status');
            $table->string('category')->nullable();
            $table->string('pjname')->nullable();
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
        Schema::dropIfExists('transaction');
    }
};
