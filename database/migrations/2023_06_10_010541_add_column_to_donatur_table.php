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
        Schema::table('donatur', function (Blueprint $table) {
            $table->boolean('is_cowcollect')->nullable();
            $table->integer('qty')->nullable();
            $table->unsignedBigInteger('cowgroup')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('donatur', function (Blueprint $table) {
            $table->dropColumn('is_cowcollect');
            $table->dropColumn('qty');
            $table->dropColumn('cowgroup');
        });
    }
};
