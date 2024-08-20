<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPlazoConsultaPublicaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('consulta_publica', function (Blueprint $table) {
            $table->integer('CONP_PLAZO', false, true)->nullable()->length(10);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('consulta_publica', function (Blueprint $table) {
            $table->dropColumn('CONP_PLAZO');
        });
    }
}
