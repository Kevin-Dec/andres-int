<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPlazoObservacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('observacion', function (Blueprint $table) {
            $table->integer('OBSE_PLAZO', false, true)->nullable()->length(10);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('observacion', function (Blueprint $table) {
            $table->dropColumn('OBSE_PLAZO');
        });
    }
}
